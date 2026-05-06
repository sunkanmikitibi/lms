<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Seed default values
        DB::table('site_settings')->insert([
            ['key' => 'site_name', 'value' => 'LMS Academy', 'description' => 'The name of the platform.'],
            ['key' => 'site_tagline', 'value' => 'Master Your Craft with World-Class Courses', 'description' => 'The tagline shown on the landing page.'],
            ['key' => 'instructor_fee_percentage', 'value' => '20', 'description' => 'Platform commission percentage from instructor earnings.'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
