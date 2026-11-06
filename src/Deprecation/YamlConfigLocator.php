<?php

declare(strict_types=1);

namespace Netwerkstatt\ConfigDeprecations\Deprecation;

use SilverStripe\Core\Manifest\ModuleLoader;
use Symfony\Component\Yaml\Yaml;

/**
 * Locates the YAML config file that sets a given class/property pair.
 *
 * Silverstripe YAML config files may contain multiple `---` separated documents
 * with headers (Name:, After:, Only:, ...), so files are split into documents
 * before parsing.
 */
final class YamlConfigLocator
{
    /** @var array<string, array<string, array<string, mixed>>> file path => parsed content (class keys lowercased) */
    private array $fileCache = [];

    /**
     * @return string|null path relative to BASE_PATH, or null if the key is not set in any YAML file
     */
    public function findFile(string $class, string $property): ?string
    {
        foreach ($this->getConfigFiles() as $file) {
            foreach ($this->parseFile($file) as $classKey => $props) {
                if (is_array($props) && array_key_exists($property, $props) && strcasecmp($classKey, $class) === 0) {
                    $relative = $this->relativePath($file);
                    return $relative ?? $file;
                }
            }
        }

        return null;
    }

    /**
     * @return string[] absolute paths of all YAML config files of all modules (incl. app)
     */
    private function getConfigFiles(): array
    {
        $dirs = [];
        foreach (ModuleLoader::inst()->getManifest()->getModules() as $module) {
            $configDir = $module->getPath() . '/_config';
            if (is_dir($configDir)) {
                $dirs[] = $configDir;
            }
        }

        $files = [];
        foreach ($dirs as $dir) {
            $directory = new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS);
            $iterator = new \RecursiveIteratorIterator($directory);
            foreach ($iterator as $file) {
                if ($file->isFile() && preg_match('/\.(yml|yaml)$/i', $file->getFilename())) {
                    $files[] = $file->getPathname();
                }
            }
        }
        sort($files);

        return $files;
    }

    /**
     * Parses a YAML config file into a map of lowercase class name => properties.
     *
     * @return array<string, array<string, mixed>>
     */
    private function parseFile(string $file): array
    {
        if (isset($this->fileCache[$file])) {
            return $this->fileCache[$file];
        }

        $content = file_get_contents($file);
        $result = [];
        if ($content === false) {
            return $this->fileCache[$file] = $result;
        }

        // Split into documents on `---` separator lines, skipping header documents
        foreach (preg_split('/^---\s*$/m', $content) as $document) {
            $parsed = Yaml::parse($document);
            if (!is_array($parsed)) {
                continue;
            }
            foreach ($parsed as $class => $props) {
                if (is_string($class) && is_array($props)) {
                    $result[strtolower($class)] = $props;
                }
            }
        }

        return $this->fileCache[$file] = $result;
    }

    private function relativePath(string $file): ?string
    {
        $base = defined('BASE_PATH') ? BASE_PATH : null;
        if ($base === null || !str_starts_with($file, $base . DIRECTORY_SEPARATOR)) {
            return null;
        }

        return substr($file, strlen($base) + 1);
    }
}
