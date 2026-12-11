
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\social_address;
use App\Models\site_link;
use App\Models\page_blocks;
use App\Models\FAQ;
use App\Models\page_contactus;


return new class extends Migration
{
    public function up(): void
    {
        // جدول‌های مورد نیاز
        $tables = [
            (new social_address())->getTable(),
            (new site_link())->getTable(),
            (new page_blocks())->getTable(),
            (new FAQ())->getTable(),
            (new page_contactus())->getTable(),
        ];

        // اضافه کردن ستون sort_order
        foreach ($tables as $tableName) {
            if (!Schema::hasColumn($tableName, 'sort_order')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedInteger('sort_order')->default(0);
                });
            }
        }

        // شبکه‌های اجتماعی و لینک‌های سایت
        foreach ([
            (new social_address())->getTable(),
            (new site_link())->getTable(),
        ] as $tableName) {
            $groups = DB::table($tableName)
                ->orderBy('page_id')
                ->orderBy('id')
                ->get()
                ->groupBy('page_id');

            foreach ($groups as $items) {
                foreach ($items->values() as $index => $item) {
                    DB::table($tableName)
                        ->where('id', $item->id)
                        ->update(['sort_order' => $index]);
                }
            }
        }

        // سکشن‌های FAQ و اطلاعات تماس
        $tableName = (new page_blocks())->getTable();

        $groups = DB::table($tableName)
            ->whereIn('type', ['FAQS', 'pageContactus'])
            ->orderBy('page_id')
            ->orderBy('id')
            ->get()
            ->groupBy(function ($item) {
                return $item->page_id . '_' . $item->type;
            });

        foreach ($groups as $items) {
            foreach ($items->values() as $index => $item) {
                DB::table($tableName)
                    ->where('id', $item->id)
                    ->update(['sort_order' => $index]);
            }
        }

        // سؤالات FAQ و اطلاعات تماس داخل هر سکشن
        foreach ([new FAQ(), new page_contactus()] as $model) {
            $tableName = $model->getTable();

            $groups = DB::table($tableName)
                ->orderBy('block_id')
                ->orderBy('id')
                ->get()
                ->groupBy('block_id');

            foreach ($groups as $items) {
                foreach ($items->values() as $index => $item) {
                    DB::table($tableName)
                        ->where('id', $item->id)
                        ->update(['sort_order' => $index]);
                }
            }
        }
    }

    public function down(): void
    {
        $tables = [
            (new social_address())->getTable(),
            (new site_link())->getTable(),
            (new page_blocks())->getTable(),
            (new FAQ())->getTable(),
            (new page_contactus())->getTable(),
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasColumn($tableName, 'sort_order')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('sort_order');
                });
            }
        }
    }
};
