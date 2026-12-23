<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Berita;
use App\Models\Divisi;
// === [MODULE: EJOURNAL] — BEGIN ===
use App\Models\Ejournal\EjournalCategory;
use App\Models\Ejournal\EjournalJournal;
use App\Models\Ejournal\EjournalManagerApplication;
use App\Models\Ejournal\EjournalProceeding;
use App\Models\Ejournal\EjournalTeamMember;
// === [MODULE: EJOURNAL] — END ===
use App\Models\Event;
use App\Models\HeroSlider;
use App\Models\Statistic;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;

        $data = [
            'user' => $user,
            'role' => $role,
            'showSuperadminStats' => false,
            'showKonsultanStats' => false,
            'showGrcsStats' => false,
            'showEjournalStats' => false,
        ];

        if (in_array($role, ['superadmin', 'admin'])) {
            $data['totalSliders'] = HeroSlider::where('is_active', true)->count();
            $data['totalUsers'] = User::count();
            $data['totalKonsultan'] = User::where('role', 'konsultan')->count();
            $data['totalGrcs'] = User::where('role', 'grcs')->count();
            $data['totalActive'] = User::where('is_active', true)->count();
            $data['totalInactive'] = User::where('is_active', false)->count();
            $data['totalStatistics'] = Statistic::where('is_active', true)->count();
            $data['totalBerita'] = Berita::count();
            $data['totalBeritaPending'] = Berita::where('status', 'pending')->count();
            $data['totalEvent'] = Event::count();
            $data['totalEventPending'] = Event::where('status', 'pending')->count();
            $data['totalAdmission'] = Admission::count();
            $data['totalAdmissionPending'] = Admission::where('status', 'pending')->count();
            $data['pendingKonsultanCount'] = User::where('role', 'konsultan')
                ->where(function ($q) {
                    $q->where('verification_status', 'pending')
                        ->orWhere(function ($sub) {
                            $sub->where('is_active', false)->whereNull('verification_status');
                        });
                })->count();
            $data['pendingGrcsCount'] = User::where('role', 'grcs')
                ->where(function ($q) {
                    $q->where('verification_status', 'pending')
                        ->orWhere(function ($sub) {
                            $sub->where('is_active', false)->whereNull('verification_status');
                        });
                })->count();
            $data['recentPendingKonsultan'] = User::where('role', 'konsultan')
                ->where(function ($q) {
                    $q->where('verification_status', 'pending')
                        ->orWhere(function ($sub) {
                            $sub->where('is_active', false)->whereNull('verification_status');
                        });
                })
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
            $data['totalDivisi'] = Divisi::where('is_active', true)->count();
            $data['totalTestimonial'] = Testimonial::where('is_approved', true)->count();
            $data['totalTestimonialPending'] = Testimonial::where('is_approved', false)->count();
            $data['recentUsers'] = User::orderBy('created_at', 'desc')->take(5)->get();
            $data['recentBerita'] = Berita::orderBy('created_at', 'desc')->take(5)->get();
            $data['recentAdmission'] = Admission::orderBy('created_at', 'desc')->take(5)->get();
            $data['showSuperadminStats'] = true;
        }

        // =========================================================================
        // [MODULE: EJOURNAL] — BEGIN (Dashboard Stats Loader)
        // =========================================================================
        if (in_array($role, ['superadmin', 'jurnal'])) {
            $data['showEjournalStats'] = true;
            $data['ejournalStats'] = $this->loadEjournalStats();
            $data['recentEjournalApplications'] = $this->loadRecentEjournalApplications();
        }
        // =========================================================================
        // [MODULE: EJOURNAL] — END
        // =========================================================================

        if ($role === 'finance') {
            return redirect()->route('backoffice.cashflow.index');
        }

        if ($role === 'konsultan') {
            $data['profileCompletion'] = $user->profile_completion ?? 0;
            $data['membershipStatus'] = $user->membership_type ?? 'pending';
            $data['membershipExpiry'] = $user->berlaku_sd ?? null;
            $data['totalBeritaDraft'] = Berita::where('created_by', $user->id)->where('status', 'pending')->count();
            $data['totalBeritaPublished'] = Berita::where('created_by', $user->id)->where('status', 'approved')->count();
            $data['showKonsultanStats'] = true;
        }

        if ($role === 'grcs') {
            $data['profileCompletion'] = $user->profile_completion ?? 0;
            $data['membershipStatus'] = $user->membership_type ?? 'pending';
            $data['membershipExpiry'] = $user->berlaku_sd ?? null;
            $data['division'] = $user->position ?? 'Belum ditentukan';
            $data['totalAdmission'] = Admission::where('email', $user->email)->count();
            $data['showGrcsStats'] = true;
        }

        return view('backoffice.dashboard', $data);
    }

    // =========================================================================
    // [MODULE: EJOURNAL] — BEGIN (Stats & Recent Applications Helpers)
    // =========================================================================

    /**
     * @return array<string, int|bool>
     */
    private function loadEjournalStats(): array
    {
        $stats = [
            'available' => true,
            'published_journals' => 0,
            'reputable_journals' => 0,
            'published_proceedings' => 0,
            'draft_journals' => 0,
            'total_applications' => 0,
            'total_members' => 0,
            'total_categories' => 0,
        ];

        try {
            $schema = Schema::connection('ejournal');

            if ($schema->hasTable('journals')) {
                $stats['published_journals'] = EjournalJournal::where('is_published', true)->count();
                $stats['reputable_journals'] = EjournalJournal::where('is_published', true)->where('is_reputable', true)->count();
                $stats['draft_journals'] = EjournalJournal::where('is_published', false)->count();
            }

            if ($schema->hasTable('proceedings')) {
                $stats['published_proceedings'] = EjournalProceeding::where('is_published', true)->count();
            }

            if ($schema->hasTable('journal_manager_applications')) {
                $stats['total_applications'] = EjournalManagerApplication::count();
            }

            if ($schema->hasTable('team_members')) {
                $stats['total_members'] = EjournalTeamMember::where('is_published', true)->count();
            }

            if ($schema->hasTable('categories')) {
                $stats['total_categories'] = EjournalCategory::count();
            }
        } catch (\Throwable $e) {
            $stats['available'] = false;
        }

        return $stats;
    }

    private function loadRecentEjournalApplications()
    {
        try {
            if (Schema::connection('ejournal')->hasTable('journal_manager_applications')) {
                return EjournalManagerApplication::orderByDesc('created_at')->take(5)->get();
            }
        } catch (\Throwable $e) {
            // Return empty collection if ejournal database is unavailable.
        }

        return collect();
    }

    // =========================================================================
    // [MODULE: EJOURNAL] — END
    // =========================================================================
}
