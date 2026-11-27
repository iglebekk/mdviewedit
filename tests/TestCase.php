<?php

namespace Iglebekk\Mdviewedit\Tests;

use Iglebekk\Mdviewedit\MdvieweditServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            MdvieweditServiceProvider::class,
        ];
    }
}
