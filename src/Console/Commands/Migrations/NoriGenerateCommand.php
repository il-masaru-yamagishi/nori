<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

use ConvWrapper\Nori\Generator\MigrationGenerator;
use Howyi\Conv\Operator\ConsoleOperator;
use Illuminate\Database\DatabaseManager;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 */
class NoriGenerateCommand extends NoriBaseCommand
{
    /** @var string */
    protected $name = 'nori:generate';

    /** @var string */
    protected $description = 'Generate migration files by comparing the schema files with the current state of the database for each configured database.';

    public function handle(
        DatabaseManager $databaseManager,
        MigrationGenerator $migrationGenerator,
    ): int {
        $this->call('nori:migrate');

        foreach ($this->getConfigList() as $config) {
            $question = $this->getHelper('question');
            \assert($question instanceof \Symfony\Component\Console\Helper\QuestionHelper);
            $operator = new ConsoleOperator(
                $question,
                $this->input,
                $this->output,
            );
            $connection = $databaseManager->connection($config->database);
            $pdo = $connection->getPdo();
            $migrationGenerator->generate(
                $config,
                $operator,
                $pdo,
            );
        }

        return self::SUCCESS;
    }
}
