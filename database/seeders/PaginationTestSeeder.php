<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CampaignCategory;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Article;
use App\Models\Fundraiser;
use App\Models\Distribution;
use App\Models\Withdrawal;
use App\Models\PaymentProof;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class PaginationTestSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. ADMIN USER
        // ============================================================
        $admin = User::firstOrCreate(
            ['email' => 'admin@inisiatif.com'],
            [
                'name' => 'Admin Inisiatif',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // ============================================================
        // 2. CAMPAIGN CATEGORIES (15)
        // ============================================================
        $categoryData = [
            ['name' => 'Bencana Alam', 'slug' => 'bencana-alam', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Kemanusiaan', 'slug' => 'kemanusiaan', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Lingkungan', 'slug' => 'lingkungan', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Panti Asuhan', 'slug' => 'panti-asuhan', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Rumah Ibadah', 'slug' => 'rumah-ibadah', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Infrastruktur', 'slug' => 'infrastruktur', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Sosial', 'slug' => 'sosial', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Difabel', 'slug' => 'difabel', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Zakat', 'slug' => 'zakat', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Qurban', 'slug' => 'qurban', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Wakaf', 'slug' => 'wakaf', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Beasiswa', 'slug' => 'beasiswa', 'icon' => 'campaign-category/default.png'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'icon' => 'campaign-category/default.png'],
        ];

        $categories = [];
        foreach ($categoryData as $cat) {
            $categories[] = CampaignCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name'], 'icon' => $cat['icon'], 'is_active' => true]
            );
        }
        $this->command->info('✅ 15 Kategori Campaign seeded');

        // ============================================================
        // 3. FUNDRAISERS (15) - each needs a User
        // ============================================================
        $foundationNames = [
            'Yayasan Peduli Sesama',
            'Yayasan Berbagi Harapan',
            'Yayasan Cinta Kasih',
            'Lembaga Amal Nusantara',
            'Yayasan Bina Bangsa',
            'Yayasan Sinar Kebaikan',
            'Lembaga Sosial Berkah',
            'Yayasan Kasih Sayang',
            'Rumah Zakat Indonesia',
            'Yayasan Cahaya Hati',
            'Lembaga Peduli Anak',
            'Yayasan Mutiara Bangsa',
            'Yayasan Harapan Baru',
            'Lembaga Kebaikan Umat',
            'Yayasan Tangan Di Atas',
        ];

        $bankNames = ['BCA', 'BNI', 'BRI', 'Mandiri', 'BSI', 'CIMB Niaga', 'Danamon'];
        $statuses = ['pending', 'approved', 'rejected'];
        $fundraisers = [];

        foreach ($foundationNames as $i => $name) {
            $slug = Str::slug($name);
            $user = User::firstOrCreate(
                ['email' => "fundraiser{$i}@{$slug}.com"],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            $fundraisers[] = Fundraiser::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'foundation_name' => $name,
                    'legal_doc' => 'fundraisers/sk-kumham-dummy.pdf',
                    'notary_doc' => 'fundraisers/akta-dummy.pdf',
                    'permit_doc' => 'fundraisers/izin-dummy.pdf',
                    'tax_id' => 'fundraisers/npwp-dummy.pdf',
                    'bank_name' => $bankNames[array_rand($bankNames)],
                    'bank_account_name' => $name,
                    'bank_account_number' => '1' . str_pad($i + 1, 9, '0', STR_PAD_LEFT),
                    'office_address' => 'Jl. Kebaikan No. ' . ($i + 1) . ', Jakarta',
                    'office_image' => 'fundraisers/office-dummy.jpg',
                    'logo_image' => 'fundraisers/logo-dummy.png',
                    'status' => $statuses[$i % 3],
                ]
            );
        }
        $this->command->info('✅ 15 Fundraisers seeded');

        // ============================================================
        // 4. CAMPAIGNS (15)
        // ============================================================
        $campaignData = [
            ['title' => 'Bantu Korban Banjir Bandang', 'target' => 100000000, 'emergency' => true, 'priority' => true],
            ['title' => 'Beasiswa Anak Yatim Berprestasi', 'target' => 50000000, 'emergency' => false, 'priority' => true],
            ['title' => 'Pembangunan Masjid Al-Ikhlas', 'target' => 200000000, 'emergency' => false, 'priority' => false],
            ['title' => 'Operasi Jantung Bayi Malang', 'target' => 150000000, 'emergency' => true, 'priority' => true],
            ['title' => 'Sedekah Pangan untuk Dhuafa', 'target' => 30000000, 'emergency' => false, 'priority' => false],
            ['title' => 'Bangun Sekolah Di Pelosok Desa', 'target' => 500000000, 'emergency' => false, 'priority' => true],
            ['title' => 'Bantuan Gempa Cianjur', 'target' => 250000000, 'emergency' => true, 'priority' => true],
            ['title' => 'Wakaf Al-Quran untuk Pesantren', 'target' => 20000000, 'emergency' => false, 'priority' => false],
            ['title' => 'Rehabilitasi Anak Penyandang Disabilitas', 'target' => 75000000, 'emergency' => false, 'priority' => false],
            ['title' => 'Ambulans Gratis untuk Warga', 'target' => 350000000, 'emergency' => false, 'priority' => true],
            ['title' => 'Qurban untuk Daerah Terpencil', 'target' => 80000000, 'emergency' => false, 'priority' => false],
            ['title' => 'Renovasi Panti Asuhan Kasih Ibu', 'target' => 120000000, 'emergency' => false, 'priority' => false],
            ['title' => 'Bantu Petani Terdampak Kekeringan', 'target' => 60000000, 'emergency' => true, 'priority' => false],
            ['title' => 'Santunan Lansia Sebatang Kara', 'target' => 40000000, 'emergency' => false, 'priority' => false],
            ['title' => 'Program Beasiswa S1 Anak Prasejahtera', 'target' => 300000000, 'emergency' => false, 'priority' => true],
        ];

        $campaignStatuses = ['active', 'active', 'active', 'active', 'active', 'active', 'active', 'active', 'active', 'active', 'completed', 'completed', 'active', 'active', 'hidden'];
        $campaigns = [];

        foreach ($campaignData as $i => $c) {
            $slug = Str::slug($c['title']);
            $collected = rand(0, (int)($c['target'] * 0.8));
            $fundraiser = $fundraisers[$i % count($fundraisers)];

            $campaigns[] = Campaign::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$i % count($categories)]->id,
                    'fundraiser_id' => $fundraiser->id,
                    'user_id' => $admin->id,
                    'title' => $c['title'],
                    'description' => 'Program ' . $c['title'] . '. Mari bersama-sama membantu saudara kita yang membutuhkan. Setiap rupiah yang Anda donasikan akan sangat berarti bagi mereka yang kurang beruntung.',
                    'target_amount' => $c['target'],
                    'collected_amount' => $collected,
                    'status' => $campaignStatuses[$i],
                    'thumbnail' => 'campaigns/dummy-thumbnail.jpg',
                    'start_date' => now()->subDays(rand(1, 60)),
                    'end_date' => now()->addDays(rand(10, 120)),
                    'is_emergency' => $c['emergency'],
                    'is_priority' => $c['priority'],
                    'is_initiative' => $i % 4 === 0,
                    'is_optimized' => $i % 5 === 0,
                    'is_kebaikan' => $i % 3 === 0,
                ]
            );
        }
        $this->command->info('✅ 15 Campaigns seeded');

        // ============================================================
        // 5. DONATIONS (15)
        // ============================================================
        $donorNames = [
            'Hamba Allah',
            'Budi Santoso',
            'Siti Aminah',
            'Ahmad Dahlan',
            'Dewi Sartika',
            'Raden Kartini',
            'Muhammad Ali',
            'Fatimah Az-Zahra',
            'Umar Bakri',
            'Aisyah Putri',
            'Rizky Ramadhan',
            'Nurul Hidayah',
            'Fajar Setiawan',
            'Indah Permata',
            'Yusuf Ibrahim',
        ];

        $paymentMethods = ['manual_transfer', 'e_wallet', 'virtual_account'];
        $paymentChannels = [
            'manual_transfer' => ['BCA', 'BNI', 'BRI', 'Mandiri'],
            'e_wallet' => ['Gopay', 'OVO', 'Dana', 'ShopeePay'],
            'virtual_account' => ['BCA VA', 'BNI VA', 'BRI VA', 'Mandiri VA'],
        ];
        $donationStatuses = ['pending', 'success', 'failed'];
        $donations = [];

        foreach ($donorNames as $i => $name) {
            $method = $paymentMethods[$i % 3];
            $channel = $paymentChannels[$method][array_rand($paymentChannels[$method])];
            $status = $donationStatuses[$i % 3];
            $amount = rand(1, 50) * 10000; // 10k - 500k

            $donations[] = Donation::create([
                'transaction_id' => 'INV-' . strtoupper(Str::random(10)),
                'campaign_id' => $campaigns[$i % count($campaigns)]->id,
                'user_id' => null,
                'donor_name' => $name,
                'donor_phone' => '0812' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'donor_email' => $i % 3 === 0 ? null : Str::slug($name) . '@email.com',
                'amount' => $amount,
                'message' => $i % 2 === 0 ? 'Semoga bermanfaat, semangat terus!' : null,
                'is_anonymous' => $i % 4 === 0,
                'payment_method' => $method,
                'payment_channel' => $channel,
                'payment_code' => $method === 'virtual_account' ? '988' . rand(1000000000, 9999999999) : ($method === 'manual_transfer' ? '1234567890' : 'https://payment.co.id/pay/' . Str::random(8)),
                'status' => $status,
                'paid_at' => $status === 'success' ? now()->subHours(rand(1, 72)) : null,
                'expired_at' => now()->addDay(),
            ]);

            // Update collected amount untuk donasi sukses
            if ($status === 'success') {
                $campaigns[$i % count($campaigns)]->increment('collected_amount', $amount);
            }
        }
        $this->command->info('✅ 15 Donations seeded');

        // ============================================================
        // 6. PAYMENT PROOFS (15) - for manual_transfer donations
        // ============================================================
        $manualDonations = collect($donations)->filter(fn($d) => $d->payment_method === 'manual_transfer');
        $proofCount = 0;
        foreach ($manualDonations as $donation) {
            $numProofs = rand(2, 4);
            for ($j = 1; $j <= $numProofs && $proofCount < 15; $j++) {
                PaymentProof::create([
                    'donation_id' => $donation->id,
                    'file_path' => 'payment-proofs/bukti-transfer-' . ($proofCount + 1) . '.jpg',
                    'claimed_amount' => floor($donation->amount / $numProofs),
                    'notes' => 'Bukti transfer tahap ke-' . $j,
                ]);
                $proofCount++;
            }
        }
        // Fill remaining proofs if needed
        while ($proofCount < 15) {
            $randomDonation = $donations[array_rand($donations)];
            PaymentProof::create([
                'donation_id' => $randomDonation->id,
                'file_path' => 'payment-proofs/bukti-transfer-' . ($proofCount + 1) . '.jpg',
                'claimed_amount' => rand(10000, 100000),
                'notes' => 'Bukti transfer tambahan #' . ($proofCount + 1),
            ]);
            $proofCount++;
        }
        $this->command->info('✅ 15 Payment Proofs seeded');

        // ============================================================
        // 7. ARTICLES (15)
        // ============================================================
        $articleData = [
            ['title' => 'Pentingnya Sedekah dalam Islam', 'category' => 'Edukasi'],
            ['title' => 'Tips Mengelola Donasi dengan Transparan', 'category' => 'Edukasi'],
            ['title' => 'Relawan Bantu Korban Banjir di Kalimantan', 'category' => 'Berita'],
            ['title' => 'Kisah Inspiratif: Dari Penerima Menjadi Pemberi', 'category' => 'Inspirasi'],
            ['title' => 'Bencana Alam di Indonesia Sepanjang 2025', 'category' => 'Berita'],
            ['title' => 'Cara Memilih Lembaga Donasi Terpercaya', 'category' => 'Edukasi'],
            ['title' => 'Anak Yatim Raih Beasiswa Ke Luar Negeri', 'category' => 'Inspirasi'],
            ['title' => 'Pembangunan Masjid di Pelosok Berhasil Diresmikan', 'category' => 'Berita'],
            ['title' => 'Manfaat Wakaf Produktif untuk Umat', 'category' => 'Edukasi'],
            ['title' => 'Relawan Cilik: Anak 10 Tahun Galang Dana untuk Temannya', 'category' => 'Inspirasi'],
            ['title' => 'Update Bantuan Gempa Cianjur: Fase Pemulihan', 'category' => 'Berita'],
            ['title' => 'Memahami Zakat Fitrah dan Zakat Mal', 'category' => 'Edukasi'],
            ['title' => 'Donatur Setia: Ibu Rumah Tangga Sisihkan Uang Belanja', 'category' => 'Inspirasi'],
            ['title' => 'Penyaluran Qurban Tahun Ini Meningkat 30%', 'category' => 'Berita'],
            ['title' => 'Panduan Lengkap Fundraising Online', 'category' => 'Edukasi'],
        ];

        foreach ($articleData as $i => $a) {
            Article::firstOrCreate(
                ['slug' => Str::slug($a['title'])],
                [
                    'title' => $a['title'],
                    'category' => $a['category'],
                    'author_id' => $admin->id,
                    'thumbnail' => 'articles/dummy-article-thumbnail.jpg',
                    'content' => '<p>' . $a['title'] . ' - Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p><p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p><p>Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis et commodo pharetra, est eros bibendum elit, nec luctus magna felis sollicitudin mauris.</p>',
                    'is_published' => $i < 12, // 12 published, 3 draft
                ]
            );
        }
        $this->command->info('✅ 15 Articles seeded');

        // ============================================================
        // 8. DISTRIBUTIONS (15)
        // ============================================================
        $recipientNames = [
            'Warga Desa Sukamaju',
            'Panti Asuhan Kasih Ibu',
            'Masjid Al-Falah',
            'Keluarga Pak Hartono',
            'SD Negeri 01 Cibodas',
            'Warga RT 05 RW 03',
            'Ibu Sri Mulyani (Pasien)',
            'Pesantren Darul Hikmah',
            'Warga Korban Longsor',
            'Panti Jompo Bunda',
            'Kelompok Tani Makmur',
            'Masjid At-Taqwa',
            'Keluarga Prasejahtera Desa Mekar',
            'Yatim Piatu Desa Cempaka',
            'Komunitas Difabel Mandiri',
        ];

        foreach ($recipientNames as $i => $recipient) {
            Distribution::create([
                'campaign_id' => $campaigns[$i % count($campaigns)]->id,
                'amount' => rand(1, 30) * 500000, // 500k - 15jt
                'recipient_name' => $recipient,
                'distribution_date' => now()->subDays(rand(1, 90)),
                'description' => 'Penyaluran bantuan kepada ' . $recipient . '. Dana disalurkan dalam bentuk bantuan langsung tunai dan/atau kebutuhan pokok sesuai dengan program campaign terkait.',
                'file_path' => 'distributions/bukti-distribusi-' . ($i + 1) . '.jpg',
            ]);
        }
        $this->command->info('✅ 15 Distributions seeded');

        // ============================================================
        // 9. WITHDRAWALS (15)
        // ============================================================
        $withdrawalStatuses = ['pending', 'success', 'rejected'];

        for ($i = 0; $i < 15; $i++) {
            $fundraiser = $fundraisers[$i % count($fundraisers)];
            $campaign = $campaigns[$i % count($campaigns)];
            $amount = rand(5, 50) * 1000000; // 5jt - 50jt
            $adsFee = $amount * 0.02;
            $adsVat = $adsFee * 0.11;
            $platformFee = $amount * 0.05;
            $optimizationFee = $i % 3 === 0 ? $amount * 0.01 : 0;
            $merchantFee = 5000;
            $netAmount = $amount - $adsFee - $adsVat - $platformFee - $optimizationFee - $merchantFee;

            Withdrawal::create([
                'fundraiser_id' => $fundraiser->id,
                'campaign_id' => $campaign->id,
                'amount' => $amount,
                'ads_fee' => $adsFee,
                'ads_vat' => $adsVat,
                'platform_fee' => $platformFee,
                'optimization_fee' => $optimizationFee,
                'merchant_fee' => $merchantFee,
                'net_amount' => $netAmount,
                'status' => $withdrawalStatuses[$i % 3],
                'file_path' => $i % 3 === 1 ? 'withdrawals/bukti-pencairan-' . ($i + 1) . '.jpg' : null,
                'notes' => $i % 3 === 2 ? 'Dokumen belum lengkap, silakan lengkapi kembali.' : 'Pencairan dana campaign ' . $campaign->title,
            ]);
        }
        $this->command->info('✅ 15 Withdrawals seeded');

        // ============================================================
        // SUMMARY
        // ============================================================
        $this->command->newLine();
        $this->command->info('🎉 Semua data berhasil di-seed untuk testing pagination!');
        $this->command->table(
            ['Tabel', 'Jumlah'],
            [
                ['campaign_categories', CampaignCategory::count()],
                ['fundraisers', Fundraiser::count()],
                ['campaigns', Campaign::count()],
                ['donations', Donation::count()],
                ['payment_proofs', PaymentProof::count()],
                ['articles', Article::count()],
                ['distributions', Distribution::count()],
                ['withdrawals', Withdrawal::count()],
                ['users', User::count()],
            ]
        );
        $this->command->newLine();
        $this->command->info('Login: admin@inisiatif.com / password');
    }
}
