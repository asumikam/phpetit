<?php

declare(strict_types=1);

use PHPetit\TestCase;

class ExampleTest extends TestCase
{
    public function test_assertSame(): void
    {
        $expect = 3;
        $actual = 3;

        $this->assertSame($expect, $actual);
    }

    public function test_assertSameFailed(): void
    {
        $expect = 3;
        $actual = '3';

        $this->assertSame($expect, $actual);
    }

    public function test_assertEquals(): void
    {
        $expect = 3;
        $actual = '3';

        $this->assertEquals($expect, $actual);
    }

    public function test_assertTrue(): void
    {
        $actual = empty(0);

        $this->assertSame(true, $actual);
    }

    public function test_assertCount(): void
    {
        $actual = [
            'o',
            'd',
            'a',
            'w',
            'a',
            'r',
            'a',
        ];

        $this->assertSame(7, count($actual));
    }
}