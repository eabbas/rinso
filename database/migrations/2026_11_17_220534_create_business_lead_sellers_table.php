
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_lead_sellers', function (Blueprint $table) {
            $table->id();

            $table->integer('business_lead_id');

            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone', 20);
            $table->date('birth_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_lead_sellers');
    }
};
