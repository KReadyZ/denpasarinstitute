<?php

namespace App\Http\Controllers\Ejournal\Backoffice;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Ejournal\Backoffice\Concerns\HandlesEjournalUploads;
use App\Models\Ejournal\EjournalTeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    use HandlesEjournalUploads;

    public function index(Request $request): View
    {
        $role = (string) $request->get('role', 'all');
        $status = (string) $request->get('status', 'all');
        $search = trim((string) $request->get('q', ''));

        $query = EjournalTeamMember::orderBy('sort_order')->orderBy('id');

        if ($role !== 'all' && $role !== '') {
            $query->where('role', $role);
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%")
                    ->orWhere('journals', 'like', "%{$search}%");
            });
        }

        $members = $query->get();

        return view('backoffice.ejournal.team', compact('members', 'role', 'status', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        EjournalTeamMember::create($this->buildPayload($request));

        return back()->with('success', 'Anggota tim pengelola berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $member = EjournalTeamMember::findOrFail($id);
        $member->update($this->buildPayload($request, $member));

        return back()->with('success', 'Data pengelola berhasil diperbarui.');
    }

    public function togglePublish(int $id): RedirectResponse
    {
        $member = EjournalTeamMember::findOrFail($id);
        $member->is_published = ! $member->is_published;
        $member->save();

        return back()->with('success', 'Status tampil anggota pengelola berhasil diubah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $member = EjournalTeamMember::findOrFail($id);
        $this->deletePublicFile($member->photo);
        $member->delete();

        return back()->with('success', 'Anggota tim pengelola berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $this->validateBulkIds($request);
        $members = EjournalTeamMember::whereIn('id', $ids)->get();
        foreach ($members as $member) {
            $this->deletePublicFile($member->photo);
            $member->delete();
        }

        return back()->with('success', $members->count() . ' anggota tim pengelola terpilih berhasil dihapus.');
    }

    private function buildPayload(Request $request, ?EjournalTeamMember $member = null): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'initials' => ($member ? 'required' : 'nullable') . '|string|max:4',
            'institution' => 'required|string|max:255',
            'journals' => 'nullable|string|max:255',
            'role' => 'required|string|max:100',
            'sinta_url' => 'nullable|url:http,https|max:2048',
            'scopus_url' => 'nullable|url:http,https|max:2048',
            'orcid_url' => 'nullable|url:http,https|max:2048',
            'google_scholar_url' => 'nullable|url:http,https|max:2048',
            'others_url' => 'nullable|url:http,https|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $initials = trim((string) ($validated['initials'] ?? ''));
        if ($initials === '') {
            $words = preg_split('/\s+/', trim($validated['name']));
            $initials = ($words[0][0] ?? 'A') . (($words[count($words) - 1][0] ?? ''));
        }

        return [
            'name' => $validated['name'],
            'initials' => strtoupper(substr($initials, 0, 4)),
            'institution' => $validated['institution'],
            'journals' => $validated['journals'] ?? null,
            'role' => $validated['role'],
            'photo' => $this->replacePublicUpload($request, 'photo', 'team', $member?->photo, 'remove_photo'),
            'sinta_url' => $validated['sinta_url'] ?? null,
            'scopus_url' => $validated['scopus_url'] ?? null,
            'orcid_url' => $validated['orcid_url'] ?? null,
            'google_scholar_url' => $validated['google_scholar_url'] ?? null,
            'others_url' => $validated['others_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
