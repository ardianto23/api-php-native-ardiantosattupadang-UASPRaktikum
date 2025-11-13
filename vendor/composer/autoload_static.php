<?php

namespace Composer\Autoload;

class ComposerStaticInitc7d6539cbe0ee7e0b9436686d032b147
{
    public static $prefixLengthsPsr4 = [
        'S' => [
            'Src\\' => 4,
        ],
    ];

    public static $prefixDirsPsr4 = [
        'Src\\' => [
            0 => __DIR__ . '/../..' . '/src',
        ],
    ];

    public static $classMap = [
        'Composer\\InstalledVersions' => __DIR__ . '/..' . '/composer/InstalledVersions.php',
    ];

    public static function getInitializer(ClassLoader $loader)
    {
        return \Closure::bind(function () use ($loader) {
            $loader->prefixLengthsPsr4 = ComposerStaticInitc7d6539cbe0ee7e0b9436686d032b147::$prefixLengthsPsr4;
            $loader->prefixDirsPsr4 = ComposerStaticInitc7d6539cbe0ee7e0b9436686d032b147::$prefixDirsPsr4;
            $loader->classMap = ComposerStaticInitc7d6539cbe0ee7e0b9436686d032b147::$classMap;
        }, null, ClassLoader::class);
    }
}
