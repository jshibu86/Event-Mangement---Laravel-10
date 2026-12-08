<?php

namespace App\Models;

use App\Models\Concerns\TouchesSite;
use App\Support\SiteMedia;
use Illuminate\Database\Eloquent\Model;

/**
 * One editable text or image of the website, grouped (hero, about, contact...).
 * What exists and its default are defined in config/site_content.php.
 */
class SiteSetting extends Model
{
    use TouchesSite;

    protected $fillable = ['group', 'key', 'value'];

    public static function siteTags(): array
    {
        return ['settings'];
    }

    /** @return array<string, array<string, mixed>> */
    public static function definitions(): array
    {
        return config('site_content', []);
    }

    /**
     * Raw values for every field: what the admin saved, or the default.
     *
     * @return array<string, array<string, string|null>>
     */
    public static function values(): array
    {
        $stored = static::query()->get()->groupBy('group');
        $out = [];

        foreach (static::definitions() as $group => $definition) {
            $rows = ($stored[$group] ?? collect())->keyBy('key');

            foreach ($definition['fields'] as $key => $field) {
                $out[$group][$key] = $rows->has($key) ? $rows[$key]->value : ($field['default'] ?? null);
            }
        }

        return $out;
    }

    public static function get(string $group, string $key): ?string
    {
        $value = static::values()[$group][$key] ?? null;

        return $value === null ? null : (string) $value;
    }

    public static function put(string $group, string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['group' => $group, 'key' => $key], ['value' => $value]);
    }

    /** Create the missing rows with their defaults. Never overwrites what was edited. */
    public static function seedDefaults(): void
    {
        foreach (static::definitions() as $group => $definition) {
            foreach ($definition['fields'] as $key => $field) {
                static::query()->firstOrCreate(
                    ['group' => $group, 'key' => $key],
                    ['value' => $field['default'] ?? null],
                );
            }
        }
    }

    /**
     * What the public API returns: images as full addresses, "lines" as lists,
     * and private fields left out.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function publicPayload(): array
    {
        $values = static::values();
        $out = [];

        foreach (static::definitions() as $group => $definition) {
            foreach ($definition['fields'] as $key => $field) {
                if (($field['public'] ?? true) === false) {
                    continue;
                }

                $value = $values[$group][$key] ?? null;

                $out[$group][$key] = match ($field['type']) {
                    'image' => SiteMedia::url($value),
                    'lines' => static::lines($value),
                    default => $value === null ? '' : (string) $value,
                };
            }
        }

        return $out;
    }

    /** @return array<int, string> */
    private static function lines(?string $value): array
    {
        $lines = preg_split('/\R/', (string) $value) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }
}
