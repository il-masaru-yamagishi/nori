<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Tests\Feature\Console\Commands\Migrations;

use ConvWrapper\Nori\Console\Commands\Migrations\NoriStatusCommand;
use ConvWrapper\Nori\Tests\Feature\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(NoriStatusCommand::class)]
final class NoriStatusCommandTest extends TestCase
{
    #[Test]
    public function testHandle(): void
    {
        $this->artisan('nori:status')->assertExitCode(0);
    }
}
