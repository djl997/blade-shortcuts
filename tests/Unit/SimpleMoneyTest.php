<?php

namespace Djl997\Tests\Unit;

use Djl997\Tests\TestCase;

class SimpleMoneyTest extends TestCase
{
    public function test_simple_money(): void
    {
        $this->blade('@simpleMoney()')->assertSee('€0.00', false);
        $this->blade('@simpleMoney(.99)')->assertSee('€0.99', false);
        $this->blade('@simpleMoney($price)', ['price' => 12.5])->assertSee('€12.50', false);
        $this->blade("@simpleMoney(0, 'USD')")->assertSee('$0.00', false);
        $this->blade("@simpleMoney(112327.20, 'USD', 'es')")->assertSee("112.327,20\u{A0}US\$", false);
    }
}
