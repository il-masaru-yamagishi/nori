<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Tests\Feature\Console\Commands\Migrations;

use ConvWrapper\Nori\Console\Commands\Migrations\NoriReflectCommand;
use ConvWrapper\Nori\Tests\Feature\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(NoriReflectCommand::class)]
final class NoriReflectCommandTest extends TestCase
{
    #[Test]
    public function testHandle(): void
    {
        $this->artisan('nori:reflect')->assertExitCode(0);

        $this->markTestIncomplete('Should assert schema files exist');
    }
}
