<?php

namespace Djl997\Tests\Unit;

use Djl997\Tests\TestCase;

class DateTest extends TestCase
{
    public function testCarbon()
    {
        $blade = '@carbon(now())';

        $this->assertSame(now()->format('Y-m-d H:i:s'), $this->blade->render($blade));
    }

    public function testDate()
    {
        $blade = '@date(now())';

        $this->assertSame(now()->format('F j, Y'), $this->blade->render($blade));
    }

    public function testDateWithoutArgument()
    {
        $this->assertSame(now()->format('F j, Y'), $this->blade->render('@date()'));
        $this->assertSame(now()->format('F j, Y'), $this->blade->render('@date'));
    }

    public function testDateTime()
    {
        $blade = '@datetime';

        $this->assertSame(now()->format('F j, Y g:i A'), $this->blade->render($blade));
    }

    public function testYear()
    {
        $blade = '@year(now())';

        $this->assertSame(now()->format('Y'), $this->blade->render($blade));
    }

    public function testMonth()
    {
        $blade = '@month(now())';

        $this->assertSame(now()->format('F'), $this->blade->render($blade));
    }

    public function testDay()
    {
        $blade = '@day(now())';

        $this->assertSame(now()->format('l'), $this->blade->render($blade));
    }

    public function testTime()
    {
        $blade = '@time';

        $this->assertSame(now()->format('g:i A'), $this->blade->render($blade));
    }

    public function testNullTime()
    {
        $blade = '@time(null)';

        $this->assertSame('', $this->blade->render($blade));
    }

    public function testNullVarTime()
    {
        $blade = 
        '@php
        $foo = null;
        @endphp
        @time($foo)';

        $this->assertSame('', $this->blade->render($blade));
    }


    public function testNullDate()
    {
        $blade = '@date(null)';

        $this->assertSame('', $this->blade->render($blade));
    }

    public function testNullVariableDate()
    {
        $blade = 
        '@php
        $foo = null;
        @endphp
        @date($foo)';

        $this->assertSame('', $this->blade->render($blade));
    }

    public function testNullDateTime()
    {
        $blade = '@datetime(null)';

        $this->assertSame('', $this->blade->render($blade));
    }

    public function testNullVariableDateTime()
    {
        $blade = 
        '@php
        $foo = null;
        @endphp
        @datetime($foo)';

        $this->assertSame('', $this->blade->render($blade));
    }

    public function testDateOrDiff()
    {
        $this->assertSame('2 hours ago', $this->blade->render("@date(now()->subHours(2), 'dateOrDiff')"));
        $this->assertSame(now()->subHours(30)->format('F j, Y'), $this->blade->render("@date(now()->subHours(30), 'dateOrDiff')"));
        $this->assertSame(now()->addHours(30)->format('F j, Y'), $this->blade->render("@date(now()->addHours(30), 'dateOrDiff')"));
    }
}
