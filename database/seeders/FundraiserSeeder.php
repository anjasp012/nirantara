<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Fundraiser;

class FundraiserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a user for fundraiser
        $user = User::create([
            'name' => 'Yayasan Peduli Sesama',
            'email' => 'fundraiser@peduli.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Create fundraiser with pending status
        Fundraiser::create([
            'user_id' => $user->id,
            'foundation_name' => 'Yayasan Peduli Sesama',
            'legal_doc' => 'fundraisers/sk-kumham-dummy.pdf',
            'notary_doc' => 'fundraisers/akta-dummy.pdf',
            'tax_id' => 'fundraisers/npwp-dummy.pdf',
            'bank_name' => 'BCA',
            'bank_account_name' => 'Yayasan Peduli Sesama',
            'bank_account_number' => '1234567890',
            'office_address' => 'Jl. Kebaikan No. 123, Jakarta Selatan',
            'office_image' => 'fundraisers/office-dummy.jpg',
            'logo_image' => 'fundraisers/logo-dummy.png',
            'status' => 'pending',
        ]);

        // Create another approved fundraiser
        $user2 = User::create([
            'name' => 'Yayasan Berbagi Harapan',
            'email' => 'fundraiser@harapan.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        Fundraiser::create([
            'user_id' => $user2->id,
            'foundation_name' => 'Yayasan Berbagi Harapan',
            'legal_doc' => 'fundraisers/sk-kumham-dummy2.pdf',
            'notary_doc' => 'fundraisers/akta-dummy2.pdf',
            'tax_id' => 'fundraisers/npwp-dummy2.pdf',
            'bank_name' => 'Mandiri',
            'bank_account_name' => 'Yayasan Berbagi Harapan',
            'bank_account_number' => '0987654321',
            'office_address' => 'Jl. Berbagi No. 456, Bandung',
            'office_image' => 'fundraisers/office-dummy2.jpg',
            'logo_image' => 'fundraisers/logo-dummy2.png',
            'status' => 'approved',
        ]);

        $this->command->info('Fundraisers seeded successfully.');
    }
}
