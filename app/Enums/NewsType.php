<?php

namespace App\Enums;

enum NewsType: string
{
    case Admin = 'admin';
    case General = "general";
    case Minecraft = "minecraft";
    case Servers = 'servers';

    public function label(): string
    {
        return match($this) {
            self::Admin => 'Admin',
            self::General => 'General',
            self::Minecraft => 'Minecraft',
            self::Servers => 'Servers',
        };
    }
}
