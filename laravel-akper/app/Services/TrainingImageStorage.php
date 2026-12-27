<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrainingImageStorage
{
    public static function usesSupabase(): bool
    {
        return filled(env('SUPABASE_URL')) && filled(env('SUPABASE_SERVICE_ROLE_KEY', env('SUPABASE_KEY')));
    }

    public static function upload(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'trainings/' . Str::uuid()->toString() . '.' . $ext;

        if (self::usesSupabase()) {
            $baseUrl = rtrim((string) env('SUPABASE_URL'), '/');
            $key = (string) env('SUPABASE_SERVICE_ROLE_KEY', env('SUPABASE_KEY'));
            $bucket = (string) env('SUPABASE_STORAGE_BUCKET', 'training-images');

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $key,
                'apikey' => $key,
                'Content-Type' => $file->getMimeType() ?: 'image/jpeg',
                'x-upsert' => 'true',
            ])->withBody(file_get_contents($file->getRealPath()), $file->getMimeType() ?: 'image/jpeg')
              ->post("{$baseUrl}/storage/v1/object/{$bucket}/{$filename}");

            if ($response->successful()) {
                return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$filename}";
            }

            throw new \RuntimeException('Gagal mengunggah gambar ke Supabase Storage (HTTP ' . $response->status() . ').');
        }

        // Fallback lokal (XAMPP): simpan pada disk public (memerlukan php artisan storage:link)
        $path = $file->store('trainings', 'public');

        return 'storage/' . $path;
    }

    public static function delete(?string $imagePath): void
    {
        if (! $imagePath) {
            return;
        }

        // Hapus file lokal hanya jika berada di storage/
        if (str_starts_with($imagePath, 'storage/')) {
            Storage::disk('public')->delete(Str::after($imagePath, 'storage/'));
            return;
        }

        // Hapus objek Supabase jika URL berasal dari Supabase Storage yang dikonfigurasi
        if (self::usesSupabase() && str_starts_with($imagePath, 'http')) {
            $baseUrl = rtrim((string) env('SUPABASE_URL'), '/');
            $bucket = (string) env('SUPABASE_STORAGE_BUCKET', 'training-images');
            $prefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";

            if (str_starts_with($imagePath, $prefix)) {
                $objectPath = Str::after($imagePath, $prefix);
                $key = (string) env('SUPABASE_SERVICE_ROLE_KEY', env('SUPABASE_KEY'));

                Http::withHeaders([
                    'Authorization' => 'Bearer ' . $key,
                    'apikey' => $key,
                ])->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
            }
        }
    }
}
