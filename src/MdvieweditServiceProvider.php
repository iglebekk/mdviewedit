<?php

namespace Iglebekk\Mdviewedit;

use Illuminate\Support\Facades\Blade;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class MdvieweditServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('mdviewedit')
            ->hasViews()
            ->hasTranslations()
            ->hasAssets();
    }

    public function packageBooted(): void
    {
        Blade::componentNamespace('Iglebekk\\Mdviewedit\\View\\Components', 'mdviewedit');
    }
}
