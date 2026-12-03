<?php

namespace Tests\App\Models;

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

class UserModelTest extends CIUnitTestCase
{
    protected $db;

    protected function setUp(): void
    {
        parent::setUp();

        // Connect to the testing database
        $this->db = Database::connect('tests');

        // Start a transaction so test data can be rolled back.
        $this->db->transBegin();
    }

    protected function tearDown(): void
    {
        // Undo database changes 
        $this->db->transRollback();

        parent::tearDown();
    }

    public function testFindUserReturnsCorrectUser()
    {
        // Arrange: Insert a test user into the database
        $this->db->table('users')->insert([
            'user_lname' => 'Doe',
            'user_fname' => 'John',
            'user_mname' => 'Michael',
            'user_uname' => 'johndoe',
            'user_pword' => 'test-password',
            'user_encode' => 1,
            'user_encode_date' => '2026-12-03 10:00:00',
            'user_inactive' => 0,
            'user_delete' => 0,
        ]);

        $userId = $this->db->insertID();

        // Act: Retrieve the user.
        $model = new UserModel($this->db);
        $user = $model->findUser($userId);

        // Assert: Verify the result.
        $this->assertIsObject($user);
        $this->assertSame($userId, (int) $user->id);
        $this->assertSame('John', $user->first_name);
        $this->assertSame('Doe', $user->last_name);
        $this->assertSame('johndoe', $user->username);
    }
}
