<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateOwner extends Command
{
    protected $signature = 'gilbey:create-owner {email} {--name=Owner}';

    protected $description = 'Create (or promote) the owner account for the admin panel. Prompts for a password.';

    public function handle(): int
    {
        $email = strtolower($this->argument('email'));
        $password = $this->secret('Password (min 12 characters)');

        $v = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'], 'password' => ['required', 'min:12'],
        ]);
        if ($v->fails()) {
            foreach ($v->errors()->all() as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $user->name ?: $this->option('name');
        $user->password = Hash::make($password);
        $user->role = User::ROLE_OWNER;
        $user->save();

        $this->info("Owner account ready for {$email}. Two-step sign-in setup is required at first login.");

        return self::SUCCESS;
    }
}
