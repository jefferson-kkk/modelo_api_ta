<?php

namespace App\Services;

use App\Models\Pokemon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PokemonImageService
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function store(UploadedFile $image, string $pokemonName): array
    {
        $extension = $this->safeExtension($image->getClientOriginalExtension() ?: $image->extension());
        $filename = $this->filename($pokemonName, $extension);
        $directory = $this->directory();

        File::ensureDirectoryExists($directory, 0755, true);

        $image->move($directory, $filename);

        return $this->payload($directory . DIRECTORY_SEPARATOR . $filename, $filename);
    }

    public function storeRemote(string $imageUrl, string $pokemonName): array
    {
        try {
            $response = Http::timeout(20)->retry(2, 250)->get($imageUrl);
        } catch (\Throwable) {
            return ['image_url' => $imageUrl];
        }

        if (! $response->successful() || $response->body() === '') {
            return ['image_url' => $imageUrl];
        }

        $extension = $this->extensionFromResponse($imageUrl, $response->header('Content-Type'));
        $filename = $this->filename($pokemonName, $extension);
        $directory = $this->directory();
        $path = $directory . DIRECTORY_SEPARATOR . $filename;

        File::ensureDirectoryExists($directory, 0755, true);
        File::put($path, $response->body());

        return $this->payload($path, $filename);
    }

    public function replace(Pokemon $pokemon, UploadedFile $image, ?string $pokemonName = null): array
    {
        $this->delete($pokemon);

        return $this->store($image, $pokemonName ?: $pokemon->nome);
    }

    public function delete(Pokemon $pokemon): void
    {
        if (! $pokemon->image_path) {
            return;
        }

        if ($this->isManagedPath($pokemon->image_path) && File::exists($pokemon->image_path)) {
            File::delete($pokemon->image_path);

            return;
        }

        if (Storage::disk('public')->exists($pokemon->image_path)) {
            Storage::disk('public')->delete($pokemon->image_path);
        }
    }

    public function directory(): string
    {
        return rtrim(config('filesystems.disks.pokemon_images.root'), '\\/');
    }

    private function payload(string $path, string $filename): array
    {
        return [
            'image_path' => $path,
            'image_filename' => $filename,
            'image_url' => route('pokemon.images.show', ['filename' => $filename], false),
        ];
    }

    private function filename(string $pokemonName, string $extension): string
    {
        $slug = Str::slug($pokemonName) ?: 'pokemon';

        return now()->format('YmdHisv') . '-' . $slug . '.' . $extension;
    }

    private function safeExtension(?string $extension): string
    {
        $extension = strtolower((string) $extension);

        return in_array($extension, self::ALLOWED_EXTENSIONS, true) ? $extension : 'png';
    }

    private function extensionFromResponse(string $imageUrl, ?string $contentType): string
    {
        $fromUrl = pathinfo(parse_url($imageUrl, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION);

        if (in_array(strtolower($fromUrl), self::ALLOWED_EXTENSIONS, true)) {
            return strtolower($fromUrl);
        }

        return match (strtolower((string) $contentType)) {
            'image/jpeg', 'image/jpg' => 'jpg',
            'image/webp' => 'webp',
            default => 'png',
        };
    }

    private function isManagedPath(string $path): bool
    {
        $normalizedPath = str_replace('\\', '/', $path);
        $normalizedRoot = str_replace('\\', '/', $this->directory());

        return str_starts_with(strtolower($normalizedPath), strtolower($normalizedRoot));
    }
}
