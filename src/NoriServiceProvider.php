<?php

declare(strict_types=1);

namespace ConvWrapper\Nori;

use ConvWrapper\Nori\Console\Commands\Migrations\NoriFreshCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriGenerateCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriInstallCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriMigrateCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriReflectCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriRefreshCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriResetCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriRollbackCommand;
use ConvWrapper\Nori\Console\Commands\Migrations\NoriStatusCommand;
use Illuminate\Support\ServiceProvider;

/**
 * @package ConvWrapper\Nori
 */
class NoriServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                NoriFreshCommand::class,
                NoriGenerateCommand::class,
                NoriInstallCommand::class,
                NoriMigrateCommand::class,
                NoriReflectCommand::class,
                NoriRefreshCommand::class,
                NoriResetCommand::class,
                NoriRollbackCommand::class,
                NoriStatusCommand::class,
            ]);
        }
    }
}
