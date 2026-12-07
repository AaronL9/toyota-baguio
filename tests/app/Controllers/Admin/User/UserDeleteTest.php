<?php

namespace Tests\App\Controllers\Admin\User;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\FilterTestTrait;
use Tests\Support\TestData;

class UserDeleteTest extends CIUnitTestCase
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

    public function testDeleteReturns404WhenUserDoesNotExist(): void
    {
        // Arrange:
        $admin = TestData::adminSession(['admin/users']);

        $userId = 999999; // ID that does not exist

        // Act:
        $result = $this
            ->withHeaders([
                csrf_header() => csrf_hash(),
            ])
            ->withSession(['admin' => $admin])
            ->delete("/admin/users/{$userId}");

        // Assert:
        $result->assertStatus(404);

        // $this->dontSeeInDatabase('users', [
        //     'user_no' => $userId,
        // ]);
    }

    public function testGuestCannotDeleteUser()
    {
        // Arrange
        $this->hasInDatabase('users', TestData::user(9004));

        $headers = [
            'X-CSRF-TOKEN' => csrf_hash()
        ];

        // Act
        $result = $this->withHeaders($headers)->delete('/admin/users/9004');

        // Assert
        $result->assertRedirectTo('/admin/login');

        $this->seeInDatabase('users', [
            'user_no' => 9004,
            'user_delete' => 0,
        ]);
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
            'access' => ['admin/users']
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
