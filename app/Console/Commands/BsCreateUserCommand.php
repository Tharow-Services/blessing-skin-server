<?php

namespace App\Console\Commands;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class BsCreateUserCommand extends Command
{
    protected $signature = 'bs:create-user {email} {password} {nickname} {permission} {score}';

    protected $description = 'Create a user';

    public function handle(): void
    {
        $admin = new User();
        $admin->email = $this->argument('email');
        $admin->nickname = $this->argument('nickname');
        $admin->score = $this->argument('score');
        $admin->avatar = 0;
        $admin->password = app('cipher')->hash($this->argument('password'), config('secure.salt'));
        $admin->ip = '127.0.0.1';
        $admin->permission = $this->argument('permission');
        $admin->register_at = Carbon::now();
        $admin->last_sign_at = Carbon::now()->subDay();
        $admin->verified = true;
        $admin->save();
    }
}
