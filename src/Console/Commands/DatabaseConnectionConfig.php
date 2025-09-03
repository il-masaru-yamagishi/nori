<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands;

use Closure;

/**
 * Additional database configuration information used by Nori
 * @package ConvWrapper\Nori\Console\Commands
 */
final class DatabaseConnectionConfig
{
    /**
     * @param string $database Database name
     * @param string $schemasPath Path to schema files
     * @param string $migrationsPath Path to migration files
     * @param string|null $seederClass Seeder class name
     * @param string[] $ignoreTables Table names to ignore for migrations
     */
    public function __construct(
        public readonly string $database,
        public readonly string $schemasPath,
        public readonly string $migrationsPath,
        public readonly ?string $seederClass,
        public readonly array $ignoreTables = [],
    ) {}

    /**
     * Get a closure that filters migration target files.
     * @return Closure(string): bool
     */
    public function getTargetTableFilterFunc(): Closure
    {
        return fn(string $tableName)
            => !\in_array($tableName, ['migrations', ...$this->ignoreTables], true);
    }
}
