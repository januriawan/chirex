<?php

namespace App;

class LegacyContent
{
    public static function withLocalImages(string $html): string
    {
        return preg_replace_callback(
            '~(<img\b[^>]*?\bsrc\s*=\s*)(["\'])https?://localhost(?::[0-9]+)?/(?:(?:spkayam|chirex)/)?gambar/(posting|penyakit)/([^"\'<>]+)\2~i',
            static function (array $match): string {
                static $fileNames = [];

                $directory = strtolower($match[3]);
                if (!isset($fileNames[$directory])) {
                    $paths = glob(public_path('gambar/'.$directory.'/*'), GLOB_NOSORT) ?: [];
                    foreach ($paths as $path) {
                        if (is_file($path)) {
                            $name = basename($path);
                            $fileNames[$directory][strtolower($name)] = $name;
                        }
                    }
                }
                $original = rawurldecode(html_entity_decode($match[4], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $local = $fileNames[$directory][strtolower($original)] ?? null;
                $url = $local ? asset('gambar/'.$directory.'/'.rawurlencode($local)) : asset('gambar/noimage.png');

                return $match[1].$match[2].e($url).$match[2];
            },
            $html
        ) ?? $html;
    }
}
