<?php

namespace App\Console\Commands;

use App\Models\Texture;
use Blessing\Renderer\TextureUtil;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Exceptions\InvalidArgumentException;
use Intervention\Image\ImageManager;
use Symfony\Component\Finder\SplFileInfo;

class TextureImportCommand extends Command
{
    protected $signature = 'bs:import-texture
        {uploader : Specify texture uploader.}
        {dir : The directory which contains textures files.}
        {--cape : Treat all textures as capes.}
        {--gbk : Perform file name encoding conversion.}
    ';

    protected $description = 'Import textures from external directory.';

    /**
     * @throws InvalidArgumentException
     */
    public function handle(Filesystem $fs): void
    {
        $imgMgr = ImageManager::usingDriver(GdDriver::class );
        $files = collect($fs->files($this->argument('dir')));
        $disk = Storage::disk('textures');
        $invalid = [];

        $files = $files->filter(function (SplFileInfo $file) {
            return Str::endsWith($file->getExtension(), 'png');
        });

        $bar = $this->output->createProgressBar($files->count());
        $bar->start();

        $files->each(function (SplFileInfo $file) use ($imgMgr, $bar, $disk, &$invalid) {
            try {
                $image = $imgMgr->decode($file->getPathname());
                $width = $image->width();
                $height = $image->height();
                $ratio = $width / $height;
                if (($ratio !== 2 && $ratio !== 1) || $width % 64 != 0) {
                    $invalid[] = $file;
                    $bar->advance();

                    return;
                }

                $hash = hash_file('sha256', $file->getPathname());
                if (Texture::where('hash', $hash)->count() > 0) {
                    $bar->advance();

                    return;
                }

                $name = $this->option('gbk')
                    ? iconv('GBK', 'UTF-8//IGNORE', $file->getFilenameWithoutExtension())
                    : $file->getFilenameWithoutExtension();
                $type = $this->option('cape')
                    ? 'cape'
                    : (TextureUtil::isAlex($image) ? 'alex' : 'steve');

                $disk->put($hash, $file->getContents());
                $texture = new Texture();
                $texture->name = $name;
                $texture->type = $type;
                $texture->size = ceil($file->getSize() / 1024);
                $texture->hash = $hash;
                $texture->uploader = $this->argument('uploader');
                $texture->public = true;
                $texture->save();
            } catch (\Exception $e) {
                $invalid[] = ['file' => $file, 'message' => $e->getMessage()];

                report($e);
            }

            $bar->advance();
        });

        $bar->finish();
        $this->info("\nCompleted.");

        if (count($invalid) > 0) {
            $this->error('Invalid textures:');
            array_walk($invalid, function ($item) {
                $this->error($item['file']->getFilename().': '.$item['message']);
            });
        }
    }
}
