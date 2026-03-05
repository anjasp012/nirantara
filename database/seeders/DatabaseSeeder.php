<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\Destination;
use App\Models\Package;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        $allImages = [
            ['id' => 1, 'image' => 'https://images.unsplash.com/photo-1548032885-b5e38734688a?q=80&w=1200', 'title' => 'Sanur Sunrise Walk', 'category' => 'Beach'],
            ['id' => 2, 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1200', 'title' => 'Sacred Monkey Forest', 'category' => 'Nature'],
            ['id' => 3, 'image' => 'https://images.unsplash.com/photo-1602491453631-e2a5ad90a131?q=80&w=1200', 'title' => 'Uluwatu Temple', 'category' => 'Temple'],
            ['id' => 4, 'image' => 'https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=1200', 'title' => 'Mount Batur Sunrise', 'category' => 'Nature'],
            ['id' => 5, 'image' => 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1200', 'title' => 'Tegalalang Rice Field', 'category' => 'Culture'],
            ['id' => 6, 'image' => 'https://images.unsplash.com/photo-1559628233-eb1b1a45564b?q=80&w=1200', 'title' => 'Bali Coastline High', 'category' => 'Beach'],
            ['id' => 7, 'image' => 'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?q=80&w=1200', 'title' => 'Traditional Ceremony', 'category' => 'Culture'],
            ['id' => 8, 'image' => 'https://images.unsplash.com/photo-1546484475-7f7bd55792da?q=80&w=1200', 'title' => 'Tanah Lot Temple', 'category' => 'Temple'],
            ['id' => 9, 'image' => 'https://images.unsplash.com/photo-1570789210967-2cac24afeb00?q=80&w=1200', 'title' => 'Seminyak Sunset', 'category' => 'Beach'],
            ['id' => 10, 'image' => 'https://images.unsplash.com/photo-1581889470536-467bdbe30cd0?q=80&w=1200', 'title' => 'Water Palace Bali', 'category' => 'Temple'],
            ['id' => 11, 'image' => 'https://images.unsplash.com/photo-1512100356356-de1b84283e18?q=80&w=1200', 'title' => 'Nusa Penida Secret', 'category' => 'Nature'],
            ['id' => 12, 'image' => 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?q=80&w=1200', 'title' => 'Kecak Dance Show', 'category' => 'Culture'],
            ['id' => 13, 'image' => 'https://images.unsplash.com/photo-1573790387438-4da905039392?q=80&w=1200', 'title' => 'Ubud Rice Terrace', 'category' => 'Nature'],
            ['id' => 14, 'image' => 'https://images.unsplash.com/photo-1503917988258-f87a78e3c995?q=80&w=1200', 'title' => 'Hidden Temple Bali', 'category' => 'Temple'],
            ['id' => 15, 'image' => 'https://images.unsplash.com/photo-1531778272849-d1dd22444c06?q=80&w=1200', 'title' => 'Nusa Dua Luxury', 'category' => 'Beach'],
            ['id' => 16, 'image' => 'https://images.unsplash.com/photo-1549893072-4bc678117f45?q=80&w=1200', 'title' => 'Batik Craft Session', 'category' => 'Culture'],
            ['id' => 17, 'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=1200', 'title' => 'Agung Volcano View', 'category' => 'Nature'],
            ['id' => 18, 'image' => 'https://images.unsplash.com/photo-1584810359583-96fc3448beaa?q=80&w=1200', 'title' => 'Besakih Mother Temple', 'category' => 'Temple'],
            ['id' => 19, 'image' => 'https://images.unsplash.com/photo-1592364395653-83e648b20cc2?q=80&w=1200', 'title' => 'Balinese Offering Art', 'category' => 'Culture'],
            ['id' => 20, 'image' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?q=80&w=1200', 'title' => 'Morning Tropical Forest', 'category' => 'Nature'],
        ];

        Gallery::truncate();
        foreach ($allImages as $image) {
            Gallery::create($image);
        }

        $destinations = [
            [
                'name' => 'Ubud',
                'slug' => 'ubud',
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1200',
                'short_description' => 'The cultural heart of Bali, known for its lush rice terraces and spiritual vibes.',
                'description' => 'Ubud is a center of Balinese traditional crafts and dance, and the surrounding Ubud District’s rainforest and terraced rice paddies, dotted with Hindu temples and shrines, are among Bali’s most famous landscapes.',
            ],
            [
                'name' => 'Uluwatu',
                'slug' => 'uluwatu',
                'image' => 'https://images.unsplash.com/photo-1602491453631-e2a5ad90a131?q=80&w=1200',
                'short_description' => 'Dramatic cliff-top views and world-class surfing along the southern coast.',
                'description' => 'Uluwatu is a place on the south-western tip of the Bukit Peninsula of Bali, Indonesia. It is home to the Pura Luhur Uluwatu Temple and is the number four surfing destination in the world for surf enthusiasts.',
            ],
            [
                'name' => 'Nusa Penida',
                'slug' => 'nusa-penida',
                'image' => 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?q=80&w=1200',
                'short_description' => 'A rugged, pristine island featuring the iconic Kelingking beach.',
                'description' => 'Nusa Penida is an island southeast of Indonesia’s island Bali and a district of Klungkung Regency that includes the neighbouring small island of Nusa Lembongan and Nusa Ceningan.',
            ],
            [
                'name' => 'Kintamani',
                'slug' => 'kintamani',
                'image' => 'https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=1200',
                'short_description' => 'Home to the active volcano Mount Batur and the stunning Lake Batur.',
                'description' => 'Kintamani is a village on the western edge of the larger caldera wall of Mount Batur in Bali, Indonesia. It is on the same north-south road as Penelokan and has been used as a stopping place to view the Mount Batur region.',
            ],
            [
                'name' => 'Karangasem',
                'slug' => 'karangasem',
                'image' => 'https://images.unsplash.com/photo-1581889470536-467bdbe30cd0?q=80&w=1200',
                'short_description' => 'Ancient water palaces and the majestic Gate of Heaven.',
                'description' => 'Karangasem is a regency of Bali, Indonesia. It covers the east part of Bali and has an area of 839.54 km². Its regency seat is Amlapura.',
            ],
        ];

        Destination::truncate();
        foreach ($destinations as $dest) {
            Destination::create($dest);
        }

        $packages = [
            [
                'destination_id' => Destination::where('slug', 'nusa-penida')->first()->id,
                'title' => 'Nusa Penida West Island Day Trip',
                'slug' => 'nusa-penida-west-island-day-trip',
                'location' => 'Nusa Penida',
                'duration' => '1 Day',
                'price' => 75.00,
                'category' => 'Beach & Nature',
                'image' => 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?q=80&w=1200',
                'short_description' => 'Explore the iconic Kelingking Beach, Broken Beach, and Angel\'s Billabong on this exclusive day trip.',
                'description' => '<p>Get ready for a breathtaking adventure as we sail across the Badung Strait to the pristine island of Nusa Penida. This trip focuses on the iconic western destinations that have captivated travelers worldwide.</p>',
                'itinerary' => [
                    ['day' => '1', 'time' => '07:30', 'activity' => 'Hotel Pick-up and transfer to Sanur Harbor'],
                    ['day' => '1', 'time' => '08:15', 'activity' => 'Fast boat departure to Nusa Penida'],
                    ['day' => '1', 'time' => '09:30', 'activity' => 'Explore Kelingking Beach'],
                    ['day' => '1', 'time' => '11:00', 'activity' => 'Visit Broken Beach & Angel\'s Billabong'],
                    ['day' => '1', 'time' => '13:00', 'activity' => 'Lunch at Local Restaurant'],
                    ['day' => '1', 'time' => '14:30', 'activity' => 'Relax at Crystal Bay'],
                    ['day' => '1', 'time' => '16:00', 'activity' => 'Return to Harbor'],
                ],
                'whats_included' => ['Hotel Pick-up & Drop-off', 'Round-trip Fast Boat', 'Private Air-conditioned Car', 'Entrance Fees', 'Driver as Guide', 'Lunch'],
                'whats_excluded' => ['Alcoholic Beverages', 'Personal Expenses', 'Tipping'],
                'badge' => 'Best Seller',
            ],
            [
                'destination_id' => Destination::where('slug', 'ubud')->first()->id,
                'title' => 'Ubud Cultural & Waterfall Tour',
                'slug' => 'ubud-cultural-waterfall-tour',
                'location' => 'Ubud',
                'duration' => '10 Hours',
                'price' => 55.00,
                'category' => 'Culture',
                'image' => 'https://images.unsplash.com/photo-1573790387438-4da905039392?q=80&w=1200',
                'short_description' => 'Immerse yourself in Balinese culture, visit sacred temples, and lush rice terraces.',
                'description' => '<p>Ubud is the cultural heart of Bali. On this tour, you will experience the island\'s spiritual side and its lush tropical landscapes.</p>',
                'itinerary' => [
                    ['day' => '1', 'time' => '08:30', 'activity' => 'Pick up from hotel'],
                    ['day' => '1', 'time' => '09:30', 'activity' => 'Barong & Keris Dance Performance'],
                    ['day' => '1', 'time' => '11:00', 'activity' => 'Sacred Monkey Forest Sanctuary'],
                    ['day' => '1', 'time' => '12:30', 'activity' => 'Lunch overlooking Rice Fields'],
                    ['day' => '1', 'time' => '14:00', 'activity' => 'Tegalalang Rice Terrace'],
                    ['day' => '1', 'time' => '15:30', 'activity' => 'Tegenungan Waterfall'],
                    ['day' => '1', 'time' => '17:00', 'activity' => 'Return to hotel'],
                ],
                'whats_included' => ['Private Transportation', 'Entrance Tickets', 'Parking Fees', 'Mineral Water'],
                'whats_excluded' => ['Lunch', 'Personal Expenses'],
                'badge' => 'Must Do',
            ],
            [
                'destination_id' => Destination::where('slug', 'kintamani')->first()->id,
                'title' => 'Mount Batur Sunrise Trekking',
                'slug' => 'mount-batur-sunrise-trekking',
                'location' => 'Kintamani',
                'duration' => '12 Hours',
                'price' => 65.00,
                'category' => 'Adventure',
                'image' => 'https://images.unsplash.com/photo-1518730573647-359c73385dc5?q=80&w=1200',
                'short_description' => 'Trek up an active volcano under the stars and watch the sunrise over Bali.',
                'description' => '<p>An early morning adventure that rewards you with one of the most spectacular sunrise views in Indonesia.</p>',
                'itinerary' => [
                    ['day' => '1', 'time' => '02:00', 'activity' => 'Early pick-up from hotel'],
                    ['day' => '1', 'time' => '03:30', 'activity' => 'Arrival at Base camp and safety briefing'],
                    ['day' => '1', 'time' => '04:00', 'activity' => 'Start trekking up Mount Batur'],
                    ['day' => '1', 'time' => '06:00', 'activity' => 'Sunrise watching and breakfast on summit'],
                    ['day' => '1', 'time' => '08:00', 'activity' => 'Begin descent'],
                    ['day' => '1', 'time' => '10:00', 'activity' => 'Visit Natural Hot Springs'],
                    ['day' => '1', 'time' => '12:00', 'activity' => 'Coffee Plantation visit'],
                ],
                'whats_included' => ['Hotel Transfer', 'Trekking Guide', 'Flashlight', 'Breakfast', 'Hot Springs Entrance'],
                'whats_excluded' => ['Lunch', 'Tipping'],
                'badge' => 'Top Rated',
            ],
            [
                'destination_id' => Destination::where('slug', 'uluwatu')->first()->id,
                'title' => 'Uluwatu Temple & Kecak Dance',
                'slug' => 'uluwatu-temple-kecak-dance',
                'location' => 'Uluwatu',
                'duration' => '6 Hours',
                'price' => 45.00,
                'category' => 'Culture',
                'image' => 'https://images.unsplash.com/photo-1602491453631-e2a5ad90a131?q=80&w=1200',
                'short_description' => 'Visit the majestic cliff-top Uluwatu Temple and watch the mesmerizing Kecak Fire Dance.',
                'description' => '<p>Experience a magical evening taking in Bali\'s cultural heritage and sunset views.</p>',
                'itinerary' => [
                    ['day' => '1', 'time' => '15:30', 'activity' => 'Pick up from hotel'],
                    ['day' => '1', 'time' => '17:00', 'activity' => 'Explore Pura Luhur Uluwatu'],
                    ['day' => '1', 'time' => '18:00', 'activity' => 'Watch Kecak Fire Dance performance'],
                    ['day' => '1', 'time' => '19:30', 'activity' => 'Seafood Dinner at Jimbaran Bay (Optional)'],
                    ['day' => '1', 'time' => '21:00', 'activity' => 'Return to hotel'],
                ],
                'whats_included' => ['Private Transportation', 'Entrance Tickets', 'Kecak Dance Show Ticket'],
                'whats_excluded' => ['Dinner', 'Alcoholic Drinks'],
                'badge' => 'Popular',
            ],
        ];

        Package::truncate();
        foreach ($packages as $pkg) {
            Package::create($pkg);
        }

        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
    }
}
