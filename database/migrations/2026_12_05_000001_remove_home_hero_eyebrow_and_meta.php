<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $hero = DB::table('page_sections')
            ->where('page_slug', 'home')
            ->where('section_key', 'hero')
            ->first();

        if ($hero) {
            $extra = $hero->extra_data ? json_decode($hero->extra_data, true) : [];
            if (is_array($extra)) {
                unset($extra['info_right_label'], $extra['info_right_text']);
            }

            DB::table('page_sections')
                ->where('id', $hero->id)
                ->update([
                    'eyebrow' => null,
                    'extra_data' => is_array($extra) ? json_encode($extra, JSON_UNESCAPED_UNICODE) : $hero->extra_data,
                ]);
        }
    }

    public function down(): void
    {
        // Intentionally left empty: deprecated home hero eyebrow and metadata fields.
    }
};

