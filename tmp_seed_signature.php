<?php

use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageItinerary;
use App\Models\PackageInclusion;
use App\Models\PackageGallery;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

// Disable foreign key checks for truncation
Schema::disableForeignKeyConstraints();
Package::truncate();
PackageItinerary::truncate();
PackageInclusion::truncate();
PackageGallery::truncate();
Schema::enableForeignKeyConstraints();

$ubud = Destination::where('name', 'Ubud')->first();
if (!$ubud) {
    $ubud = Destination::create([
        'name' => 'Ubud',
        'slug' => 'ubud',
        'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1200',
        'short_description' => 'Heart of Bali',
        'description' => 'Ubud is the spiritual and artistic heart of Bali.'
    ]);
}

$package = Package::create([
    'destination_id' => $ubud->id,
    'title' => 'The Signature 14-Day Private Bali Journey',
    'slug' => Str::slug('The Signature 14-Day Private Bali Journey'),
    'duration' => '14 Days',
    'price' => 2450.00,
    'category' => 'Signature Collection',
    'image' => 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1200',
    'short_description' => 'A Seamless, Fully Private Experience Designed to Reveal the Many Worlds of Bali — from dramatic ocean cliffs to sacred temples and volcanic landscapes.',
    'description' => '<p>This journey is thoughtfully designed as a flowing narrative — beginning with the ocean’s embrace, moving through jungle sanctuaries and sacred temples, crossing dramatic island cliffs, and ascending into Bali’s volcanic highlands. Each chapter unfolds with intention, privacy, and seamless comfort, ensuring every moment feels curated rather than scheduled.</p><p>Fully private. Personally arranged. Crafted for timeless memories.</p>',
    'is_published' => true,
    'badge' => 'Best Seller',
]);

