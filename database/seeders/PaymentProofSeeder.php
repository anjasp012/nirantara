<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donation;
use App\Models\PaymentProof;

class PaymentProofSeeder extends Seeder
{
    public function run(): void
    {
        $donations = Donation::where('payment_method', 'manual_transfer')->get();

        if ($donations->isEmpty()) {
            return;
        }

        foreach ($donations as $donation) {
            // Clear existing proofs for these donations if any
            $donation->paymentProofs()->delete();

            // Add 2-4 proofs per donation to satisfy user's "2 3 4" request
            $count = rand(2, 4);
            $baseAmountPerProof = floor($donation->amount / $count);

            for ($i = 1; $i <= $count; $i++) {
                PaymentProof::create([
                    'donation_id' => $donation->id,
                    'file_path' => 'payment-proofs/sample-' . $i . '.jpg', // Path dummy
                    'claimed_amount' => $baseAmountPerProof + ($i == $count ? $donation->amount % $count : 0),
                    'notes' => "Transfer tahap ke-$i (Dummy Data)",
                ]);
            }
        }
    }
}
