<?php

namespace Blessing\Renderer;

use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Exceptions\InvalidArgumentException;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ColorInterface;

class TextureUtil
{
    /**
     * @throws InvalidArgumentException
     */
    public static function isAlex($imageData): bool
    {
        $manager = ImageManager::usingDriver(GdDriver::class );
        $image = $manager->decode($imageData);
        $width = $image->width();

        if ($width === $image->height()) {
            $ratio = $width / 64;
            for ($x = 46 * $ratio; $x < 48 * $ratio; $x += 1) {
                for ($y = 52 * $ratio; $y < 64 * $ratio; $y += 1) {
                    if (!$image->colorAt($x, $y)->isClear()) {
                        return false;
                    }
                }
            }

            return true;
        } else {
            return false;
        }
    }
}
