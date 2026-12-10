<?php

declare(strict_types=1);

namespace Netwerkstatt\ConfigDeprecations\Cli\Command;

use Netwerkstatt\ConfigDeprecations\Deprecation\ConfigDeprecationAuditor;
use Netwerkstatt\ConfigDeprecations\Deprecation\DeprecationDataLoader;
use SilverStripe\Dev\Command\DevCommand;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;

/**
 * Audits the merged project configuration (incl. YAML config files) for deprecated or removed
 * configuration properties and reports the file each finding originates from.
 *
 * Usage: vendor/bin/sake config:deprecated [--fail-on=removed|deprecated|none]
 */
class ConfigDeprecated extends DevCommand
{
    protected static string $commandName = 'config:deprecated';

    protected static string $description = 'Find deprecated or removed configuration properties in the merged'
        . ' project config (incl. YAML files), with file attribution. Deprecation data is provided by'
        . ' wernerkrauss/silverstripe-rector.';

    /** @config */
    private static array $permissions_for_browser_execution = [
        'CAN_DEV_CONFIG',
    ];

    public function getTitle(): string
    {
        return 'Deprecated configuration';
    }

    protected function getHeading(): string
    {
        return 'Deprecated / removed configuration properties in use';
    }

    public function getOptions(): array
    {
        return [
            new InputOption(
                'fail-on',
                null,
                InputOption::VALUE_REQUIRED,
                'Exit with code 1 when findings of this type exist: "removed" (default), "deprecated" or "none".',
                'removed'
            ),
        ];
    }

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $failOn = strtolower((string) $input->getOption('fail-on'));

        $auditor = new ConfigDeprecationAuditor(new DeprecationDataLoader());
        $findings = $auditor->audit();

        if ($findings === []) {
            $output->writeln('No deprecated or removed configuration properties in use.');
            return Command::SUCCESS;
        }

        $counts = [ConfigDeprecationAuditor::STATUS_DEPRECATED => 0, ConfigDeprecationAuditor::STATUS_REMOVED => 0];
        foreach ($findings as $finding) {
            $counts[$finding['status']]++;
            $versions = [];
            if ($finding['deprecated_in'] !== null) {
                $versions[] = 'deprecated in ' . $finding['deprecated_in'];
            }
            if ($finding['removed_in'] !== null) {
                $versions[] = 'removed in ' . $finding['removed_in'];
            }
            $output->writeln(sprintf(
                '[%s] %s::$%s%s (%s)',
                $finding['status'],
                $finding['class'],
                $finding['property'],
                $finding['file'] !== null ? ' in ' . $finding['file'] : '',
                implode(', ', $versions)
            ));
            $output->writeln('  ' . $finding['message']);
            if ($finding['changelog'] !== null) {
                $output->writeln('  See: ' . $finding['changelog']);
            }
        }

        $output->writeln(sprintf(
            '%d deprecated, %d removed.',
            $counts[ConfigDeprecationAuditor::STATUS_DEPRECATED],
            $counts[ConfigDeprecationAuditor::STATUS_REMOVED]
        ));

        $fail = ($failOn === 'removed' && $counts[ConfigDeprecationAuditor::STATUS_REMOVED] > 0)
            || ($failOn === 'deprecated' && array_sum($counts) > 0);

        return $fail ? Command::FAILURE : Command::SUCCESS;
    }
}
