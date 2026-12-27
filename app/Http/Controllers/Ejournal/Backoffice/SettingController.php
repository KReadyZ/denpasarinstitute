<?php

namespace App\Http\Controllers\Ejournal\Backoffice;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Ejournal\Backoffice\Concerns\HandlesEjournalUploads;
use App\Models\Ejournal\EjournalPartner;
use App\Models\Ejournal\EjournalPortalLink;
use App\Models\Ejournal\EjournalSiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesEjournalUploads;

    private const PORTAL_LINK_URL_REGEX = '~^(https?://[^\s]+|/[a-zA-Z0-9_/-]*|#[a-zA-Z][a-zA-Z0-9_-]*)$~';

    private const MAX_HERO_SLIDES = 10;

    public function index(): View
    {
        $settings = EjournalSiteSetting::current();
        $links = EjournalPortalLink::orderBy('placement')->orderBy('sort_order')->orderBy('id')->get();
        $partners = EjournalPartner::orderBy('row_number')->orderBy('sort_order')->orderBy('id')->get();

        return view('backoffice.ejournal.settings', compact('settings', 'links', 'partners'));
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = EjournalSiteSetting::current();
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string|max:255',
            'hero_note' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'location' => 'required|string|max:255',
            'footer_description' => 'required|string|max:5000',
            'footer_note' => 'required|string|max:5000',
            'submission_url' => 'nullable|url:http,https|max:2048',
            'member_url' => 'nullable|url:http,https|max:2048',
            'manager_url' => 'nullable|url:http,https|max:2048',
            'journal_shuffle_interval_seconds' => 'required|integer|min:2|max:120',
            'logo' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
            'banner' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:8192',
            'existing_hero_slides' => 'nullable|array',
            'existing_hero_slides.*' => 'string|max:500',
            'hero_slides' => 'nullable|array',
            'hero_slides.*' => 'file|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        $data = [
            'site_name' => $validated['site_name'],
            'tagline' => $validated['tagline'],
            'hero_title' => $validated['hero_title'],
            'hero_subtitle' => $validated['hero_subtitle'],
            'hero_note' => $validated['hero_note'],
            'email' => $validated['email'],
            'location' => $validated['location'],
            'footer_description' => $validated['footer_description'],
            'footer_note' => $validated['footer_note'],
            'journal_shuffle_on_load' => $request->boolean('journal_shuffle_on_load'),
            'journal_auto_shuffle' => $request->boolean('journal_auto_shuffle'),
            'journal_shuffle_interval_seconds' => (int) $validated['journal_shuffle_interval_seconds'],
            'logo' => $this->replacePublicUpload($request, 'logo', 'branding', $settings->logo, 'remove_logo'),
            'banner' => $this->replacePublicUpload($request, 'banner', 'branding', $settings->banner, 'remove_banner'),
        ];

        foreach (['submission_url', 'member_url', 'manager_url'] as $urlField) {
            if ($request->exists($urlField)) {
                $data[$urlField] = $validated[$urlField] ?? null;
            }
        }

        if ($request->boolean('hero_slides_present') || $request->hasFile('hero_slides')) {
            $data['hero_slides'] = $this->syncHeroSlides($request, $settings);
        }

        $settings->update($data);

        return back()->with('success', 'Pengaturan portal E-Journal berhasil disimpan.');
    }

    public function linksStore(Request $request): RedirectResponse
    {
        EjournalPortalLink::create($this->validateLink($request));

        return back()->with('success', 'Link navigasi E-Journal berhasil ditambahkan.');
    }

    public function linksUpdate(Request $request, int $id): RedirectResponse
    {
        $link = EjournalPortalLink::findOrFail($id);
        $link->update($this->validateLink($request));

        return back()->with('success', 'Link navigasi "' . $link->label . '" berhasil diperbarui.');
    }

    public function linksTogglePublish(int $id): RedirectResponse
    {
        $link = EjournalPortalLink::findOrFail($id);
        $link->is_published = ! $link->is_published;
        $link->save();

        return back()->with('success', 'Status link navigasi "' . $link->label . '" berhasil diubah.');
    }

    public function linksDestroy(int $id): RedirectResponse
    {
        EjournalPortalLink::findOrFail($id)->delete();

        return back()->with('success', 'Link navigasi E-Journal berhasil dihapus.');
    }

    public function linksBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $deleted = EjournalPortalLink::whereIn('id', $ids)->delete();

        return back()->with('success', $deleted . ' link navigasi terpilih berhasil dihapus.');
    }

    public function partnersStore(Request $request): RedirectResponse
    {
        EjournalPartner::create($this->buildPartnerPayload($request));

        return back()->with('success', 'Mitra E-Journal berhasil ditambahkan.');
    }

    public function partnersUpdate(Request $request, int $id): RedirectResponse
    {
        $partner = EjournalPartner::findOrFail($id);
        $partner->update($this->buildPartnerPayload($request, $partner));

        return back()->with('success', 'Mitra "' . $partner->name . '" berhasil diperbarui.');
    }

    public function partnersTogglePublish(int $id): RedirectResponse
    {
        $partner = EjournalPartner::findOrFail($id);
        $partner->is_published = ! $partner->is_published;
        $partner->save();

        return back()->with('success', 'Status tampil mitra "' . $partner->name . '" berhasil diubah.');
    }

    public function partnersDestroy(int $id): RedirectResponse
    {
        $partner = EjournalPartner::findOrFail($id);
        $this->deletePublicFile($partner->logo);
        $partner->delete();

        return back()->with('success', 'Mitra E-Journal berhasil dihapus.');
    }

    public function partnersBulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $partners = EjournalPartner::whereIn('id', $ids)->get();
        foreach ($partners as $partner) {
            $this->deletePublicFile($partner->logo);
            $partner->delete();
        }

        return back()->with('success', $partners->count() . ' mitra terpilih berhasil dihapus.');
    }

    /**
     * @return list<string>
     *
     * @throws ValidationException
     */
    private function syncHeroSlides(Request $request, EjournalSiteSetting $settings): array
    {
        $currentSlides = array_values(array_filter(
            is_array($settings->hero_slides) ? $settings->hero_slides : [],
            static fn ($p): bool => is_string($p) && $p !== '',
        ));
        $currentLookup = array_flip($currentSlides);

        $keptSlides = [];
        foreach ($request->input('existing_hero_slides', []) as $path) {
            if (is_string($path) && isset($currentLookup[$path]) && ! in_array($path, $keptSlides, true)) {
                $keptSlides[] = $path;
            }
        }

        $newFiles = $request->file('hero_slides', []);
        if (! is_array($newFiles)) {
            $newFiles = $newFiles ? [$newFiles] : [];
        }

        if (count($keptSlides) + count($newFiles) > self::MAX_HERO_SLIDES) {
            throw ValidationException::withMessages([
                'hero_slides' => 'Jumlah gambar slider hero maksimal ' . self::MAX_HERO_SLIDES . ' gambar.',
            ]);
        }

        foreach ($currentSlides as $oldPath) {
            if (! in_array($oldPath, $keptSlides, true)) {
                $this->deletePublicFile($oldPath);
            }
        }

        foreach ($newFiles as $file) {
            $keptSlides[] = $file->store('branding/hero-slides', 'public');
        }

        return $keptSlides;
    }

    private function validateLink(Request $request): array
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => ['required', 'string', 'max:2048', 'regex:' . self::PORTAL_LINK_URL_REGEX],
            'placement' => 'required|string|in:header,footer_important,footer_navigation,social',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'url.regex' => 'URL harus berupa https://..., path internal seperti /prosiding, atau anchor seperti #jurnal.',
        ]);

        return [
            'label' => $validated['label'],
            'url' => $validated['url'],
            'placement' => $validated['placement'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ];
    }

    private function buildPartnerPayload(Request $request, ?EjournalPartner $partner = null): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'row_number' => 'required|integer|in:1,2',
            'url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml', 'max:4096'],
        ]);

        return [
            'name' => $validated['name'],
            'category' => $validated['category'],
            'row_number' => (int) $validated['row_number'],
            'url' => $validated['url'] ?? null,
            'logo' => $this->replacePublicUpload($request, 'logo', 'partners', $partner?->logo, 'remove_logo'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
