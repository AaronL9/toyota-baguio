<?php

namespace Tests\App\Controllers;

use App\Controllers\SampleController;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;

class SampleControllerTest extends CIUnitTestCase
{
    use ControllerTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function testExample(): void
    {
        $result = $this->controller(SampleController::class)->execute('index');

        $this->assertTrue($result->isOK());
    }
}
