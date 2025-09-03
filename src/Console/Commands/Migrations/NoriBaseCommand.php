<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

use ConvWrapper\Nori\Console\Commands\DatabaseConnectionConfig;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Console\Isolatable;
use Illuminate\Database\Console\Migrations\BaseCommand;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 */
abstract class NoriBaseCommand extends BaseCommand implements Isolatable
{
    /**
     * @return DatabaseConnectionConfig[]
     */
    protected function getConfigList(): array
    {
        $config = $this->getLaravel()->get('config');
        \assert($config instanceof Repository);
        /**
         * @var array<string, array{
         *   schemas_path?: string,
         *   migrations_path?: string,
         *   seeder_class?: string|null
         * }>
         */
        $connections = $config->get('database.connections');

        $databaseConnections = [];
        foreach ($connections as $key => $config) {
            if (!\array_key_exists('schemas_path', $config)) {
                continue;
            }
            if (!\array_key_exists('migrations_path', $config)) {
                continue;
            }
            $databaseConnections[] = new DatabaseConnectionConfig(
                database: $key,
                schemasPath: $config['schemas_path'],
                migrationsPath: $config['migrations_path'],
                seederClass: $config['seeder_class'] ?? null,
            );
        }
        return $databaseConnections;
    }
}