$itineraryData = [
    [
        'day' => 1,
        'time' => 'Arrival',
        'activity' => 'Arrival & Ocean Welcome (Kuta)',
        'description' => "<ul>
            <li><strong>Afternoon Arrival</strong> – VIP airport pickup & private transfer (30–45 mins).</li>
            <li>Hotel check-in & time to unwind from your long-haul journey.</li>
            <li><strong>5:30 PM</strong> – Private transfer to Jimbaran Beach.</li>
            <li><strong>6:00 PM</strong> – Complimentary romantic sunset dinner by the ocean.</li>
            <li><strong>8:00 PM</strong> – Return to hotel & early rest.</li>
        </ul>
        <p>Arrive in Bali with VIP airport pickup and private transfer. After time to unwind, your first evening begins with a complimentary romantic sunset dinner in Jimbaran — a soft ocean welcome under golden skies.</p>"
    ],
    [
        'day' => 2,
        'time' => '09:00 AM',
        'activity' => 'South Bali Cliffs & Sunset',
        'description' => "<ul>
            <li><strong>9:00 AM</strong> – Departure from hotel.</li>
            <li><strong>10:30 AM</strong> – Melasti Beach scenic walk & photo moments (60–90 mins).</li>
            <li><strong>12:30 PM</strong> – Cliffside ocean-view lunch.</li>
            <li><strong>3:30 PM</strong> – Uluwatu Temple visit & cultural explanation (60 mins).</li>
            <li><strong>5:30 PM</strong> – Sunset drink overlooking the Indian Ocean.</li>
            <li><strong>8:00 PM</strong> – Return to hotel & early rest.</li>
        </ul>
        <p>Explore the dramatic limestone cliffs of Melasti Beach before visiting Uluwatu Temple overlooking the Indian Ocean. The day concludes with a sunset drink suspended above the sea.</p>"
    ],
    [
        'day' => 3,
        'time' => '09:00 AM',
        'activity' => 'Journey to Ubud (Ocean to Jungle)',
        'description' => "• 9:00 AM – Check-out & countryside drive toward Ubud.\n• 10:30 AM – Tegalalang Rice Terrace exploration (60–90 mins).\n• 12:00 PM – Traditional coffee & spice tasting.\n• 2:00 PM – Scenic arrival & check-in to jungle boutique hotel.\n• Evening at leisure to enjoy pool & lush surroundings.\n\nJourney inland through countryside roads to Ubud. Walk through Tegalalang Rice Terraces and discover traditional coffee craftsmanship before arriving at your jungle retreat."
    ],
    [
        'day' => 4,
        'time' => '08:30 AM',
        'activity' => 'Sacred Waters & Hidden Nature',
        'description' => "• 8:30 AM – Departure to Tirta Empul water temple (60 mins visit).\n• 11:30 AM – Hidden jungle waterfall exploration.\n• 1:30 PM – Riverside lunch experience.\n• Afternoon at leisure to relax at your resort.\n\nVisit Tirta Empul’s sacred spring temple and continue to a hidden waterfall surrounded by lush jungle. The afternoon is reserved for leisure and serenity at your boutique stay."
    ],
    [
        'day' => 5,
        'time' => '09:00 AM',
        'activity' => 'Spiritual & Artistic Ubud',
        'description' => "• 9:00 AM – Private blessing ceremony with local priest.\n• 11:00 AM – Artisan village visit (silver or batik workshop).\n• 1:00 PM – Lunch & leisure time in Ubud town.\n• 4:00 PM – Couples spa treatment (2 hours).\n• Evening free for romantic dinner.\n\nExperience a private blessing ceremony followed by artisan village visits. Conclude with a couples spa ritual designed for deep relaxation and connection."
    ],
    [
        'day' => 6,
        'time' => '08:30 AM',
        'activity' => 'Culinary & Scenic Experience',
        'description' => "• 8:30 AM – Private Balinese cooking class (including market visit).\n• 1:30 PM – Afternoon at leisure.\n• 5:30 PM – Campuhan Ridge golden hour walk.\n• Evening intimate jungle dinner.\n\nParticipate in a private Balinese cooking class before enjoying a golden-hour walk along Campuhan Ridge. An intimate jungle dinner completes the day."
    ],
    [
        'day' => 7,
        'time' => '08:00 AM',
        'activity' => 'Island Escape to Nusa Penida',
        'description' => "• 8:00 AM – Transfer to Sanur harbor.\n• 9:30 AM – Fast boat to Nusa Penida.\n• 11:00 AM – Cliffside hotel check-in.\n• 5:30 PM – Dramatic sunset viewpoint experience.\n\nTransfer by fast boat to Nusa Penida. Check into your cliffside hotel and witness a dramatic sunset overlooking the vast ocean."
    ],
    [
        'day' => 8,
        'time' => '08:30 AM',
        'activity' => 'Iconic West Nusa Penida',
        'description' => "• 8:30 AM – Kelingking Beach viewpoint.\n• 10:30 AM – Broken Beach & Angel’s Billabong.\n• 1:00 PM – Lunch with ocean views.\n• 3:00 PM – Crystal Bay relaxation.\n• Evening free at leisure.\n\nDiscover Kelingking Beach, Broken Beach, and Angel’s Billabong — iconic coastal formations carved by time and tide"
    ],
    [
        'day' => 9,
        'time' => '08:00 AM',
        'activity' => 'Private Snorkeling Adventure',
        'description' => "• 8:00 AM – Private snorkeling boat (Manta Bay & coral reefs).\n• 12:00 PM – Return to hotel.\n• Afternoon free to relax by the pool.\n\nEmbark on a private snorkeling adventure to Manta Bay and surrounding coral reefs before enjoying a leisurely island afternoon"
    ],
    [
        'day' => 10,
        'time' => '08:30 AM',
        'activity' => 'East Bali Heritage (Karangasem)',
        'description' => "• 8:30 AM – Boat return to mainland.\n• 12:30 PM – Scenic drive to Karangasem.\n• 4:30 PM – Tirta Gangga Water Palace at golden hour.\n• Evening check-in to countryside boutique stay.\n\nReturn to mainland Bali and continue to Tirta Gangga Water Palace at golden hour, where royal gardens reflect Mount Agung’s silhouette."
    ],
    [
        'day' => 11,
        'time' => '06:00 AM',
        'activity' => 'Gate of Heaven Experience',
        'description' => "• 6:00 AM – Early visit to Lempuyang Temple (Gate of Heaven).\n• 10:00 AM – Scenic Mount Agung coffee stop.\n• Afternoon at leisure before mountain ascent next day.\n\nAn early visit to Lempuyang Temple offers the iconic Gate of Heaven framed by Mount Agung. The afternoon remains relaxed before ascending to the highlands."
    ],
    [
        'day' => 12,
        'time' => '09:00 AM',
        'activity' => 'Ascending to Kintamani',
        'description' => "• 9:00 AM – Scenic mountain drive toward Kintamani.\n• 11:30 AM – Volcano-view hotel check-in.\n• 5:30 PM – Sunset overlooking Mount Batur & Lake Batur.\n\nTravel scenic mountain roads to Kintamani. Check into your volcano-view hotel overlooking Mount Batur and Lake Batur."
    ],
    [
        'day' => 13,
        'time' => '04:30 AM',
        'activity' => 'Sunrise Volcano & Farewell',
        'description' => "• 4:30 AM – Sunrise jeep experience above the clouds.\n• 8:30 AM – Natural hot spring relaxation.\n• 1:00 PM – Transfer to Seminyak.\n• 7:00 PM – Elegant farewell fine dining experience.\n\nRise early for a sunrise jeep experience above the clouds, followed by natural hot springs. Later, transfer to Seminyak for an elegant farewell dinner."
    ],
    [
        'day' => 14,
        'time' => 'Departure',
        'activity' => 'Departure',
        'description' => "• Leisure morning in Seminyak.\n• Private airport transfer according to flight schedule.\n\nEnjoy a final relaxed morning before your private airport transfer."
    ]
];

foreach ($itineraryData as $data) {
    if ($data['day'] === 1) {
        // Special case for Day 1 as requested in User Prompt
    }
    $package->itineraries()->create($data);
}

$inclusions = [
    '13 nights in handpicked boutique accommodations.',
    'Private driver for the entire 14-day journey.',
    'All entrance fees & curated experiences.',
    'Fast boat transfers to/from Nusa Penida.',
    'Private snorkeling experience.',
    'Sunrise jeep tour at Mount Batur.',
    'Couples spa treatment & private cooking class.',
    'Complimentary romantic sunset dinner.',
    'On-trip concierge support.'
];

foreach ($inclusions as $content) {
    $package->inclusions()->create(['content' => $content]);
}

$galleryImages = [
    'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1200',
    'https://images.unsplash.com/photo-1559628233-100c798642d4?q=80&w=400',
    'https://images.unsplash.com/photo-1596773282216-95afcc7aaea4?q=80&w=400',
    'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?q=80&w=800',
    'https://images.unsplash.com/photo-1579782501061-0f7823f03b5f?q=80&w=400',
    'https://images.unsplash.com/photo-1620861514332-61dd83a9de06?q=80&w=400',
    'https://images.unsplash.com/photo-1530268729831-4b0b9e170218?q=80&w=400',
];

foreach ($galleryImages as $img) {
    $package->galleries()->create(['image' => $img]);
}
echo "Seeded successfully!";
