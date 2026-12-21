<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seo_link_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');                       // e.g. "Explore More About {Ladakh}"
            $table->string('page_type', 30);               // package|category|subcategory|destination|attraction|activity|blog|hotel
            $table->unsignedBigInteger('page_id');
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->unique(['page_type', 'page_id']);      // one section per page
        });

        Schema::create('seo_link_tabs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seo_link_section_id')->constrained('seo_link_sections')->cascadeOnDelete();
            $table->string('label');                       // e.g. "More Things to do in Ladakh"
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('seo_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seo_link_tab_id')->constrained('seo_link_tabs')->cascadeOnDelete();
            $table->string('label');
            $table->string('url', 500);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_links');
        Schema::dropIfExists('seo_link_tabs');
        Schema::dropIfExists('seo_link_sections');
    }
};