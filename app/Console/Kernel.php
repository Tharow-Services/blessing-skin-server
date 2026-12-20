<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Laravel\Passport\Console\KeysCommand;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        KeysCommand::class,
        Commands\BsInstallCommand::class,
        Commands\BsCreateUserCommand::class,
        Commands\OptionsCacheCommand::class,
        Commands\PluginDisableCommand::class,
        Commands\PluginEnableCommand::class,
        Commands\SaltRandomCommand::class,
        Commands\UpdateCommand::class,
        Commands\TextureImportCommand::class,
    ];
}
