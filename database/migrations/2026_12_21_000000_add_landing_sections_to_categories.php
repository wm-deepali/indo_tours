<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $pivots = [
        'category_activity' => ['activity_id', 'activities'],
        'category_attraction' => ['attraction_id', 'attractions'],
        'category_blog' => ['blog_id', 'blogs'],
    ];

    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('banner_image_one')->nullable();
            $table->string('banner_image_two')->nullable();
            $table->string('hero_old_price', 50)->nullable();
            $table->string('hero_price', 50)->nullable();
            $table->string('why_choose_heading')->nullable();
            $table->text('why_choose_description')->nullable();
            $table->json('why_choose_items')->nullable();
        });

        // Long SEO content can exceed the 64 KB limit of TEXT (MySQL)
        DB::statement('ALTER TABLE categories MODIFY detail_content LONGTEXT NULL');

        foreach ($this->pivots as $name => [$column, $related]) {
            Schema::create($name, function (Blueprint $table) use ($column, $related) {
                $table->foreignId('category_id')->constrained()->cascadeOnDelete();
                $table->foreignId($column)->constrained($related)->cascadeOnDelete();
                $table->unsignedInteger('sort_order')->default(0);
                $table->primary(['category_id', $column]);
            });
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->pivots) as $name) {
            Schema::dropIfExists($name);
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['banner_image_one', 'banner_image_two', 'hero_old_price', 'hero_price',
                'why_choose_heading', 'why_choose_description', 'why_choose_items']);
        });
    }
};
