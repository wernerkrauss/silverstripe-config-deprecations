<?php

declare(strict_types=1);

namespace Netwerkstatt\ConfigDeprecations\Deprecation;

use SilverStripe\Core\ClassInfo;
use SilverStripe\Core\Config\Config;

/**
 * Audits the merged Silverstripe configuration for deprecated or removed
 * configuration properties.
 *
 * Two kinds of findings:
 * - "deprecated": the property is set in the project config and the installed code still declares it
 *   (detected via the `__deprecated` config index that silverstripe/config builds from `@deprecated`
 *   docblocks of `private static` properties), enriched with message/changelog from the curated data.
 * - "removed": the property is set in the project config but no longer declared anywhere in the class
 *   ancestry, and the curated data says it was deprecated earlier and is now removed.
 *
 * @phpstan-import-type DeprecationData from DeprecationDataLoader
 * @phpstan-import-type DeprecationEntry from DeprecationDataLoader
 */
final class ConfigDeprecationAuditor
{
    public const STATUS_DEPRECATED = 'deprecated';
    public const STATUS_REMOVED = 'removed';

    public function __construct(
        private readonly DeprecationDataLoader $dataLoader,
        private readonly YamlConfigLocator $yamlLocator = new YamlConfigLocator()
    ) {
    }

    /**
     * @return array<int, array{
     *     status: string,
     *     class: string,
     *     property: string,
     *     message: string,
     *     changelog: ?string,
     *     deprecated_in: ?string,
     *     removed_in: ?string,
     *     file: ?string
     * }>
     */
    public function audit(): array
    {
        $data = $this->normalizeData($this->dataLoader->load());
        $all = Config::inst()->getAll();
        /** @var array<string, array<string, array{version?: string, message?: string}>> $deprecatedIndex */
        $deprecatedIndex = Config::inst()->get('__deprecated', 'config') ?: [];

        $findings = [];
        foreach ($all as $classKey => $props) {
            if (!is_array($props) || !class_exists((string) $classKey)) {
                continue;
            }
            foreach ($props as $prop => $value) {
                $prop = (string) $prop;
                $entry = $this->findDataEntry($data, (string) $classKey, $prop);
                $dep = $deprecatedIndex[strtolower((string) $classKey)][$prop] ?? null;
                $file = $this->yamlLocator->findFile((string) $classKey, $prop);

                // Skip properties that only carry their default value from the private static -
                // the project did not actively configure them
                if (is_array($dep) && $file === null && $this->isDefaultValue((string) $classKey, $prop, $value)) {
                    continue;
                }

                if (is_array($dep)) {
                    $findings[] = [
                        'status' => self::STATUS_DEPRECATED,
                        'class' => (string) $classKey,
                        'property' => $prop,
                        'message' => $entry['message']
                            ?? $dep['message']
                            ?? 'This configuration property is deprecated.',
                        'changelog' => $entry['changelog'] ?? $this->changelogLink($dep['version'] ?? null),
                        'deprecated_in' => $entry['deprecated_in'] ?? ($dep['version'] ?? null),
                        'removed_in' => $entry['removed_in'] ?? null,
                        'file' => $file,
                    ];
                    continue;
                }

                $isRemoved = $entry !== null
                    && $entry['removed_in'] !== null
                    && !$this->propertyExists((string) $classKey, $prop);
                if ($isRemoved) {
                    $findings[] = [
                        'status' => self::STATUS_REMOVED,
                        'class' => (string) $classKey,
                        'property' => $prop,
                        'message' => $entry['message'] ?? 'This configuration property has been removed.',
                        'changelog' => $entry['changelog'] ?? null,
                        'deprecated_in' => $entry['deprecated_in'] ?? null,
                        'removed_in' => $entry['removed_in'],
                        'file' => $file,
                    ];
                }
            }
        }

        return $findings;
    }

    /**
     * @param DeprecationData $data
     * @return DeprecationData lowercase class keys
     */
    private function normalizeData(array $data): array
    {
        $normalized = [];
        foreach ($data as $class => $props) {
            foreach ($props as $prop => $meta) {
                $normalized[strtolower($class)][$prop] = $meta;
            }
        }

        return $normalized;
    }

    /**
     * @param DeprecationData $data lowercase class keys
     */
    private function findDataEntry(array $data, string $class, string $prop): ?array
    {
        foreach (ClassInfo::ancestry($class) as $ancestor) {
            $entry = $data[strtolower($ancestor)][$prop] ?? null;
            if ($entry !== null) {
                return $entry;
            }
        }

        return null;
    }

    private function propertyExists(string $class, string $prop): bool
    {
        foreach (ClassInfo::ancestry($class) as $ancestor) {
            if (property_exists($ancestor, $prop)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the configured value equals the property's declared default (private static) value.
     */
    private function isDefaultValue(string $class, string $prop, mixed $value): bool
    {
        foreach (ClassInfo::ancestry($class) as $ancestor) {
            if (!property_exists($ancestor, $prop)) {
                continue;
            }
            $reflection = new \ReflectionProperty($ancestor, $prop);
            return $reflection->isStatic() && $reflection->getDefaultValue() == $value;
        }

        return false;
    }

    private function changelogLink(?string $version): ?string
    {
        if ($version === null || !preg_match('/^(\d+)\./', $version, $m)) {
            return null;
        }

        return sprintf('https://docs.silverstripe.org/en/%s/changelogs/%s/#api-changes', $m[1], $version);
    }
}
