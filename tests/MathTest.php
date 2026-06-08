<?php
namespace Tests;

use App\Math;
use PHPUnit\Framework\TestCase;

class MathTest extends TestCase
{
    public function testAdd() {
        $math = new Math();
        $result = $math->add(2, 3);
        $this->assertEquals(5, $result);
    }
}