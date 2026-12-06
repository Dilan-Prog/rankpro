<?php

namespace Tests\Unit\Graficas;

use App\Support\Graficas\Escala;
use App\Support\Graficas\Formato;
use PHPUnit\Framework\TestCase;

class FormatoTest extends TestCase
{
    public function test_formatos_de_valor(): void
    {
        $this->assertSame('23,890', Formato::valor(23890));
        $this->assertSame('2.5', Formato::valor(2.5));
        $this->assertSame('$9,000', Formato::valor(9000, 'moneda'));
        $this->assertSame('$140k', Formato::valor(140000, 'moneda'));
        $this->assertSame('$1.2 M', Formato::valor(1200000, 'moneda'));
        $this->assertSame('$2 M', Formato::valor(2000000, 'moneda'));
        $this->assertSame('2.5 %', Formato::valor(2.5, 'porcentaje'));
        $this->assertSame('40 %', Formato::valor(40, 'porcentaje'));
    }

    public function test_etiquetas_de_eje(): void
    {
        $this->assertSame('$250k', Formato::eje(250000, 'moneda'));
        $this->assertSame('$2.5k', Formato::eje(2500, 'moneda'));
        $this->assertSame('$1.25 M', Formato::eje(1250000, 'moneda'));
        $this->assertSame('25k', Formato::eje(25000));
        $this->assertSame('1,000', Formato::eje(1000));
        $this->assertSame('0', Formato::eje(0));
        $this->assertSame('7.5 %', Formato::eje(7.5, 'porcentaje'));
    }

    public function test_ticks_redondos(): void
    {
        $this->assertSame([0.0, 10000.0, 20000.0, 30000.0, 40000.0], Escala::ticks(38900));
        $this->assertSame([0.0, 100000.0, 200000.0, 300000.0, 400000.0, 500000.0], Escala::ticks(489200));
        $this->assertSame([0.0, 200.0, 400.0, 600.0, 800.0], Escala::ticks(800));
        $this->assertSame([0.0, 1.0, 2.0, 3.0], Escala::ticks(3));
        $this->assertSame(1.0, max(Escala::ticks(0)), 'sin datos el eje va de 0 a 1');

        foreach ([7, 46, 99, 489.2, 1234, 23890, 540000, 1e6 + 1] as $max) {
            $ticks = Escala::ticks($max);
            $this->assertGreaterThanOrEqual($max, end($ticks));
            $paso = $ticks[1] - $ticks[0];
            $mantisa = $paso / 10 ** floor(log10($paso));
            $this->assertContains(round($mantisa, 6), [1.0, 2.0, 2.5, 5.0], "paso $paso para $max");
        }
    }
}
