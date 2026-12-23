<?php

namespace App\Enums;

enum MinecraftVersionType: string
{
    case EXPERIMENT = 'experiment';
    case OLD_ALPHA = 'old_alpha';
    case OLD_BETA = 'old_beta';
    case RELEASE = 'release';
    case SNAPSHOT = 'snapshot';
    case DEFAULT_INVALID = 'default_invalid';
}
