<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\pages;
use App\Models\social_address;
use App\Models\site_link;
use App\Models\page_blocks;
use App\Models\page_description;   // اسم مدل توضیح‌ها

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('page_descriptions', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->default(0);

            $pages = pages::all();

            foreach ($pages as $page) {
                $n = 0;

                // ۱) شبکه‌های اجتماعی
                $socials = social_address::where('page_id', $page->id)->orderBy('sort_order')->orderBy('id')->get();
                foreach ($socials as $item) {
                    $item->sort_order = $n;
                    $item->save();
                    $n = $n + 1;
                }

                // ۲) لینک‌ها
                $links = site_link::where('page_id', $page->id)->orderBy('sort_order')->orderBy('id')->get();
                foreach ($links as $item) {
                    $item->sort_order = $n;
                    $item->save();
                    $n = $n + 1;
                }

                // ۳) سوالات متداول
                $faqs = page_blocks::where('page_id', $page->id)->where('type', 'FAQS')->orderBy('sort_order')->orderBy('id')->get();
                foreach ($faqs as $item) {
                    $item->sort_order = $n;
                    $item->save();
                    $n = $n + 1;
                }

                // ۴) تماس
                $contacts = page_blocks::where('page_id', $page->id)->where('type', 'pageContactus')->orderBy('sort_order')->orderBy('id')->get();
                foreach ($contacts as $item) {
                    $item->sort_order = $n;
                    $item->save();
                    $n = $n + 1;
                }

                // ۵) توضیح‌ها
                $blockIds = page_blocks::where('page_id', $page->id)->pluck('id');
                $descriptions = page_description::whereIn('block_id', $blockIds)->orderBy('id')->get();
                foreach ($descriptions as $item) {
                    $item->sort_order = $n;
                    $item->save();
                    $n = $n + 1;
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_descriptions', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
