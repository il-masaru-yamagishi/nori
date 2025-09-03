<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Tests\Feature\Console\Commands\Migrations;

use ConvWrapper\Nori\Console\Commands\Migrations\NoriRefreshCommand;
use ConvWrapper\Nori\Tests\Feature\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

#[CoversClass(NoriRefreshCommand::class)]
final class NoriRefreshCommandTest extends TestCase
{
    #[Test]
    public function testHandle(): void
    {
        $this->artisan('nori:refresh')->assertExitCode(0);
    }
}
