<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhacenterService
{
    protected $deviceId;
    protected $baseUrl = 'https://app.whacenter.com/api/send';

    public function __construct()
    {
        $this->deviceId = config('services.whacenter.device_id');
    }

    public function sendMessage($to, $message)
    {
        if (!$this->deviceId) {
            Log::warning('Whacenter Device ID not configured.');
            return false;
        }

        try {
            $response = Http::get($this->baseUrl, [
                'device_id' => $this->deviceId,
                'number' => $to,
                'message' => $message,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Whacenter Error: ' . $e->getMessage());
            return false;
        }
    }
}
