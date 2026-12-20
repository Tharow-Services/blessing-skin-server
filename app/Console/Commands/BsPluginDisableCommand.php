<?php

namespace App\Console\Commands;

use App\Services\PluginManager;
use Illuminate\Console\Command;

class BsPluginDisableCommand extends Command
{
    protected $signature = 'bs:plugin:disable {name}';

    protected $description = 'Disable a plugin';

    public function handle(PluginManager $plugins): void
    {
        $plugin = $plugins->get($this->argument('name'));
        if ($plugin) {
            $plugins->disable($this->argument('name'));
            $title = trans($plugin->title, null, 'en');
            $this->info(trans('admin.plugins.operations.disabled', ['plugin' => $title], 'en'));
        } else {
            $this->warn(trans('admin.plugins.operations.not-found', 'en'));
        }
    }
}
