<?php

namespace Tests\Support;


class TestData
{
    public static function adminSession(array $access = []): array
    {
        return [
            'user_no' => 1,
            'name'    => 'Toyota Admin',
            'modules' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
            'access'  => $access,
        ];
    }

    public static function user(int $id): array
    {
        return [
            'user_no'     => $id,
            'user_lname'  => 'Doe',
            'user_fname'  => 'John',
            'user_mname'  => '',
            'user_uname'  => "johndoe_{$id}",
            'user_pword'  => password_hash('password123', PASSWORD_DEFAULT),
            'user_inactive' => 0,
            'user_delete' => 0,
        ];
    }
}
