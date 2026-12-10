<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class InitializeLeaveFlow extends Command
{
    protected $signature = 'leaveflow:setup';
    protected $description = 'Create the initial BFP/Barangay sender account';

    public function handle(): int
    {
        $name = $this->ask('BFP / Barangay Officer Name', 'BFP / Barangay Command');
        $email = $this->ask('Email address', 'bfp.barangay@example.com');
        $password = $this->secret('Password');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'sender',
            ]
        );

        $this->info("BFP/Barangay sender account ready: {$email}");
        return self::SUCCESS;
    }
}