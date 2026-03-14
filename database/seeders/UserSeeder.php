<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'username' => 'John Doe',
                'userEmail' => 'john@example.com',
                'userPhoneNumber' => '0123456789',
                'userGender' => 'Male',
                'userDateOfBirth' => '2000-01-15',
                'userPassword' => Hash::make('password123'),
                'role' => 'user',
                'userStatus' => 'Active',
                'securityQuestion1' => 'What is your pet name?',
                'securityAnswer1' => Hash::make('buddy'),
                'securityQuestion2' => 'What is your favorite color?',
                'securityAnswer2' => Hash::make('blue'),
                'points' => 150,
                'email_verified_at' => now(),
            ],
            [
                'username' => 'Jane Smith',
                'userEmail' => 'jane@example.com',
                'userPhoneNumber' => '0198765432',
                'userGender' => 'Female',
                'userDateOfBirth' => '2001-05-20',
                'userPassword' => Hash::make('password123'),
                'role' => 'user',
                'userStatus' => 'Active',
                'securityQuestion1' => 'What is your pet name?',
                'securityAnswer1' => Hash::make('kitty'),
                'securityQuestion2' => 'What is your favorite color?',
                'securityAnswer2' => Hash::make('pink'),
                'points' => 80,
                'email_verified_at' => now(),
            ],
            [
                'username' => 'Ahmad Razak',
                'userEmail' => 'ahmad@example.com',
                'userPhoneNumber' => '0171234567',
                'userGender' => 'Male',
                'userDateOfBirth' => '1999-08-10',
                'userPassword' => Hash::make('password123'),
                'role' => 'user',
                'userStatus' => 'Active',
                'securityQuestion1' => 'What is your pet name?',
                'securityAnswer1' => Hash::make('rocky'),
                'securityQuestion2' => 'What is your favorite color?',
                'securityAnswer2' => Hash::make('green'),
                'points' => 200,
                'email_verified_at' => now(),
            ],
            [
                'username' => 'Siti Aminah',
                'userEmail' => 'siti@example.com',
                'userPhoneNumber' => '0161122334',
                'userGender' => 'Female',
                'userDateOfBirth' => '2002-03-25',
                'userPassword' => Hash::make('password123'),
                'role' => 'user',
                'userStatus' => 'Active',
                'securityQuestion1' => 'What is your pet name?',
                'securityAnswer1' => Hash::make('mimi'),
                'securityQuestion2' => 'What is your favorite color?',
                'securityAnswer2' => Hash::make('purple'),
                'points' => 50,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['userEmail' => $userData['userEmail']],
                $userData
            );
        }
    }
}
