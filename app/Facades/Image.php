<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use Intervention\Image\ImageManagerStatic as ImageManager;

class Image extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ImageManager::class;
    }
}
