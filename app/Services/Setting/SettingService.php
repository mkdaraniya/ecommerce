<?php

namespace App\Services\Setting;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    protected string $cacheKey = 'app_settings';

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->getAllCached();

        $setting = $settings->firstWhere('key', $key);

        if (!$setting) {
            return $default;
        }

        return $this->castValue($setting->value, $setting->type ?? 'string');
    }

    public function set(string $key, mixed $value, ?string $group = null, ?string $type = null): Setting
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : $value,
                'group' => $group ?? 'general',
                'type' => $type ?? $this->inferType($value),
            ]
        );

        $this->clearCache();

        return $setting;
    }

    public function getAll(?string $group = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = Setting::query();

        if ($group) {
            $query->where('group', $group);
        }

        return $query->orderBy('group')->orderBy('key')->get();
    }

    public function getPublicSettings(): array
    {
        $settings = $this->getAllCached();

        return $settings->where('is_public', true)
            ->mapWithKeys(function ($setting) {
                return [$setting->key => $this->castValue($setting->value, $setting->type ?? 'string')];
            })
            ->toArray();
    }

    public function getGrouped(): array
    {
        $settings = $this->getAllCached();

        return $settings->groupBy('group')
            ->map(function ($groupSettings) {
                return $groupSettings->mapWithKeys(function ($setting) {
                    return [
                        $setting->key => [
                            'value' => $this->castValue($setting->value, $setting->type ?? 'string'),
                            'type' => $setting->type ?? 'string',
                            'is_public' => $setting->is_public,
                        ],
                    ];
                });
            })
            ->toArray();
    }

    public function setMultiple(array $settings): void
    {
        foreach ($settings as $key => $value) {
            if (is_array($value)) {
                $this->set($value['key'] ?? $key, $value['value'], $value['group'] ?? null);
            } else {
                $this->set($key, $value);
            }
        }

        $this->clearCache();
    }

    public function has(string $key): bool
    {
        return $this->getAllCached()->contains('key', $key);
    }

    public function remove(string $key): void
    {
        Setting::where('key', $key)->delete();
        $this->clearCache();
    }

    public function getGroup(string $group): array
    {
        return $this->getAllCached()
            ->where('group', $group)
            ->mapWithKeys(function ($setting) {
                return [$setting->key => $this->castValue($setting->value, $setting->type ?? 'string')];
            })
            ->toArray();
    }

    public function clearCache(): void
    {
        Cache::forget($this->cacheKey);
    }

    protected function getAllCached(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::rememberForever($this->cacheKey, function () {
            return Setting::all();
        });
    }

    protected function castValue(mixed $value, string $type): mixed
    {
        return match ($type) {
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer', 'int' => (int) $value,
            'float', 'double' => (float) $value,
            'json', 'array' => is_string($value) ? json_decode($value, true) : (array) $value,
            default => (string) $value,
        };
    }

    protected function inferType(mixed $value): string
    {
        if (is_bool($value)) return 'boolean';
        if (is_int($value)) return 'integer';
        if (is_float($value)) return 'float';
        if (is_array($value) || is_object($value)) return 'json';
        return 'string';
    }
}
