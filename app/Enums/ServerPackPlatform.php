<?php

namespace App\Enums;

enum ServerPackPlatform: string
{
    case ATLAUNCHER = 'ATLAUNCHER';
    case CURSEFORGE = 'CURSEFORGE';
    case MODRINTH = 'MODRINTH';
    case VANILLA = 'VANILLA';
}
