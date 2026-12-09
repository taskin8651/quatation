<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $this->moveUploads('public', 'local');
    }

    public function down(): void
    {
        $this->moveUploads('local', 'public');
    }

    private function moveUploads(string $fromDisk, string $toDisk): void
    {
        $source = Storage::disk($fromDisk);
        $target = Storage::disk($toDisk);

        foreach (['companies/logos', 'companies/signatures', 'products/images', 'users/avatars'] as $directory) {
            foreach ($source->allFiles($directory) as $path) {
                $checksum = $source->checksum($path, ['checksum_algo' => 'sha256']);

                if ($target->exists($path)) {
                    if ($target->checksum($path, ['checksum_algo' => 'sha256']) !== $checksum) {
                        throw new RuntimeException("An upload with a different checksum already exists: {$path}");
                    }
                } else {
                    $stream = $source->readStream($path);
                    try {
                        if (! is_resource($stream) || ! $target->put($path, $stream)) {
                            throw new RuntimeException("Unable to copy upload: {$path}");
                        }
                    } finally {
                        if (is_resource($stream)) {
                            fclose($stream);
                        }
                    }

                    if ($target->checksum($path, ['checksum_algo' => 'sha256']) !== $checksum) {
                        throw new RuntimeException("Unable to verify copied upload: {$path}");
                    }
                }

                if (! $source->delete($path)) {
                    throw new RuntimeException("Unable to remove the old upload: {$path}");
                }
            }
        }
    }
};
