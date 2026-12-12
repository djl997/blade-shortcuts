<?php

namespace Djl997\Tests\Unit;

use Djl997\Tests\TestCase;

class PercentageTest extends TestCase
{
    public function testPercentage()
    {
        $this->assertSame('100%', $this->blade->render('@percentage(1)'));
        $this->assertSame('5.5%', $this->blade->render('@percentage(0.055)'));
        $this->assertSame('50%', $this->blade->render('@percentage(50)'));
        $this->assertSame('-5%', $this->blade->render('@percentage(-5)'));
        $this->assertSame('-50%', $this->blade->render('@percentage(-0.5)'));
    }
}
