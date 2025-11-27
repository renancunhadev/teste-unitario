<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Calculadora.php';

class CalculadoraTest extends TestCase
{
    public function testSomar()
    {
        $calc = new Calculadora();
        $this->assertEquals(10, $calc->somar(5, 5));
    }

    public function testSubtrair()
    {
        $calc = new Calculadora();
        $this->assertEquals(5, $calc->subtrair(10, 5));
    }

    public function testMultiplicar()
    {
        $calc = new Calculadora();
        $this->assertEquals(20, $calc->multiplicar(4, 5));
    }
}
