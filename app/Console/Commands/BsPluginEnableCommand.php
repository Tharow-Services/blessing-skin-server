<?php

namespace App\Console\Commands;

use App\Services\PluginManager;
use Illuminate\Console\Command;

class BsPluginEnableCommand extends Command
{
    protected $signature = 'bs:plugin:enable {name}';

    protected $description = 'Enable a plugin';

    public function handle(PluginManager $plugins): void
    {
        $name = $this->argument('name');
        $result = $plugins->enable($name);
        if ($result === true) {
            $plugin = $plugins->get($name);
            $title = trans($plugin->title);
            $this->info(trans('admin.plugins.operations.enabled', ['plugin' => $title], 'en'));
        } elseif ($result === false) {
            $this->warn(trans('admin.plugins.operations.not-found', [], 'en'));
        }
    }
}
