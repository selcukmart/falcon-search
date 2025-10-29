<?php

namespace FalconSearch\Tests;

use PHPUnit\Framework\TestCase;
use FalconSearch\CustomSearch\CustomSearchInterface;

/**
 * Test for CustomSearchInterface
 */
class CustomSearchInterfaceTest extends TestCase
{
    public function testInterfaceExists(): void
    {
        $this->assertTrue(interface_exists(CustomSearchInterface::class));
    }

    public function testInterfaceHasRequiredMethods(): void
    {
        $reflection = new \ReflectionClass(CustomSearchInterface::class);
        
        $this->assertTrue($reflection->hasMethod('__construct'));
        $this->assertTrue($reflection->hasMethod('searchArray'));
        $this->assertTrue($reflection->hasMethod('sql'));
    }
}
