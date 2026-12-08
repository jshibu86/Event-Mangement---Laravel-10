<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Images uploaded for the public website. A stored value is either a path on the
 * website disk (uploads) or a full http(s) address (if you paste one in by hand).
 */
class SiteMedia
{
    public static function disk(): Filesystem
    {
        return Storage::disk(static::diskName());
    }

    /** Same rule as HandlesFileUploads::mediaDisk(public: true). */
    public static function diskName(): string
    {
        if ($override = config('site.disk')) {
            return $override;
        }

        $disk = config('filesystems.media_disk', 'public');

        return $disk === 's3' ? 's3_public' : $disk;
    }

    /** Save an uploaded image under a random name and return its path. */
    public static function store(UploadedFile $file, string $folder): string
    {
        return (string) self::disk()->putFile('site/'.$folder, $file);
    }

    /** Public address of a stored image, or null. */
    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return self::disk()->url($path);
    }

    /** Delete an uploaded file (never touches pasted web addresses). */
    public static function delete(?string $path): void
    {
        if ($path && ! preg_match('#^https?://#i', $path) && self::disk()->exists($path)) {
            self::disk()->delete($path);
        }
    }

    /** Used by the seeder: copy a bundled demo image onto the website disk. */
    public static function copyDemo(string $file, string $folder = 'demo'): ?string
    {
        $source = database_path('seeders/site-demo/'.$file);

        if (! is_file($source)) {
            return null;
        }

        $path = 'site/'.$folder.'/'.$file;
        self::disk()->put($path, file_get_contents($source));

        return $path;
    }
}
