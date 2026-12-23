<?php

namespace App\Console\Commands;

use App\Services\Option;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;

class BsOptionsCacheCommand extends Command
{
    protected $signature = 'bs:options-cache';

    protected $description = 'Cache Blessing Skin options';

    public function handle(Filesystem $filesystem, Application $app): void
    {
        $path = storage_path('options.php');
        $filesystem->delete($path);
        $app->forgetInstance(Option::class);

        $content = var_export(resolve(Option::class)->all(), true);
        $notice = '// This is auto-generated. DO NOT edit manually.'.PHP_EOL;
        $content = '<?php'.PHP_EOL.$notice.'return '.$content.';';
        $filesystem->put($path, $content);
        $this->info('Options cached successfully.');
    }
}
