<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Tests\Feature\Console\Commands\Migrations;

use ConvWrapper\Nori\Console\Commands\Migrations\NoriGenerateCommand;
use ConvWrapper\Nori\Tests\Feature\TestCase;
use Illuminate\Database\DatabaseManager;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(NoriGenerateCommand::class)]
final class NoriGenerateCommandTest extends TestCase
{
    #[Before]
    final public function setupTable(): void
    {
        $this->afterApplicationCreated(function (): void {
            $db = $this->app->get('db');
            \assert($db instanceof DatabaseManager);
            foreach (self::DATABASES as $database) {
                $db->connection($database)->statement(
                    <<<'EOL'
                                            CREATE TABLE usersa (
                                                id INT PRIMARY KEY AUTO_INCREMENT,
                                                name VARCHAR(255) NOT NULL,
                                                email VARCHAR(255) NOT NULL UNIQUE,
                                                password VARCHAR(255) NOT NULL
                                            );
                        EOL
                );
            }
        });
    }

    #[Test]
    public function testHandle(): void
    {
        $this->artisan('nori:generate')->assertExitCode(0);

        $this->markTestIncomplete('Should assert migration file exists');
    }
}
