<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Str;

class CampaignDonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Category exists
        $category = CampaignCategory::firstOrCreate(
            ['slug' => 'bencana-alam'],
            [
                'name' => 'Bencana Alam',
                'icon' => 'campaign-category/default.png',
                'is_active' => true,
            ]
        );

        // 2. Ensure Campaign exists
        $campaign = Campaign::firstOrCreate(
            ['slug' => 'bantu-korban-banjir'],
            [
                'category_id' => $category->id,
                'title' => 'Bantu Korban Banjir',
                'description' => 'Banjir bandang telah melanda daerah X. Mari bantu saudara kita yang membutuhkan.',
                'target_amount' => 100000000,
                'collected_amount' => 0, // Will be incremented by donations
                'status' => 'active',
                'thumbnail' => 'campaigns/flood-dummy.jpg',
                'start_date' => now(),
                'end_date' => now()->addDays(30),
                'is_emergency' => true,
                'is_priority' => true,
            ]
        );

        // 3. Create 3 Donations

        // Donation 1: Manual Transfer (Pending)
        Donation::create([
            'transaction_id' => 'INV-' . strtoupper(Str::random(10)),
            'campaign_id' => $campaign->id,
            'user_id' => null,
            'donor_name' => 'Hamba Allah',
            'donor_phone' => '081234567890',
            'amount' => 100000,
            'payment_method' => 'manual_transfer',
            'payment_channel' => 'BCA',
            'payment_code' => '1234567890',
            'payment_proof' => 'payment-proofs/dummy-proof.jpg',
            'status' => 'pending',
            'expired_at' => now()->addDay(),
        ]);

        // Donation 2: E-Wallet (Success)
        $donation2 = Donation::create([
            'transaction_id' => 'INV-' . strtoupper(Str::random(10)),
            'campaign_id' => $campaign->id,
            'user_id' => null,
            'donor_name' => 'Budi Santoso',
            'donor_phone' => '081298765432',
            'amount' => 50000,
            'payment_method' => 'e_wallet',
            'payment_channel' => 'Gopay',
            'payment_code' => 'https://gopay.co.id/payment/...',
            'payment_proof' => null, // Automated usually don't have proof
            'status' => 'success',
            'paid_at' => now()->subHours(2),
            'expired_at' => now()->addDay(),
        ]);
        // Increment collected amount for successful donation
        $campaign->increment('collected_amount', $donation2->amount);

        // Donation 3: Virtual Account (Pending)
        Donation::create([
            'transaction_id' => 'INV-' . strtoupper(Str::random(10)),
            'campaign_id' => $campaign->id,
            'user_id' => null,
            'donor_name' => 'Siti Aminah',
            'donor_phone' => '081211223344',
            'amount' => 250000,
            'payment_method' => 'virtual_account',
            'payment_channel' => 'BNI VA',
            'payment_code' => '9881234567890',
            'payment_proof' => null,
            'status' => 'pending',
            'expired_at' => now()->addDay(),
        ]);

        $this->command->info('3 Donations seeded successfully.');
    }
}
