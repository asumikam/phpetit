<?php

declare(strict_types=1);

namespace PHPetit;

abstract class TestCase
{
    public function assertSame($expected, $actual): void
    {
        if ($expected === $actual) {
            return;
        }

        throw new \RuntimeException();
    }

    public function assertEquals($expected, $actual): void
    {
        if ($expected == $actual) {
            return;
        }

        throw new \RuntimeException();
    }
}