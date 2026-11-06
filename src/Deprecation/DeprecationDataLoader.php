<?php

declare(strict_types=1);

namespace Netwerkstatt\ConfigDeprecations\Deprecation;

use Composer\InstalledVersions;
use RuntimeException;
use Symfony\Component\Yaml\Yaml;

/**
 * Loads the curated deprecation data shipped with wernerkrauss/silverstripe-rector
 * (resources/deprecations/*.yml).
 *
 * @phpstan-type DeprecationEntry array{deprecated_in: string, removed_in: ?string, message: string, changelog: string}
 * @phpstan-type DeprecationData array<string, array<string, DeprecationEntry>>
 *         keyed by fully qualified class name, then config property name
 */
final class DeprecationDataLoader
{
    public const RECTOR_PACKAGE = 'wernerkrauss/silverstripe-rector';

    public function __construct(private readonly ?string $dataPath = null)
    {
    }

    /**
     * @return DeprecationData
     */
    public function load(): array
    {
        $path = $this->dataPath ?? $this->defaultDataPath();
        if ($path === null || !is_dir($path)) {
            throw new RuntimeException(sprintf(
                'Deprecation data not found. Either install %s (it ships the curated deprecation data in'
                . ' resources/deprecations/), or point the CONFIG_DEPRECATIONS_DATA_PATH env var to a data directory.',
                self::RECTOR_PACKAGE
            ));
        }

        $data = [];
        foreach (glob($path . '/*.yml') ?: [] as $file) {
            $parsed = Yaml::parseFile($file);
            if (!is_array($parsed)) {
                continue;
            }
            foreach ($parsed as $class => $props) {
                foreach ((array) $props as $prop => $meta) {
                    if (!is_array($meta)) {
                        continue;
                    }
                    $data[$class][$prop] = $meta + ['removed_in' => null];
                }
            }
        }

        return $data;
    }

    /**
     * Data path precedence:
     * 1. CONFIG_DEPRECATIONS_DATA_PATH env var (testing / overrides)
     * 2. resources/deprecations/ of an installed wernerkrauss/silverstripe-rector (canonical, centrally curated)
     * 3. resources/deprecations/ bundled with this module (fallback, kept in sync with silverstripe-rector)
     */
    private function defaultDataPath(): ?string
    {
        $envPath = getenv('CONFIG_DEPRECATIONS_DATA_PATH');
        if (is_string($envPath) && $envPath !== '') {
            return $envPath;
        }

        if (InstalledVersions::isInstalled(self::RECTOR_PACKAGE)) {
            $rectorPath = InstalledVersions::getInstallPath(self::RECTOR_PACKAGE) . '/resources/deprecations';
            if (is_dir($rectorPath)) {
                return $rectorPath;
            }
        }

        $bundled = dirname(__DIR__, 2) . '/resources/deprecations';
        return is_dir($bundled) ? $bundled : null;
    }
}
