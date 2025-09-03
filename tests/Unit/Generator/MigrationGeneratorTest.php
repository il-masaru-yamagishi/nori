<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Tests\Unit\Generator;

use ConvWrapper\Nori\Generator\MigrationGenerator;
use ConvWrapper\Nori\Tests\Unit\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(MigrationGenerator::class)]
final class MigrationGeneratorTest extends TestCase
{
    public function testMigrationGenerator(): void
    {
        $generator = new MigrationGenerator();
        $this->markTestIncomplete();
    }
}
