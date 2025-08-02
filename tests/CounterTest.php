<?php

namespace Php\BelajarPhpUnitTest;

use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertEquals;

class CounterTest extends TestCase
{

    private Counter $counter;

    public function setUp(): void
    {
        $this->counter = new Counter();
        echo "Berhasil" . PHP_EOL;
    }

    public function testCounter()
    {

        $this->counter->increment();
        $this->counter->increment();

        Assert::assertEquals(2, $this->counter->getCounter());
    }

    public function testIncrement()
    {

        $this->counter->increment();

        Assert::markTestIncomplete("ini belum selesai");
    }

    public function testSkip()
    {
        self::markTestIncomplete("Test ini akan di skip");
        echo "ini akan di skip" . PHP_EOL;
    }

    public function testFirst(): Counter
    {

        $this->counter->increment();
        $this->assertEquals(1, $this->counter->getCounter());

        return $this->counter;
    }

    /**
     * @depends testFirst
     */

    public function testSecond(Counter $counter)
    {
        $counter->increment();
        $this->assertEquals(2, $counter->getCounter());
    }

    protected function tearDown(): void
    {
        echo "Tear Down" . PHP_EOL;
    }

    protected function after(): void
    {
        echo "After" . PHP_EOL;
    }

    /**
     * @requires OSFAMILY Linux
     * @requires PHP 8.0
     */
    public function testOnlyForLinuxAndPhp8()
    {
        self::assertTrue(true, "This test runs only on Linux and PHP 8.0 or higher");
    }
}
