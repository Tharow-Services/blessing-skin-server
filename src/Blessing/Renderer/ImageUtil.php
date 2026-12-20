<?php

namespace Blessing\Renderer;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Exceptions\InvalidArgumentException;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\CoreInterface;

class ImageUtil
{
    /**
     * @param $source
     * @return \GdImage
     * @throws InvalidArgumentException
     */
    public static function initGdResource($source): \GdImage
    {
        $manager = ImageManager::usingDriver(Driver::class);

        return $manager->decode($source)->core()->native();
    }

    public static function createEmptyCanvas($width, $height)
    {
        $dst = imagecreatetruecolor($width, $height);
        imagesavealpha($dst, true);
        $trans_color = imagecolorallocatealpha($dst, 255, 255, 255, 127);
        imagefill($dst, 0, 0, $trans_color);

        return $dst;
    }

    public static function convertToTrueColor($img)
    {
        if (imageistruecolor($img)) {
            return $img;
        }

        $dst = ImageUtil::createEmptyCanvas(imagesx($img), imagesy($img));

        imagecopy($dst, $img, 0, 0, 0, 0, imagesx($img), imagesy($img));
        imagedestroy($img);

        return $dst;
    }
}
