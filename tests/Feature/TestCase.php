<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Tests\Feature;

use Illuminate\Config\Repository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Orchestra\Testbench\Concerns\WithWorkbench;
use Orchestra\Testbench\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\Before;

abstract class TestCase extends BaseTestCase
{
    use WithWorkbench;
    protected const DATABASE_PATH = __DIR__ . '/../../workbench/database';
    protected const DATABASES = [
        'mysql57',
        'mysql80',
        'mysql84',
        'mariadb10',
        'mariadb11',
        'mariadb12',
    ];

    /** @var bool */
    protected $enablesPackageDiscoveries = true;

    #[Before]
    final public function fixDateTime(): void
    {
        Carbon::setTestNow('2025/01/01T00:00:00Z');
    }

    #[Before]
    final public function wipeDatabases(): void
    {
        $this->afterApplicationCreated(function (): void {
            foreach (self::DATABASES as $database) {
                Artisan::call('db:wipe', ['--database' => $database, '--force' => true]);
            }
        });
    }

    #[After]
    final public function cleanupDatabaseDirectories(): void
    {
        foreach (\glob(self::DATABASE_PATH . '/migrations/*/*.php') as $file) {
            @unlink($file);
        }
        foreach (\glob(self::DATABASE_PATH . '/schemas/*/*.sql') as $file) {
            @unlink($file);
        }
    }

    protected function defineEnvironment($app)
    {
        tap($app['config'], function (Repository $config) {
            $config->set('database.default', 'mysql57');
            $config->set('database.connections', [
                'mysql57' => [
                    'driver' => 'mysql',
                    'host' => env('MYSQL57_DB_HOST', 'mysql57'),
                    'port' => env('MYSQL57_DB_PORT', '3306'),
                    'database' => 'nori57',
                    'username' => env('DB_USERNAME', 'root'),
                    'password' => env('DB_PASSWORD', 'root'),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'schemas_path' => self::DATABASE_PATH . '/schemas/mysql57',
                    'migrations_path' => self::DATABASE_PATH . '/migrations/mysql57',
                ],
                'mysql80' => [
                    'driver' => 'mysql',
                    'host' => env('MYSQL80_DB_HOST', 'mysql80'),
                    'port' => env('MYSQL80_DB_PORT', '3306'),
                    'database' => 'nori80',
                    'username' => env('DB_USERNAME', 'root'),
                    'password' => env('DB_PASSWORD', 'root'),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'schemas_path' => self::DATABASE_PATH . '/schemas/mysql80',
                    'migrations_path' => self::DATABASE_PATH . '/migrations/mysql80',
                ],
                'mysql84' => [
                    'driver' => 'mysql',
                    'host' => env('MYSQL84_DB_HOST', 'mysql84'),
                    'port' => env('MYSQL84_DB_PORT', '3306'),
                    'database' => 'nori84',
                    'username' => env('DB_USERNAME', 'root'),
                    'password' => env('DB_PASSWORD', 'root'),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'schemas_path' => self::DATABASE_PATH . '/schemas/mysql84',
                    'migrations_path' => self::DATABASE_PATH . '/migrations/mysql84',
                ],
                'mariadb10' => [
                    'driver' => 'mysql',
                    'host' => env('MARIADB10_DB_HOST', 'mariadb10'),
                    'port' => env('MARIADB10_DB_PORT', '3306'),
                    'database' => 'mariadb10',
                    'username' => env('DB_USERNAME', 'root'),
                    'password' => env('DB_PASSWORD', 'root'),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'schemas_path' => self::DATABASE_PATH . '/schemas/mariadb10',
                    'migrations_path' => self::DATABASE_PATH . '/migrations/mariadb10',
                ],
                'mariadb11' => [
                    'driver' => 'mysql',
                    'host' => env('MARIADB11_DB_HOST', 'mariadb11'),
                    'port' => env('MARIADB11_DB_PORT', '3306'),
                    'database' => 'mariadb11',
                    'username' => env('DB_USERNAME', 'root'),
                    'password' => env('DB_PASSWORD', 'root'),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'schemas_path' => self::DATABASE_PATH . '/schemas/mariadb11',
                    'migrations_path' => self::DATABASE_PATH . '/migrations/mariadb11',
                ],
                'mariadb12' => [
                    'driver' => 'mysql',
                    'host' => env('MARIADB12_DB_HOST', 'mariadb12'),
                    'port' => env('MARIADB12_DB_PORT', '3306'),
                    'database' => 'mariadb12',
                    'username' => env('DB_USERNAME', 'root'),
                    'password' => env('DB_PASSWORD', 'root'),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                    'engine' => null,
                    'schemas_path' => self::DATABASE_PATH . '/schemas/mariadb12',
                    'migrations_path' => self::DATABASE_PATH . '/migrations/mariadb12',
                ],
                'sqlite' => [
                    'driver' => 'sqlite',
                    'database' => ':memory:',
                    'prefix' => '',
                    // will be ignored
                ],
            ]);
        });
    }
}
