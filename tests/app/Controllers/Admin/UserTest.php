<?php

namespace Tests\App\Controllers\Admin;

use App\Controllers\Admin\User;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\FilterTestTrait;

class UserTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;
    use FilterTestTrait;

    protected $DBGroup = 'tests';
    protected $migrate = false;

    protected function setUp(): void
    {
        parent::setUp();

        config('Database')->defaultGroup = 'tests';
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testFilterSuccessOnAdminRoutes()
    {
        $this->filtersConfig->globals['before'] = ['adminlogin'];

        $this->assertHasFilters('/admin/users/1', 'before');
    }

    public function testAdminCanDeleteUser()
    {
        // Arrange:
        $this->hasInDatabase('users', [
            'user_no'     => 9003,
            'user_lname'  => 'Doe',
            'user_fname'  => 'John',
            'user_uname'  => 'johndoe_test',
            'user_delete' => 0,
        ]);

        $headers = [
            'X-CSRF-TOKEN' => csrf_hash()
        ];

        $admin = [
            'user_no' => 1,
            'name' => 'Toyota Admin',
            'modules' => [1, 2],
            'access' => ['admin/vehicles', 'admin/variants', 'admin/users']
        ];

        try {
            // Act:
            $result = $this
                ->withHeaders($headers)
                ->withSession(['admin' => $admin])
                ->delete('/admin/users/9003');

            // Assert:
            $result->assertOK();

            $result->assertSessionHas('admin', $admin);

            $this->seeInDatabase('users', [
                'user_no'     => 9003,
                'user_delete' => 1,
            ]);
        } finally {
            // Restore the original value so CI4 can clean up the inserted row.
            $this->db->table('users')
                ->where('user_no', 9003)
                ->update(['user_delete' => 0]);
        }
    }
}
