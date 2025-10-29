<?php

namespace FalconSearch\Tests;

use PHPUnit\Framework\TestCase;
use FalconSearch\Sessions\Search;

/**
 * Test for Sessions\Search class
 */
class SessionsSearchTest extends TestCase
{
    public function testSessionConstants(): void
    {
        $this->assertEquals('arama', Search::ARAMA_SESSION_KEY);
        $this->assertEquals('grup', Search::GRUP_SESSION_KEY);
        $this->assertEquals('grup_label', Search::GRUP_SESSION_LABEL);
    }

    public function testConstructor(): void
    {
        $search = new Search();
        $this->assertInstanceOf(Search::class, $search);
    }
}
