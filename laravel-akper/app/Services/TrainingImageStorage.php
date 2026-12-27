<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrainingImageStorage
{
    public static function config(): array
    {
        return [
            'url' => rtrim((string) (config('services.supabase.url') ?: env('SUPABASE_URL', '')), '/'),
            'key' => (string) (config('services.supabase.key') ?: env('SUPABASE_SERVICE_ROLE_KEY', env('SUPABASE_KEY', ''))),
            'bucket' => (string) (config('services.supabase.bucket') ?: env('SUPABASE_STORAGE_BUCKET', 'training-images')),
        ];
    }

    public static function usesSupabase(): bool
    {
        $cfg = self::config();

        return $cfg['url'] !== '' && $cfg['key'] !== '';
    }

    private static function authHeaders(string $key): array
    {
        $headers = [
            'apikey' => $key,
        ];

        // Legacy Supabase service_role key berbentuk JWT (diawali eyJ) membutuhkan Authorization Bearer.
        // Secret key baru (diawali sb_secret_) BUKAN JWT dan cukup menggunakan header apikey.
        if (str_starts_with($key, 'eyJ')) {
            $headers['Authorization'] = 'Bearer ' . $key;
        }

        return $headers;
    }

    public static function upload(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'trainings/' . Str::uuid()->toString() . '.' . $ext;
        $mime = $file->getMimeType() ?: 'image/jpeg';

        if (self::usesSupabase()) {
            $cfg = self::config();
            $headers = array_merge(self::authHeaders($cfg['key']), [
                'Content-Type' => $mime,
                'x-upsert' => 'true',
            ]);

            $response = Http::withHeaders($headers)
                ->withBody(file_get_contents($file->getRealPath()), $mime)
                ->post("{$cfg['url']}/storage/v1/object/{$cfg['bucket']}/{$filename}");

            if ($response->successful()) {
                return "{$cfg['url']}/storage/v1/object/public/{$cfg['bucket']}/{$filename}";
            }

            throw new \RuntimeException('Gagal upload ke Supabase Storage (HTTP ' . $response->status() . '): ' . $response->body());
        }

        if (env('VERCEL') || env('APP_ENV') === 'production') {
            throw new \RuntimeException('SUPABASE_URL dan SUPABASE_SERVICE_ROLE_KEY belum diatur di Environment Variables Vercel.');
        }

        $path = $file->store('trainings', 'public');

        return 'storage/' . $path;
    }

    public static function delete(?string $imagePath): void
    {
        if (! $imagePath) {
            return;
        }

        if (str_starts_with($imagePath, 'storage/')) {
            Storage::disk('public')->delete(Str::after($imagePath, 'storage/'));
            return;
        }

        if (self::usesSupabase() && str_starts_with($imagePath, 'http')) {
            $cfg = self::config();
            $prefix = "{$cfg['url']}/storage/v1/object/public/{$cfg['bucket']}/";

            if (str_starts_with($imagePath, $prefix)) {
                $objectPath = Str::after($imagePath, $prefix);

                Http::withHeaders(self::authHeaders($cfg['key']))
                    ->delete("{$cfg['url']}/storage/v1/object/{$cfg['bucket']}/{$objectPath}");
            }
        }
    }
}
