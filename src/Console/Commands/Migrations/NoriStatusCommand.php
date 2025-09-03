<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Console\Commands\Migrations;

use Symfony\Component\Console\Input\InputOption;

/**
 * @package ConvWrapper\Nori\Console\Commands\Migrations
 */
class NoriStatusCommand extends NoriBaseCommand
{
    /** @var string */
    protected $name = 'nori:status';

    /** @var string */
    protected $description = 'Show the status of each migration for all configured databases.';

    public function handle(): int
    {
        foreach ($this->getConfigList() as $config) {
            $this->call('migrate:status', [
                ...$this->input->getArguments(),
                ...['--database' => $config->database],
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
            ['pending', null, InputOption::VALUE_OPTIONAL, 'Only list pending migrations', false],
            ['path', null, InputOption::VALUE_OPTIONAL | InputOption::VALUE_IS_ARRAY, 'The path(s) to the migrations files to use'],
            ['realpath', null, InputOption::VALUE_NONE, 'Indicate any provided migration file paths are pre-resolved absolute paths'],
        ];
    }
}
