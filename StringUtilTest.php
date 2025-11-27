<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/StringUtil.php';

class StringUtilTest extends TestCase
{
    public function testMaiuscula()
    {
        $util = new StringUtil();
        $this->assertEquals("PHP", $util->maiuscula("php"));
    }

    public function testMinuscula()
    {
        $util = new StringUtil();
        $this->assertEquals("php", $util->minuscula("PHP"));
    }

    public function testTamanho()
    {
        $util = new StringUtil();
        $this->assertEquals(3, $util->tamanho("php"));
    }
}
