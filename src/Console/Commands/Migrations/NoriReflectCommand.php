<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

use ConvWrapper\Nori\Generator\MigrationReflector;
use Howyi\Conv\Operator\ConsoleOperator;
use Illuminate\Database\DatabaseManager;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 */
class NoriReflectCommand extends NoriBaseCommand
{
    /** @var string */
    protected $name = 'nori:reflect';

    /** @var string */
    protected $description = 'Reflect the current state of the database to the schema files for each configured database.';

    public function handle(
        DatabaseManager $databaseManager,
        MigrationReflector $reflector,
    ): int {
        $this->call('nori:install');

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
            $reflector->reflect(
                $config,
                $operator,
                $pdo,
            );
        }

        return self::SUCCESS;
    }
}
