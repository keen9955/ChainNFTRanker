<?php
/**
 * Tests for ChainNFTRanker
 */

use PHPUnit\Framework\TestCase;
use Chainnftranker\Chainnftranker;

class ChainnftrankerTest extends TestCase {
    private Chainnftranker $instance;

    protected function setUp(): void {
        $this->instance = new Chainnftranker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainnftranker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
