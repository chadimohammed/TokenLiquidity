<?php
/**
 * Tests for TokenLiquidity
 */

use PHPUnit\Framework\TestCase;
use Tokenliquidity\Tokenliquidity;

class TokenliquidityTest extends TestCase {
    private Tokenliquidity $instance;

    protected function setUp(): void {
        $this->instance = new Tokenliquidity(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokenliquidity::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
