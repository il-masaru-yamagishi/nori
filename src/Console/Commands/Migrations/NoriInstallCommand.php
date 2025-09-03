<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 */
class NoriInstallCommand extends NoriBaseCommand
{
    /** @var string */
    protected $name = 'nori:install';

    /** @var string */
    protected $description = 'Create the migration repository for all configured databases.';

    public function handle(): int
    {
        foreach ($this->getConfigList() as $config) {
            $this->call('migrate:install', [
                '--database' => $config->database,
            ]);
        }

        return self::SUCCESS;
    }
}
