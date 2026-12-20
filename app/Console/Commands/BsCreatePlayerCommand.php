<?php

namespace App\Console\Commands;

use App\Models\Player;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Throwable;

class BsCreatePlayerCommand extends Command
{
    protected $signature = 'bs:create-player {uid} {name} {skin=0} {cape=0}';

    protected $description = 'Create a player';

    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        $user = User::findOrFail($this->argument('uid'));
        $player = new Player();
        $player->uid = $user->uid;
        $player->tid_skin = $this->argument('skin');
        $player->tid_cape = $this->argument('cape');
        $player->name = $this->argument('name');
        $player->saveOrFail();
    }
}
