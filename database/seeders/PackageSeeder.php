<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'title' => 'Exclusive Nusa Penida Day Trip',
                'description' => '<p>Experience the untouched beauty of Nusa Penida. This exclusive day trip takes you to the island\'s most iconic spots, including Kelingking Beach, Angel\'s Billabong, and Broken Beach.</p><p><img src="https://images.unsplash.com/photo-1554481923-a6918bd997bc?auto=format&fit=crop&q=80&w=800" alt="Nusa Penida" width="100%" /></p><ul><li>Private boat transfer</li><li>Luxury SUV on the island</li><li>Gourmet lunch included</li></ul>',
                'price' => 125.00,
                'duration' => '1 Day',
                'is_active' => true,
            ],
            [
                'title' => 'Ubud Cultural & Nature Retreat',
                'description' => '<p>Immerse yourself in the spiritual and cultural heart of Bali. This journey includes visits to sacred temples, the famous Monkey Forest, and the breathtaking Tegalalang Rice Terraces.</p><p><img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&q=80&w=800" alt="Ubud" width="100%" /></p><ul><li>English-speaking local guide</li><li>All entrance fees covered</li><li>Traditional Balinese massage</li></ul>',
                'price' => 85.00,
                'duration' => '1 Day',
                'is_active' => true,
            ],
            [
                'title' => 'Mount Batur Sunrise Trekking',
                'description' => '<p>Start your day above the clouds. Hike up the active volcano of Mount Batur to witness a spectacular sunrise over the caldera and lake.</p><ul><li>Early morning hotel pickup</li><li>Experienced trekking guide</li><li>Breakfast cooked over volcanic steam</li><li>Relaxation at natural hot springs</li></ul>',
                'price' => 65.00,
                'duration' => '12 Hours',
                'is_active' => true,
            ],
            [
                'title' => 'Ultimate Bali Adventure 3D2N',
                'description' => '<p>The perfect comprehensive package covering the best of South and Central Bali. From the beaches of Uluwatu to the jungles of Ubud.</p><ul><li>2 Nights stay at 5-star villa</li><li>Airport transfers</li><li>Private chauffeur</li><li>Daily breakfast and 2 dinners</li></ul>',
                'price' => 450.00,
                'duration' => '3 Days 2 Nights',
                'is_active' => true,
            ],
            [
                'title' => 'Romantic Sunset Cruise & Dinner',
                'description' => '<p>Sail along the southern coast of Bali on a luxury catamaran. Enjoy a romantic dinner as the sun sets over the Indian Ocean.</p><ul><li>Welcome drinks</li><li>International buffet dinner</li><li>Live acoustic music</li></ul>',
                'price' => 95.00,
                'duration' => '4 Hours',
                'is_active' => true,
            ],
            [
                'title' => 'Canggu Nightlife & Beach Club Experience',
                'description' => '<p>Discover why Canggu is the most vibrant spot in Bali right now. Skip the lines and enjoy VIP access to the best beach clubs and speakeasies.</p><ul><li>VIP Daybed reservation</li><li>Bottle service included</li><li>Return transfer</li></ul>',
                'price' => 200.00,
                'duration' => '8 Hours',
                'is_active' => false,
            ],
        ];

        foreach ($packages as $pkg) {
            $pkg['slug'] = Str::slug($pkg['title']);
            Package::create($pkg);
        }
    }
}
