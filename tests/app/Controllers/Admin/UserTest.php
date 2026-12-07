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

    protected $DBGroup = 'tests';
    protected $refresh = false;
    protected $migrate = false;

    protected function setUp(): void
    {
        parent::setUp();

        config('Database')->defaultGroup = 'tests';
    }

    protected function tearDown(): void
    {
        $this->clearInsertCache();

        parent::tearDown();
    }

    public function testAdminCanUpdateUserInformation(): void
    {
        // Arrange: Create a test user.
        $this->hasInDatabase('users', ['user_no' => 9001]);

        // Prepare an authenticated admin session.
        $session = [
            'admin' => [
                'access' => ['admin/users'],
                'modules' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
            ]
        ];

        $csrfToken = csrf_token();
        $csrfHash  = csrf_hash();

        // Act: Submit the update request.
        $result = $this->withSession($session)->post(
            '/admin/users/9001',
            [
                '_method'    => 'PUT',
                $csrfToken   => $csrfHash,
                'first_name' => 'Jonathan',
                'last_name'  => 'Smith',
                'middle_name' => 'Michael',
                'username'   => 'jonathan_smith_test',
                'inactive'   => '0',
            ]
        );

        // Assert: Verify the HTTP response.
        $result->assertOK();

        // Assert: Verify the JSON response.
        $result->assertJSONFragment([
            'message' => 'success',
            'data' => null,
            'error' => null,
        ]);

        // Assert: Verify the database was updated.
        $this->seeInDatabase('users', [
            'user_no'    => 9001,
            'user_fname' => 'Jonathan',
            'user_lname' => 'Smith',
            'user_uname' => 'jonathan_smith_test'
        ]);
    }

    public function testAdminCannotUpdateUserWithoutFirstName(): void
    {
        // Arrange: Create a test user.
        $this->hasInDatabase('users', [
            'user_no'          => 9002,
            'user_lname'       => 'Doe',
            'user_fname'       => 'John',
            'user_mname'       => 'Michael',
            'user_uname'       => 'johndoe_test',
            'user_pword'       => 'test-password',
            'user_encode'      => 1,
            'user_encode_date' => '2026-12-04 09:00:00',
            'user_inactive'    => 0,
            'user_delete'      => 0,
        ]);

        // Prepare an authenticated admin session.
        $session = [
            'admin' => [
                'access' => ['admin/users'],
                'modules' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
            ]
        ];

        $csrfToken = csrf_token();
        $csrfHash  = csrf_hash();

        // Act: Submit an update without a first name.
        $result = $this->withSession($session)->post(
            '/admin/users/9002',
            [
                '_method'     => 'PUT',
                $csrfToken   => $csrfHash,
                'last_name'   => 'Smith',
                'middle_name' => 'Michael',
                'username'    => 'john_smith_test',
                'inactive'    => '0',
            ]
        );

        // Assert: Verify the request was rejected.
        $result->assertStatus(422);

        // Assert: Verify the original database values remain unchanged.
        $this->seeInDatabase('users', [
            'user_no'    => 9002,
            'user_fname' => 'John',
            'user_lname' => 'Doe',
            'user_uname' => 'johndoe_test',
        ]);
    }
}
