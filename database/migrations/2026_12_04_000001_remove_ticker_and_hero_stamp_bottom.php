<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')->where('key', 'culinary_tags')->delete();

        $hero = DB::table('page_sections')
            ->where('page_slug', 'home')
            ->where('section_key', 'hero')
            ->first();

        if ($hero && $hero->extra_data) {
            $extra = json_decode($hero->extra_data, true);
            if (is_array($extra) && array_key_exists('stamp_bottom', $extra)) {
                unset($extra['stamp_bottom']);

                DB::table('page_sections')
                    ->where('id', $hero->id)
                    ->update([
                        'extra_data' => json_encode($extra, JSON_UNESCAPED_UNICODE),
                    ]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty: deprecated homepage ticker and stamp_bottom data.
    }
};

