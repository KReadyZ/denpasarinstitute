<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            $updates = [
                'contact_phone_1' => '+62 823-2132-7880',
                'contact_phone_2' => '+62 851-1311-9963',
                'contact_wa_lead_consultant' => '+62 851-1311-9963',
                'admission_wa_admin' => '0823-2132-7880',
                'admission_wa_service' => '0851-1311-9963',
                'partner_cta_wa_phone' => '6282321327880',
                'contact_email' => 'partners@denpasarinstitute.com',
                'contact_email_secretary' => 'partners@denpasarinstitute.com',
                'admission_email' => 'partners@denpasarinstitute.com',
            ];

            foreach ($updates as $key => $value) {
                DB::table('site_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $value, 'updated_at' => now()]
                );
                Cache::forget('site_setting_' . $key);
            }
        }

        if (Schema::hasTable('faqs')) {
            foreach (DB::table('faqs')->get() as $faq) {
                $updated = str_replace(
                    ['+62 821-4481-4593', '+62 823-1866-6547', '0821-4481-4593', '0823-1866-6547', '6282144814593', '6282318666547', 'partner@denpasarinstitute.com'],
                    ['+62 823-2132-7880', '+62 851-1311-9963', '0823-2132-7880', '0851-1311-9963', '6282321327880', '6285113119963', 'partners@denpasarinstitute.com'],
                    (string) $faq->answer
                );
                if ($updated !== (string) $faq->answer) {
                    DB::table('faqs')->where('id', $faq->id)->update(['answer' => $updated]);
                }
            }
        }

        // =========================================================================
        // [MODULE: EJOURNAL] — BEGIN (Sync E-Journal portal email in single DB)
        // =========================================================================
        if (Schema::hasTable('ejournal_site_settings')) {
            DB::table('ejournal_site_settings')->update([
                'email' => 'partners@denpasarinstitute.com',
            ]);
        }
        // =========================================================================
        // [MODULE: EJOURNAL] — END
        // =========================================================================
    }

    public function down(): void
    {
        // No destructive rollback needed
    }
};
