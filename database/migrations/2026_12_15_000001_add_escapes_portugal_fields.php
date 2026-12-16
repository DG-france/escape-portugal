<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fields the escapesportugal.com package pages and cards show (copied 2026-12-15):
 * the photo behind the package hero, "8 Days and 7 Nights", "39+ Booked" (People going), the card's
 * "38 People Booked This Month", "43% OFF" badge, "Custom built itinerary" label and four "Package Inclusions",
 * and the route map. FAQs get the source's groups (General Information, Booking & Payments, ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->string('hero_image')->nullable()->after('summary');
            $t->string('duration_text', 60)->nullable()->after('nights');
            $t->string('booked', 30)->nullable()->after('review_count');
            $t->unsignedInteger('booked_month')->nullable()->after('booked');
            $t->unsignedTinyInteger('discount_percent')->nullable()->after('price_was');
            $t->string('card_label', 60)->nullable()->after('discount_percent');
            $t->json('card_inclusions')->nullable()->after('card_label');
            $t->string('map_image')->nullable()->after('inclusions');
        });
        Schema::table('faqs', function (Blueprint $t) {
            $t->string('group', 60)->nullable()->after('answer');
        });
    }

    public function down(): void
    {
        Schema::table('faqs', fn (Blueprint $t) => $t->dropColumn('group'));
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['hero_image', 'duration_text', 'booked', 'booked_month', 'discount_percent', 'card_label', 'card_inclusions', 'map_image']));
    }
};
