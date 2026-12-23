<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Laravel\Passport\Console\KeysCommand;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        KeysCommand::class,
        Commands\BsCreatePlayerCommand::class,
        Commands\BsInstallCommand::class,
        Commands\BsCreateUserCommand::class,
        Commands\BsOptionsCacheCommand::class,
        Commands\BsPluginDisableCommand::class,
        Commands\BsPluginEnableCommand::class,
        Commands\SaltRandomCommand::class,
        Commands\BsUpdateCommand::class,
        Commands\TextureImportCommand::class,
        Commands\TantalumCreateNewsCommand::class,
        Commands\TantalumUpdateContributorsCommand::class,
    ];
}
