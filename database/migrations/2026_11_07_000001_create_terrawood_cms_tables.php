<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('global_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique();
            $table->string('group_name')->default('general');
            $table->string('label')->nullable();
            $table->longText('setting_value')->nullable();
            $table->string('type')->default('text'); // text, textarea, image, boolean, url, svg
            $table->timestamps();
        });

        Schema::create('nav_menus', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('url');
            $table->string('location')->default('navbar'); // navbar, dropdown_col_1..4, footer_col_1..3
            $table->string('css_class')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique(); // home, products, faq, about, contact
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('wf_page_id')->nullable();
            $table->string('navbar_variant')->default('base'); // base, bg-light
            $table->string('footer_variant')->default('base'); // base, no-sticky
            $table->json('content_json')->nullable();
            $table->timestamps();
        });

        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique(); // hero, about_snippet, milestones, featured_products, events, faqs, bottom_cta
            $table->string('section_number')->nullable(); // 01, 02, 03, 04, 05
            $table->string('section_label')->nullable(); // About us, Our success, Projects, Events, FAQs
            $table->text('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->longText('description')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->string('image_1')->nullable();
            $table->string('image_1_caption')->nullable();
            $table->string('image_2')->nullable();
            $table->string('image_2_caption')->nullable();
            $table->json('extra_json')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('hero_stats', function (Blueprint $table) {
            $table->id();
            $table->string('stat_number');
            $table->string('stat_label');
            $table->string('css_class')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->string('headline')->nullable();
            $table->string('number_value')->nullable();
            $table->string('symbol')->nullable();
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('detail_heading')->nullable();
            $table->text('short_description')->nullable();
            $table->string('location_label')->default('Location');
            $table->string('location_text')->nullable();
            $table->string('work_type_label')->default('Type of Work:');
            $table->string('work_type_text')->nullable();
            $table->string('view_link_text')->default('View project');
            $table->longText('full_description')->nullable();
            $table->json('specifications_json')->nullable();
            $table->string('home_card_image')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('overview_image')->nullable();
            $table->json('gallery_images_json')->nullable();
            $table->string('status')->default('published'); // draft, published
            $table->boolean('is_featured_home')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('General');
            $table->text('question');
            $table->longText('answer');
            $table->boolean('is_featured_home')->default(true);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique(); // about_hero, about_success, about_mission, about_journey, about_team, about_faq
            $table->string('section_number')->nullable();
            $table->string('section_label')->nullable();
            $table->text('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->longText('content')->nullable();
            $table->string('image_primary')->nullable();
            $table->string('image_secondary')->nullable();
            $table->json('extra_json')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->longText('message');
            $table->boolean('is_read')->default(false);
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        // 13. Daily Traffic & CTA Click Analytics
        Schema::create('analytics_stats', function (Blueprint $table) {
            $table->id();
            $table->date('stat_date')->unique();
            $table->unsignedInteger('page_views')->default(0);
            $table->unsignedInteger('unique_visitors')->default(0);
            $table->unsignedInteger('click_free_consultation')->default(0);
            $table->unsignedInteger('click_get_in_touch')->default(0);
            $table->unsignedInteger('click_other_cta')->default(0);
            $table->timestamps();
        });

        // 14. Auto-Translation Cache (ID -> EN)
        Schema::create('translation_caches', function (Blueprint $table) {
            $table->id();
            $table->string('source_hash', 64)->unique();
            $table->string('target_lang', 10)->default('en');
            $table->longText('source_text');
            $table->longText('translated_text');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translation_caches');
        Schema::dropIfExists('analytics_stats');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('about_sections');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('hero_stats');
        Schema::dropIfExists('home_sections');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('nav_menus');
        Schema::dropIfExists('global_settings');
        Schema::dropIfExists('users');
    }
};
