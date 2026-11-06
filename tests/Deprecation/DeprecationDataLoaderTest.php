<?php

declare(strict_types=1);

namespace Netwerkstatt\ConfigDeprecations\Tests\Deprecation;

use Netwerkstatt\ConfigDeprecations\Deprecation\DeprecationDataLoader;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class DeprecationDataLoaderTest extends TestCase
{
    public function testLoadReadsAllYamlFilesFromDataPath(): void
    {
        $loader = new DeprecationDataLoader(__DIR__ . '/Fixture/deprecations');
        $data = $loader->load();

        $this->assertArrayHasKey('SilverStripe\Control\Session', $data);
        $session = $data['SilverStripe\Control\Session'];
        $this->assertArrayHasKey('session_store_path', $session);
        $this->assertSame('6.1.0', $session['session_store_path']['deprecated_in']);
        $this->assertNull($session['session_store_path']['removed_in']);
        $this->assertSame(
            'https://docs.silverstripe.org/en/6/changelogs/6.1.0/#api-changes',
            $session['session_store_path']['changelog']
        );
        $this->assertArrayHasKey('sessionCacheLimiter', $session);
    }

    public function testLoadThrowsHelpfulMessageWhenDataPathMissing(): void
    {
        $loader = new DeprecationDataLoader(__DIR__ . '/Fixture/does-not-exist');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/wernerkrauss\/silverstripe-rector/');
        $loader->load();
    }

    public function testEnvVarOverridesDefaultDataPath(): void
    {
        putenv('CONFIG_DEPRECATIONS_DATA_PATH=' . __DIR__ . '/Fixture/deprecations');
        try {
            $loader = new DeprecationDataLoader();
            $data = $loader->load();
            $this->assertArrayHasKey('SilverStripe\Control\Session', $data);
        } finally {
            putenv('CONFIG_DEPRECATIONS_DATA_PATH');
        }
    }

    public function testBundledDataIsUsedAsFallback(): void
    {
        // silverstripe-rector is not installed in this dev environment, so the bundled copy must be used
        putenv('CONFIG_DEPRECATIONS_DATA_PATH');
        $loader = new DeprecationDataLoader();
        $data = $loader->load();

        $this->assertArrayHasKey('SilverStripe\Control\Session', $data);
        $this->assertArrayHasKey('session_store_path', $data['SilverStripe\Control\Session']);
    }
}
