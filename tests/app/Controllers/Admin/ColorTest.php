<?php

namespace Tests\App\Controllers;

use App\Controllers\Admin\Color;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

class ColorTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
    }


    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testPage()
    {
        $result = $this->call('GET', '/admin/colors');

        $this->assertTrue($result->isOK());
    }
}
