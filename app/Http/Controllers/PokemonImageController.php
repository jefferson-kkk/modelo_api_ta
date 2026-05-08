<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PokemonImageController extends Controller
{
    public function show(string $filename): BinaryFileResponse
    {
        abort_if(str_contains($filename, '..') || str_contains($filename, '/') || str_contains($filename, '\\'), 404);

        $path = rtrim(config('filesystems.disks.pokemon_images.root'), '\\/') . DIRECTORY_SEPARATOR . $filename;

        abort_unless(File::exists($path), 404);

        return response()->file($path, [
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
