<?php

namespace Tests\App\Controllers;

use App\Controllers\Admin\Color;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;

class ColorTest extends CIUnitTestCase
{
    use ControllerTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function testShowColors(): void
    {
        $result = $this->withUri('http://toyota-baguio.test/admin/colors')
            ->controller(Color::class)
            ->execute('index');

        $this->assertTrue($result->isOK());
    }
}
