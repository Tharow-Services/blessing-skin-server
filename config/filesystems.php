<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Default Cloud Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Many applications store files both locally and in the cloud. For this
    | reason, you may specify a default "cloud" driver here. This driver
    | will be bound as the Cloud disk implementation in the container.
    |
    */

    'cloud' => env('FILESYSTEM_CLOUD', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Default Texture Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Using for Texture Storage, this value to select which storage driver you wish to use.
    |
    |
    |
    */

    'texture' => env('FILESYSTEM_TEXTURE', 'textures'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'r2' => [
            'driver' => 's3',
            'key' => env('R2_ACCESS_KEY_ID'),
            'secret' => env('R2_SECRET_ACCESS_KEY'),
            'region' => env('R2_DEFAULT_REGION', 'auto'),
            'bucket' => env('R2_BUCKET'),
            'url' => env('R2_URL'),
            'endpoint' => env('R2_ENDPOINT', str("https://")->append(env('CLOUDFLARE_ACCOUNT_ID'))->append(".r2.cloudflarestorage.com")),
            'use_path_style_endpoint' => env('R2_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => env('R2_THROW', true),

            // R2 Compatibility & Performance Tuning
            'retain_visibility' => false,
            'visibility' => 'private',
            'root' => env('R2_ROOT', ''),
            'options' => [
                'CacheControl' => 'public, max-age=31536000, immutable',
            ],
            'http' => [
                'connect_timeout' => 5,
                'timeout' => 30,
            ],
        ],

        'textures' => [
            'driver' => 'local',
            'root' => env('TEXTURES_DIR', storage_path('textures')),
        ],

        'root' => [
            'driver' => 'local',
            'root' => base_path(),
        ],

        'testing' => [
            'driver' => 'memory',
        ],
    ],
];
