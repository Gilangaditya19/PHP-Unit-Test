<?php

namespace Php\BelajarPhpUnitTest;

use Exception;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;

class PersonTest extends TestCase
{

    private Person $person;

    public function setUp(): void
    {
        $this->person = new Person("Gilang");
    }

    public function testSuccess()
    {
        Assert::assertEquals("Hello Gilang, my name is Gilang", $this->person->sayHello("Gilang"));
    }

    public function testFailure()
    {
        $this->expectException(\Exception::class);
        $this->person->sayHello(null);
    }

    public function testGoodByeSuccess()
    {
        $this->expectOutputString("Good Bye Gilang" . PHP_EOL);
        $this->person->sayGoodBye("Gilang");
    }
}
