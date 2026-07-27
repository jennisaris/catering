<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\City;
use App\Models\Category;
use App\Models\Kitchen;
use App\Models\CateringPackage;
use App\Models\CateringBonus;
use App\Models\CateringPhoto;
use App\Models\CateringTier;
use App\Models\TierBenefit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::firstOrCreate(
            ['email' => 'admin@catering.com'],
            [
                'name' => 'Admin Catering',
                'password' => bcrypt('password'),
            ]
        );

        // Seed Cities
        $cityJakarta = City::updateOrCreate(['slug' => 'jakarta-selatan'], ['name' => 'Jakarta Selatan', 'photo' => 'cities/jakarta.jpg']);
        $cityBandung = City::updateOrCreate(['slug' => 'bandung'], ['name' => 'Bandung', 'photo' => 'cities/bandung.jpg']);
        $citySurabaya = City::updateOrCreate(['slug' => 'surabaya'], ['name' => 'Surabaya', 'photo' => 'cities/surabaya.jpg']);
        $cityTangerang = City::updateOrCreate(['slug' => 'tangerang-bsd'], ['name' => 'Tangerang BSD', 'photo' => 'cities/tangerang.jpg']);

        // Seed Categories
        $catCorporate = Category::updateOrCreate(['slug' => 'corporate-office-lunch'], ['name' => 'Corporate & Office Lunch', 'photo' => 'categories/corporate.jpg']);
        $catWedding = Category::updateOrCreate(['slug' => 'exclusive-wedding-feast'], ['name' => 'Exclusive Wedding Feast', 'photo' => 'categories/wedding.jpg']);
        $catBirthday = Category::updateOrCreate(['slug' => 'birthday-family-party'], ['name' => 'Birthday & Family Party', 'photo' => 'categories/birthday.jpg']);
        $catBento = Category::updateOrCreate(['slug' => 'daily-healthy-bento'], ['name' => 'Daily Healthy Bento', 'photo' => 'categories/bento.jpg']);

        // Seed Kitchens
        $kitchen1 = Kitchen::updateOrCreate(['name' => 'Dapur Nusantara Royale'], ['year' => '2020', 'photo' => 'kitchens/kitchen1.jpg']);
        $kitchen2 = Kitchen::updateOrCreate(['name' => 'Chef & Co Catering'], ['year' => '2021', 'photo' => 'kitchens/kitchen2.jpg']);
        $kitchen3 = Kitchen::updateOrCreate(['name' => 'Gourmet Banquet Lab'], ['year' => '2022', 'photo' => 'kitchens/kitchen3.jpg']);

        // Package 1: Royal Heritage Buffet Deluxe
        $pkg1 = CateringPackage::updateOrCreate(
            ['slug' => 'royal-heritage-buffet-deluxe'],
            [
                'name' => 'Royal Heritage Buffet Deluxe',
                'price' => 85000,
                'about' => 'Pengalaman prasmanan autentik Nusantara dan Western pilihan chef berbintang untuk acara kantor, syukuran, dan pernikahan mewah.',
                'thumbnail' => 'https://images.unsplash.com/photo-1555244162-803834f70033?w=800&auto=format&fit=crop&q=80',
                'is_popular' => true,
                'city_id' => $cityJakarta->id,
                'category_id' => $catCorporate->id,
                'kitchen_id' => $kitchen1->id,
            ]
        );

        CateringBonus::updateOrCreate(['name' => 'Free Welcome Drink Station', 'catering_package_id' => $pkg1->id], ['photo' => 'bonuses/drink.jpg', 'category_id' => $catCorporate->id]);
        CateringBonus::updateOrCreate(['name' => 'Free Dessert Bar Upgrade', 'catering_package_id' => $pkg1->id], ['photo' => 'bonuses/dessert.jpg', 'category_id' => $catCorporate->id]);
        CateringBonus::updateOrCreate(['name' => 'Complimentary VIP Table Service', 'catering_package_id' => $pkg1->id], ['photo' => 'bonuses/table.jpg', 'category_id' => $catCorporate->id]);

        CateringPhoto::updateOrCreate(['photo' => 'https://images.unsplash.com/photo-1555244162-803834f70033?w=800&auto=format&fit=crop&q=80', 'catering_package_id' => $pkg1->id]);
        CateringPhoto::updateOrCreate(['photo' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=800&auto=format&fit=crop&q=80', 'catering_package_id' => $pkg1->id]);

        $tier1_1 = CateringTier::updateOrCreate(['name' => 'Silver Classic', 'catering_package_id' => $pkg1->id], ['price' => 0, 'tagline' => 'Standard Full Prasmanan', 'quantity' => 1, 'duration' => 1, 'photo' => 'tiers/silver.jpg']);
        TierBenefit::updateOrCreate(['name' => '5 Pilihan Menu Utama (Nasi, Ayam, Daging, Sayur, Sup)', 'catering_tier_id' => $tier1_1->id]);
        TierBenefit::updateOrCreate(['name' => 'Standard Warmers & Cutlery', 'catering_tier_id' => $tier1_1->id]);

        $tier1_2 = CateringTier::updateOrCreate(['name' => 'Gold Signature', 'catering_package_id' => $pkg1->id], ['price' => 25000, 'tagline' => 'Favorit Acara Perusahaan', 'quantity' => 1, 'duration' => 1, 'photo' => 'tiers/gold.jpg']);
        TierBenefit::updateOrCreate(['name' => 'Semua Fitur Silver', 'catering_tier_id' => $tier1_2->id]);
        TierBenefit::updateOrCreate(['name' => '2 Live Cooking Stall (Seafood BBQ & Roast Beef)', 'catering_tier_id' => $tier1_2->id]);

        // Package 2: Gourmet Bento Box Executive
        $pkg2 = CateringPackage::updateOrCreate(
            ['slug' => 'gourmet-bento-box-executive'],
            [
                'name' => 'Gourmet Bento Box Executive',
                'price' => 45000,
                'about' => 'Nasi kotak bento eksklusif dengan wadah sekat ramah lingkungan, cocok untuk meeting harian, seminar, dan acara outbound.',
                'thumbnail' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop&q=80',
                'is_popular' => true,
                'city_id' => $cityJakarta->id,
                'category_id' => $catBento->id,
                'kitchen_id' => $kitchen2->id,
            ]
        );

        CateringBonus::updateOrCreate(['name' => 'Custom Company Logo Tag', 'catering_package_id' => $pkg2->id], ['photo' => 'bonuses/logo.jpg', 'category_id' => $catBento->id]);
        $tier2_1 = CateringTier::updateOrCreate(['name' => 'Standard Box', 'catering_package_id' => $pkg2->id], ['price' => 0, 'tagline' => 'Praktis & Lezat', 'quantity' => 1, 'duration' => 1, 'photo' => 'tiers/standard.jpg']);
        TierBenefit::updateOrCreate(['name' => 'Nasi Organik, Ayam Teriyaki, Salad, & Cutlery', 'catering_tier_id' => $tier2_1->id]);

        // Package 3: Grand Wedding Feast Celebration
        $pkg3 = CateringPackage::updateOrCreate(
            ['slug' => 'grand-wedding-feast-celebration'],
            [
                'name' => 'Grand Wedding Feast Celebration',
                'price' => 120000,
                'about' => 'Kemewahan hidangan pesta pernikahan dengan dekorasi meja pramusaji profesional, stall live cooking, dan pilihan dessert internasional.',
                'thumbnail' => 'https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=800&auto=format&fit=crop&q=80',
                'is_popular' => false,
                'city_id' => $cityBandung->id,
                'category_id' => $catWedding->id,
                'kitchen_id' => $kitchen3->id,
            ]
        );

        CateringBonus::updateOrCreate(['name' => 'Free Wedding Cake 3 Tiers', 'catering_package_id' => $pkg3->id], ['photo' => 'bonuses/cake.jpg', 'category_id' => $catWedding->id]);
        $tier3_1 = CateringTier::updateOrCreate(['name' => 'Gold Wedding', 'catering_package_id' => $pkg3->id], ['price' => 0, 'tagline' => 'Pilihan Utama Resepsi 500 Pax', 'quantity' => 1, 'duration' => 1, 'photo' => 'tiers/gold.jpg']);
        TierBenefit::updateOrCreate(['name' => '8 Menu Prasmanan Utama', 'catering_tier_id' => $tier3_1->id]);
    }
}
