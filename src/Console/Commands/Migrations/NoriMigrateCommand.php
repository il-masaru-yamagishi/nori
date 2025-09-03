<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

use Illuminate\Console\ConfirmableTrait;
use Symfony\Component\Console\Input\InputOption;
use Throwable;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 */
class NoriMigrateCommand extends NoriBaseCommand
{
    use ConfirmableTrait;

    /** @var string */
    protected $name = 'nori:migrate';

    /** @var string */
    protected $description = 'Run the database migrations for all configured databases.';

    public function handle(): int
    {
        if (!$this->confirmToProceed()) {
            return self::FAILURE;
        }

        try {
            foreach ($this->getConfigList() as $config) {
                $this->call('migrate', [
                    ...$this->input->getArguments(),
                    ...['--database' => $config->database],
                ]);
            }
        } catch (Throwable $e) {
            if ($this->option('graceful')) {
                $this->components->warn($e->getMessage());
                return self::SUCCESS;
            }

            throw $e;
        }

        return self::SUCCESS;
    }

    protected function getOptions()
    {
        return [
            ['force', null, InputOption::VALUE_NONE, 'Force the operation to run when in production'],
            ['path', null, InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY, 'The path(s) to the migrations files to be executed'],
            ['realpath', null, InputOption::VALUE_NONE, 'Indicate any provided migration file paths are pre-resolved absolute paths'],
            ['schema-path', null, InputOption::VALUE_OPTIONAL, 'The path to a schema dump file'],
            ['pretend', null, InputOption::VALUE_NONE, 'Dump the SQL queries that would be run'],
            ['seed', null, InputOption::VALUE_NONE, 'Indicates if the seed task should be re-run'],
            ['seeder', null, InputOption::VALUE_OPTIONAL, 'The class name of the root seeder'],
            ['step', null, InputOption::VALUE_NONE, 'Force the migrations to be run so they can be rolled back individually'],
            ['graceful', null, InputOption::VALUE_NONE, 'Return a successful exit code even if an error occurs'],
        ];
    }
}
