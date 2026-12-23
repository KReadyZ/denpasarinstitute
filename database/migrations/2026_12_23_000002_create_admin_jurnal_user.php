<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('roles')) {
            $roleColors = [
                'superadmin' => ['badge_color' => 'danger', 'icon' => 'fa-crown', 'order' => 1],
                'admin'      => ['badge_color' => 'primary', 'icon' => 'fa-user-tie', 'order' => 2],
                'finance'    => ['badge_color' => 'success', 'icon' => 'fa-calculator', 'order' => 3],
                'jurnal'     => [
                    'name'        => 'Admin Jurnal',
                    'category'    => 'internal',
                    'description' => 'Fokus backoffice E-Journal saja: Jurnal & Reputable, Kategori Jurnal, Prosiding, Buku (Book), Tim Pengelola, Pendaftar Pengelola, dan Pengaturan E-Journal.',
                    'badge_color' => 'info',
                    'icon'        => 'fa-book-open',
                    'is_system'   => 1,
                    'is_active'   => 1,
                    'order'       => 4,
                ],
            ];

            foreach ($roleColors as $slug => $data) {
                $exists = DB::table('roles')->where('slug', $slug)->exists();
                if ($exists) {
                    DB::table('roles')->where('slug', $slug)->update(array_merge($data, ['updated_at' => now()]));
                } elseif ($slug === 'jurnal') {
                    DB::table('roles')->insert(array_merge(['slug' => $slug, 'created_at' => now(), 'updated_at' => now()], $data));
                }
            }
        }

        if (Schema::hasTable('users')) {
            $email = 'jurnal@denpasarinstitute.id';
            $exists = DB::table('users')->where('email', $email)->exists();

            if (! $exists) {
                $plain = 'JurnalDI2026!';
                $row = [
                    'name'              => 'Admin Jurnal',
                    'email'             => $email,
                    'password'          => Hash::make($plain),
                    'role'              => 'jurnal',
                    'is_active'         => 1,
                    'membership_type'   => 'vip',
                    'member_since'      => now(),
                    'email_verified_at' => now(),
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];

                if (Schema::hasColumn('users', 'password_plain')) {
                    $row['password_plain'] = Crypt::encryptString($plain);
                }

                DB::table('users')->insert($row);
            }
        }
    }

    public function down(): void
    {
        // Keep admin user safe
    }
};
