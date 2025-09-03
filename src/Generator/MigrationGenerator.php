<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Generator;

use Closure;
use ConvWrapper\Nori\Console\Commands\DatabaseConnectionConfig;
use Howyi\Conv\DatabaseStructureFactory;
use Howyi\Conv\Migration\Database\Migration;
use Howyi\Conv\Migration\Table\TableMigrationInterface;
use Howyi\Conv\MigrationGenerator as ConvMigrationGenerator;
use Howyi\Conv\MigrationType;
use Howyi\Conv\Operator\ConsoleOperator;
use Howyi\Conv\Operator\OperatorInterface;
use Howyi\Conv\Structure\DatabaseStructure;
use Howyi\Conv\Structure\TableStructureInterface;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use PDO;

/**
 * Generates migration files for Laravel by comparing the schema files of CREATE TABLE statements
 * with the current state of the database.
 * @package ConvWrapper\Nori\Generator
 */
class MigrationGenerator
{
    public function generate(
        DatabaseConnectionConfig $config,
        ConsoleOperator $operator,
        PDO $pdo,
    ): void {
        $filter = fn(TableStructureInterface $table)
            => $config->getTargetTableFilterFunc()($table->getName());

        // Generate schema information from CREATE TABLE statements
        $schemaDbStructure = $this->getDbStructureFromSchemaFile(
            $pdo,
            $config->schemasPath,
            $operator,
            $filter,
        );

        // Generate schema information from PDO
        $runtimeDbStructure = $this->getDbStructureFromPDO(
            $pdo,
            $config->database,
            $filter,
        );

        // Generate alter migrations
        $alterMigrations = $this->generateMigration(
            $runtimeDbStructure,
            $schemaDbStructure,
            $operator,
        );

        $generatedContents = [];
        $stub = \file_get_contents(__DIR__ . '/MigrationFile.stub');
        \assert(\is_string($stub));

        // Loop through each migration
        foreach ($alterMigrations->getMigrationList() as $migration) {
            $fileName = $this->getFileName($migration);

            // Generate migration file content
            $content = \sprintf(
                $stub,
                $migration->getUp(),
                $migration->getDown(),
            );
            $generatedContents[$fileName] = $content;

            // Output the results
            $operator->output("<fg=green>### TABLE NAME: {$migration->getTableName()}</>");
            $operator->output('<fg=yellow>--------- UP ---------</>');
            $operator->output("<fg=blue>{$migration->getUp()}</>");
            $operator->output('<fg=yellow>-------- DOWN --------</>');
            $operator->output("<fg=magenta>{$migration->getDown()}</>\n\n");
        }

        // Writes the generated migration files to disk
        foreach ($generatedContents as $fileName => $content) {
            \file_put_contents(
                \sprintf('%s/%s', $config->migrationsPath, $fileName),
                $content,
            );
        }

        $operator->output(
            \sprintf(
                '<fg=green>Generated %d migration files.</>',
                \count($generatedContents),
            ),
        );
    }

    /**
     * Generates migration file name.
     * @param TableMigrationInterface $migration
     * @return string
     * @throws InvalidArgumentException
     */
    private function getFileName(TableMigrationInterface $migration): string
    {
        $prefix = match ($migration->getType()) {
            MigrationType::CREATE, MigrationType::VIEW_CREATE => 'create',
            MigrationType::ALTER => 'alter', // @codeCoverageIgnore
            MigrationType::DROP, MigrationType::VIEW_DROP => 'drop', // @codeCoverageIgnore
            MigrationType::CREATE_OR_REPLACE => 'create_or_replace', // @codeCoverageIgnore
            MigrationType::VIEW_RENAME => 'rename', // @codeCoverageIgnore
            default => throw new InvalidArgumentException('Unknown migration type:' . $migration->getType()),
        };

        $tableName = $migration->getTableName();

        return \sprintf(
            '%s_%s_%s.php',
            Carbon::now()->format('Y_m_d_His'),
            $prefix,
            $tableName,
        );
    }

    /**
     * Generates schema information from CREATE TABLE statements.
     * @param PDO $pdo
     * @param string $schemasPath
     * @param OperatorInterface $operator
     * @param Closure $filter
     * @param bool $drop
     * @return DatabaseStructure
     * @codeCoverageIgnore
     */
    protected function getDbStructureFromSchemaFile(
        PDO $pdo,
        string $schemasPath,
        OperatorInterface $operator,
        Closure $filter,
        bool $drop = true,
    ): DatabaseStructure {
        return DatabaseStructureFactory::fromSqlDir(
            $pdo,
            $schemasPath,
            $operator,
            $filter,
            $drop,
        );
    }

    /**
     * Generates schema information from PDO.
     * @param PDO $pdo
     * @param string $database
     * @param Closure $filter
     * @return DatabaseStructure
     * @codeCoverageIgnore
     */
    protected function getDbStructureFromPDO(
        PDO $pdo,
        string $database,
        Closure $filter,
    ): DatabaseStructure {
        return DatabaseStructureFactory::fromPDO(
            $pdo,
            $database,
            $filter,
        );
    }

    /**
     * Generates migration files from the differences
     * @param DatabaseStructure $runtimeDbStructure
     * @param DatabaseStructure $schemaDbStructure
     * @param OperatorInterface $operator
     * @return Migration
     * @codeCoverageIgnore
     */
    protected function generateMigration(
        DatabaseStructure $runtimeDbStructure,
        DatabaseStructure $schemaDbStructure,
        OperatorInterface $operator,
    ): Migration {
        return ConvMigrationGenerator::generate(
            $runtimeDbStructure,
            $schemaDbStructure,
            $operator,
        );
    }
}
