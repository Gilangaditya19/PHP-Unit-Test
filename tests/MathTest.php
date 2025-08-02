<?php

namespace Php\BelajarPhpUnitTest;

use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;

class MathTest extends TestCase
{
    public function testManual()
    {
        Assert::assertEquals(10, Math::sum([5, 5]));
        Assert::assertEquals(20, Math::sum([10, 10]));
        Assert::assertEquals(9, Math::sum([3, 3, 3]));
    }

    /**
     * @dataProvider mathSumData
     */
    public function testDataProvider(array $values, int $expected)
    {
        Assert::assertEquals($expected, Math::sum($values));
    }

    public function mathSumData(): array
    {
        return [
            [[5, 5], 10],
            [[10, 20], 30],
            [[], 0],
            [[4, 4, 4, 4, 4], 20],
        ];
    }


    /**
     * @testWith [[5, 5], 10]
     *           [[10, 20], 30]
     *           [[] , 0] 
     *           [[20, 40], 60]
     */
    public function testWith(array $values, int $expected)
    {
        Assert::assertEquals(Math::sum($values), $expected);
    }
}
