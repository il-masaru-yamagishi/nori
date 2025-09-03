<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Generator;

use ConvWrapper\Nori\Console\Commands\DatabaseConnectionConfig;
use Howyi\Conv\CreateQueryReflector;
use Howyi\Conv\Operator\ConsoleOperator;
use Howyi\Conv\Structure\TableStructureInterface;
use PDO;

/**
 * @package ConvWrapper\Nori\Generator
 */
class MigrationReflector
{
    public function reflect(
        DatabaseConnectionConfig $config,
        ConsoleOperator $operator,
        PDO $pdo,
    ): void {
        $filter = fn(TableStructureInterface $table)
            => $config->getTargetTableFilterFunc()($table->getName());

        CreateQueryReflector::fromPDO(
            $pdo,
            $config->database,
            $config->schemasPath,
            $operator,
            $filter,
        );
    }
}
