<?php

namespace App\Enums;

enum JavaRuntimeOS: string
{
    case LINUX = 'linux';
    case LINUX_ARM = 'linux_arm';
    case LINUX_ARM64 = 'linux_arm64';
    case LINUX_I386 = 'linux_i386';
    case MAC_OS = 'mac_os';
    case MAC_OS_ARM = 'mac_os_arm64';
    case WINDOWS_ARM64 = 'windows_arm64';
    case WINDOWS_X64 = 'windows_x64';
    case WINDOWS_X86 = 'windows_x86';

    case DEFAULT_INVALID_LINUX = 'default_invalid_linux';
}
