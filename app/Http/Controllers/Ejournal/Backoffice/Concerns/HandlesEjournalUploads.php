<?php

namespace App\Http\Controllers\Ejournal\Backoffice\Concerns;

use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalProceeding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

trait HandlesEjournalUploads
{
    /**
     * Parse dynamic repeater items (indexing_items) or legacy associative map (indexing_links).
     *
     * @param  class-string<EjournalJournal|EjournalProceeding>  $modelClass
     * @return array<string, string>|null
     *
     * @throws ValidationException
     */
    protected function parseIndexingLinks(Request $request, string $modelClass): ?array
    {
        if ($request->has('indexing_items') || $request->boolean('indexing_items_present')) {
            $rawItems = $request->input('indexing_items', []);
            if ($rawItems === null || $rawItems === '') {
                return null;
            }
            if (! is_array($rawItems)) {
                throw ValidationException::withMessages([
                    'indexing_items' => 'Format tautan pengindex tidak valid.',
                ]);
            }

            $normalizedItems = [];
            $seen = [];

            foreach ($rawItems as $index => $item) {
                if (! is_array($item)) {
                    continue;
                }

                $label = trim((string) ($item['label'] ?? ''));
                $url = trim((string) ($item['url'] ?? ''));

                if ($label === '' && $url === '') {
                    continue;
                }

                if ($label === '') {
                    throw ValidationException::withMessages([
                        "indexing_items.{$index}.label" => 'Nama pengindex wajib diisi jika URL diisi.',
                    ]);
                }

                if (mb_strlen($label) > 100) {
                    throw ValidationException::withMessages([
                        "indexing_items.{$index}.label" => 'Nama pengindex "' . $label . '" maksimal 100 karakter.',
                    ]);
                }

                if (! $this->isValidHttpUrl($url)) {
                    throw ValidationException::withMessages([
                        "indexing_items.{$index}.url" => 'URL pengindex "' . $label . '" harus berupa alamat http:// atau https:// yang valid.',
                    ]);
                }

                $key = mb_strtolower($modelClass::normalizeIndexingKey($label));
                if (isset($seen[$key])) {
                    throw ValidationException::withMessages([
                        'indexing_items' => 'Nama pengindex "' . $label . '" tidak boleh duplikat.',
                    ]);
                }

                $seen[$key] = true;
                $normalizedItems[] = ['label' => $label, 'url' => $url];
            }

            return $modelClass::repeaterItemsToIndexingLinks($normalizedItems);
        }

        $legacy = $request->input('indexing_links', []);
        if (! is_array($legacy)) {
            return null;
        }

        $links = [];
        foreach ($legacy as $key => $value) {
            $url = trim((string) $value);
            if ($url === '') {
                continue;
            }
            if (! $this->isValidHttpUrl($url)) {
                throw ValidationException::withMessages([
                    "indexing_links.{$key}" => 'URL pengindex "' . $key . '" harus berupa alamat http:// atau https:// yang valid.',
                ]);
            }
            $links[$modelClass::normalizeIndexingKey((string) $key)] = $url;
        }

        return $links !== [] ? $links : null;
    }

    protected function isValidHttpUrl(string $url): bool
    {
        if ($url === '' || mb_strlen($url) > 2048 || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    }

    protected function deletePublicFile(?string $path): void
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }

    protected function replacePublicUpload(
        Request $request,
        string $input,
        string $directory,
        ?string $currentPath,
        string $removeFlag,
    ): ?string {
        if ($request->hasFile($input)) {
            $this->deletePublicFile($currentPath);

            return $request->file($input)->store($directory, 'public');
        }

        if ($request->boolean($removeFlag)) {
            $this->deletePublicFile($currentPath);

            return null;
        }

        return $currentPath;
    }

    /**
     * @return list<int>
     */
    protected function validateBulkIds(Request $request): array
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ], [
            'ids.required' => 'Pilih minimal satu data terlebih dahulu.',
            'ids.min' => 'Pilih minimal satu data terlebih dahulu.',
        ]);

        return array_values(array_unique(array_map('intval', $validated['ids'])));
    }
}
