<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Attraction;
use App\Models\Blog;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class CategoryLandingSeeder extends Seeder
{
    public function run(): void
    {
        $detail = <<<'HTML'
<h1>Heading 1: Family Holidays Made Easy</h1>
<p>Our family tour packages balance sightseeing with downtime, use family-friendly stays and suit both children and grandparents.</p>
<h2>Heading 2: Why Travel as a Family</h2>
<p>Shared trips give every generation time together. <a href="/destinations">Browse destinations</a> to begin.</p>
<h3>Heading 3: Choosing the Right Destination</h3>
<ul><li>Short travel times between stops</li><li>Comfortable family rooms</li><li>Activities for all ages</li></ul>
<h4>Heading 4: Best Time to Book</h4>
<ol><li>Pick your travel month</li><li>Share your family size</li><li>Get a custom quote</li></ol>
<table><tbody><tr><td><strong>Season</strong></td><td><strong>Suggested for</strong></td></tr><tr><td>Summer</td><td>Hill stations</td></tr><tr><td>Winter</td><td>Beaches</td></tr></tbody></table>
HTML;

        // Separate "test-" slug, so real categories are never overwritten
        $category = Category::updateOrCreate(['slug' => 'test-family-tour-packages'], [
            'name' => 'Test Family Tour Packages',
            'menu_name' => 'Test Family Tours',
            'sub_title' => 'Trips Designed for Every Generation',
            'heading' => 'Family Tour Packages',
            'h1' => 'Family Tour Packages',
            'short_description' => 'Curated multi-day trips built for families travelling together.',
            'detail_content' => $detail,
            'status' => 'published',

            'hero_old_price' => 'INR 45,000',
            'hero_price' => 'INR 32,999',

            'listing_eyebrow' => 'Family Travel',
            'listing_heading' => 'Explore Our',
            'listing_heading_highlight' => 'Family Tour Packages',
            'listing_intro' => 'From hill stations to beach getaways, packages planned with families in mind.',
            'listing_button_text' => 'View All Packages',
            'listing_button_url' => '#packages',
            'listing_button2_text' => 'Talk to an Expert',

            'why_choose_heading' => 'Why Choose Us',
            'why_choose_description' => 'What families get when they book with us.',
            'why_choose_items' => [
                ['title' => 'Family-friendly stays', 'description' => 'Rooms and hotels suited to children and elders.', 'icon' => null],
                ['title' => 'Flexible itineraries', 'description' => 'Relaxed pacing that you can adjust.', 'icon' => null],
                ['title' => 'On-trip support', 'description' => 'Help whenever you need it while travelling.', 'icon' => null],
            ],

            'cta_badge_text' => 'Family Special',
            'cta_title' => 'Ready to Plan Your Family Trip?',
            'cta_description' => 'Get a custom itinerary with flexible pacing and group rates.',
            'cta_button_text' => 'View Packages',
            'cta_button_url' => '#packages',
            'cta_button2_text' => 'Get a Quote',

            'promo_badge_text' => 'Limited-Time Offer',
            'promo_title' => 'Save up to 20% on Family Bookings',
            'promo_description' => 'Book before the season ends and save on group rates.',
            'promo_button_text' => 'Know More',
            'promo_button_url' => '#packages',
            'promo_end_at' => now()->addMonths(2),

            'plan_heading' => 'Plan Your',
            'plan_heading_highlight' => 'Family Getaway',
            'plan_intro' => 'Common questions before booking.',

            'meta_title' => 'Test Family Tour Packages',
            'meta_description' => 'Test category for checking the landing page.',
            'robots' => 'noindex, nofollow',
            'canonical_url' => url('/category/test-family-tour-packages'),
        ]);

        // Child rows: clear and recreate, so the seeder can be run again
        $category->facts()->delete();
        foreach ([['5-7', 'Days Ideal'], ['20+', 'Itineraries'], ['All', 'Age Groups']] as $i => [$number, $label]) {
            $category->facts()->create(['number' => $number, 'label' => $label, 'sort_order' => $i]);
        }

        $category->ctaPerks()->delete();
        foreach (['Flexible travel dates', 'Child-friendly stays', 'Custom itineraries'] as $i => $text) {
            $category->ctaPerks()->create(['text' => $text, 'sort_order' => $i]);
        }

        $category->faqs()->delete();
        $faqs = [
            'Are the packages suitable for young children?' => 'Yes, the pacing and stays are chosen with children in mind.',
            'Can the itinerary be customised?' => 'Yes, you can change dates, hotels and activities.',
            'How do I book?' => 'Send an enquiry and our team will contact you.',
        ];
        foreach (array_keys($faqs) as $i => $question) {
            $category->faqs()->create(['question' => $question, 'answer' => $faqs[$question], 'sort_order' => $i]);
        }

        // Subcategory is only used to group packages now
        $sub = SubCategory::updateOrCreate(['slug' => 'test-ladakh-family-package'], [
            'category_id' => $category->id,
            'name' => 'Test Ladakh Family Package',
            'status' => 'published',
        ]);

        $packageIds = TourPackage::published()->latest('id')->take(6)->pluck('id');
        $sub->tourPackages()->syncWithoutDetaching($packageIds);

        // Activities, attractions and blogs from existing published entries
        foreach (['activities' => Activity::class, 'attractions' => Attraction::class, 'blogs' => Blog::class] as $relation => $model) {
            $sync = [];
            foreach ($model::where('status', 'published')->latest('id')->take(6)->pluck('id') as $order => $id) {
                $sync[$id] = ['sort_order' => $order];
            }
            $category->{$relation}()->sync($sync);
            $this->command->info(ucfirst($relation) . ' linked: ' . count($sync));
        }

        $this->command->info('Packages linked: ' . $packageIds->count());
        $this->command->info('Open: ' . url('/category/' . $category->slug));
    }
}