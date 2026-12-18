<?php

namespace App\Models\Ejournal\Concerns;

use Illuminate\Support\Str;

trait HasIndexingLinks
{
    public static function defaultIndexingOptions(): array
    {
        return [
            'garuda' => 'Garuda',
            'sinta' => 'SINTA',
            'scopus' => 'Scopus',
            'wos' => 'Web of Science',
            'copernicus' => 'Copernicus',
            'others' => 'Others',
        ];
    }

    public static function normalizeIndexingKey(string $label): string
    {
        $trimmed = trim($label);
        $needle = mb_strtolower($trimmed);

        foreach (self::defaultIndexingOptions() as $key => $optionLabel) {
            if ($needle === $key || $needle === mb_strtolower($optionLabel)) {
                return $key;
            }
        }

        return $trimmed;
    }

    public static function indexingFilterKey(string $storageKey): string
    {
        if (array_key_exists($storageKey, self::defaultIndexingOptions())) {
            return $storageKey;
        }

        $slug = Str::slug($storageKey);

        return $slug !== '' ? $slug : 'idx-' . substr(md5(mb_strtolower($storageKey)), 0, 8);
    }

    public function indexingEntries(): array
    {
        return self::entriesFromIndexingLinks($this->indexing_links);
    }

    public static function entriesFromIndexingLinks(?array $indexingLinks): array
    {
        $links = $indexingLinks ?? [];
        $entries = [];
        $defaults = self::defaultIndexingOptions();

        foreach ($defaults as $key => $label) {
            $url = $links[$key] ?? null;

            if (filled($url)) {
                $entries[] = [
                    'storage_key' => $key,
                    'key' => $key,
                    'label' => $label,
                    'url' => (string) $url,
                ];
            }
        }

        foreach ($links as $storageKey => $url) {
            if (! is_string($storageKey) || array_key_exists($storageKey, $defaults) || blank($url)) {
                continue;
            }

            $entries[] = [
                'storage_key' => $storageKey,
                'key' => self::indexingFilterKey($storageKey),
                'label' => $storageKey,
                'url' => (string) $url,
            ];
        }

        return $entries;
    }

    public static function indexingFilterOptions(iterable $records): array
    {
        $options = self::defaultIndexingOptions();

        foreach ($records as $record) {
            foreach ($record->indexingEntries() as $entry) {
                if (! array_key_exists($entry['key'], $options)) {
                    $options[$entry['key']] = $entry['label'];
                }
            }
        }

        return $options;
    }
}
