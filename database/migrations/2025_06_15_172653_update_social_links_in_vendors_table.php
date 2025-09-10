<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Rename columns using raw SQL to avoid errors with hyphens
        DB::statement('ALTER TABLE vendors CHANGE `fb-link` `fb_link` TEXT NULL');
        DB::statement('ALTER TABLE vendors CHANGE `tw-link` `tw_link` TEXT NULL');
        DB::statement('ALTER TABLE vendors CHANGE `insta-link` `insta_link` TEXT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE vendors CHANGE `fb_link` `fb-link` TEXT NULL');
        DB::statement('ALTER TABLE vendors CHANGE `tw_link` `tw-link` TEXT NULL');
        DB::statement('ALTER TABLE vendors CHANGE `insta_link` `insta-link` TEXT NULL');
    }
};