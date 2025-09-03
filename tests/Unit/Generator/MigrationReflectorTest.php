<?php

declare(strict_types=1);

namespace ConvWrapper\Nori\Tests\Unit\Generator;

use ConvWrapper\Nori\Generator\MigrationReflector;
use ConvWrapper\Nori\Tests\Unit\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(MigrationReflector::class)]
final class MigrationReflectorTest extends TestCase
{
    public function testMigrationReflector(): void
    {
        $reflector = new MigrationReflector();
        $this->markTestIncomplete();
    }
}
