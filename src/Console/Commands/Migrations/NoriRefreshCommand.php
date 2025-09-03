<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

use Illuminate\Console\ConfirmableTrait;
use Symfony\Component\Console\Input\InputOption;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 */
class NoriRefreshCommand extends NoriBaseCommand
{
    use ConfirmableTrait;

    /** @var string */
    protected $name = 'nori:refresh';

    /** @var string */
    protected $description = 'Drop all tables and re-run all migrations for all configured databases.';

    public function handle(): int
    {
        if (!$this->confirmToProceed()) {
            return self::FAILURE;
        }

        foreach ($this->getConfigList() as $config) {
            $this->call('migrate:refresh', [
                ...$this->input->getArguments(),
                ...['--database' => $config->database, '--force' => true],
            ]);
        }

        return self::SUCCESS;
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            // ['database', null, InputOption::VALUE_OPTIONAL, 'The database connection to use'],
            ['force', null, InputOption::VALUE_NONE, 'Force the operation to run when in production'],
            ['path', null, InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY, 'The path(s) to the migrations files to be executed'],
            ['realpath', null, InputOption::VALUE_NONE, 'Indicate any provided migration file paths are pre-resolved absolute paths'],
            ['seed', null, InputOption::VALUE_NONE, 'Indicates if the seed task should be re-run'],
            ['seeder', null, InputOption::VALUE_OPTIONAL, 'The class name of the root seeder'],
            ['step', null, InputOption::VALUE_OPTIONAL, 'The number of migrations to be reverted & re-run'],
        ];
    }
}
