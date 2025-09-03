<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

use Illuminate\Console\ConfirmableTrait;
use Symfony\Component\Console\Input\InputOption;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 * @see Illuminate\Database\Console\Migrations\FreshCommand
 */
class NoriFreshCommand extends NoriBaseCommand
{
    use ConfirmableTrait;

    /** @var string */
    protected $name = 'nori:fresh';

    /** @var string */
    protected $description = 'Drop all tables and re-run all migrations for each configured database.';

    public function handle(): int
    {
        if (!$this->confirmToProceed()) {
            return self::FAILURE;
        }

        foreach ($this->getConfigList() as $config) {
            $this->call('migrate:fresh', [
                ...$this->input->getArguments(),
                ...[
                    '--database' => $config->database,
                    '--force' => true,
                ],
            ]);
        }

        return self::SUCCESS;
    }

    protected function getOptions()
    {
        return [
            // ['database', null, InputOption::VALUE_OPTIONAL, 'The database connection to use'],
            ['drop-views', null, InputOption::VALUE_NONE, 'Drop all tables and views'],
            ['drop-types', null, InputOption::VALUE_NONE, 'Drop all tables and types (Postgres only)'],
            ['force', null, InputOption::VALUE_NONE, 'Force the operation to run when in production'],
            ['path', null, InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY, 'The path(s) to the migrations files to be executed'],
            ['realpath', null, InputOption::VALUE_NONE, 'Indicate any provided migration file paths are pre-resolved absolute paths'],
            ['schema-path', null, InputOption::VALUE_OPTIONAL, 'The path to a schema dump file'],
            ['seed', null, InputOption::VALUE_NONE, 'Indicates if the seed task should be re-run'],
            ['seeder', null, InputOption::VALUE_OPTIONAL, 'The class name of the root seeder'],
            ['step', null, InputOption::VALUE_NONE, 'Force the migrations to be run so they can be rolled back individually'],
        ];
    }
}
