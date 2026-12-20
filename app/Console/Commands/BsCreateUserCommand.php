<?php

namespace App\Console\Commands;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class BsCreateUserCommand extends Command
{
    protected $signature = 'bs:create-user {nickname?} {email?} {password?} {permission=0} {score=1000} {ip=127.0.0.1} {avatar=0}';

    protected $description = 'Create a user';

    public function handle(): void
    {
        $admin = new User();
        if ($this->argument('nickname')!==null) {
            $admin->nickname = $this->argument('nickname');
        } else {
            $admin->nickname = $this->ask('Nickname');
        }


        if ($this->argument('email')!==null) {
            $admin->email = $this->argument('email');
        } else {
            $admin->email = str($admin->nickname)->append("@")->append(parse_url(config('app.url'), PHP_URL_HOST))->toString();
        }
        if ($this->argument('password')!==null) {
            $admin->password = app('cipher')->hash($this->argument('password'), config('secure.salt'));
        } else {
            $admin->password = app('cipher')->hash($this->secret("Password for new user"), config('secure.salt'));
        }

        $admin->score = $this->argument('score');
        $admin->avatar = $this->argument('avatar');
        $admin->ip = $this->argument('ip');
        $admin->permission = $this->argument('permission');
        $admin->register_at = Carbon::now();
        $admin->last_sign_at = Carbon::now()->subDay();
        $admin->verified = true;
        $admin->save();
        echo "Created user {$admin->nickname} With: \n";
        echo "  Email: {$admin->email}\n";
        echo "  Score: {$admin->score}\n";
        echo "  Avatar: {$admin->avatar}\n";
        echo "  IP: {$admin->ip}\n";
        echo "  Permission: {$admin->getUserType()}\n";
    }
}
