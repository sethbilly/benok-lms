<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MnotifySmsService
{
    private string $apiKey;

    private string $senderId;

    private string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.mnotify.api_key');
        $this->senderId = config('services.mnotify.sender_id');
        $this->apiUrl = config('services.mnotify.api_url');
    }

    /**
     * Send an SMS message
     *
     * @param  string  $to  The recipient's phone number
     * @param  string  $message  The message content
     * @return array The response from the API
     */
    public function sendSms(string $to, string $message): array
    {
        try {
            // Format the phone number (remove any non-numeric characters and ensure it starts with country code)
            $to = $this->formatPhoneNumber($to);

            Log::debug('mNotify SMS Request', [
                'to' => $to,
                'sender' => $this->senderId,
                'message' => $message,
                'api_url' => $this->apiUrl,
            ]);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl.$this->apiKey, [
                'sender' => $this->senderId,
                'recipient' => ["{$to}"],
                'message' => $message,
                'is_schedule' => false,
                'schedule_date' => '',
            ]);

            Log::debug('mNotify SMS Response', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body' => $response->body(),
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::error('mNotify SMS sending failed', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'error' => 'Failed to send SMS: '.$response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('mNotify SMS exception: '.$e->getMessage(), [
                'to' => $to,
                'message' => $message,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send a default password via SMS
     *
     * @param  string  $name  The user's name
     * @param  string  $password  The temporary password
     * @param  string  $phoneNumber  The recipient's phone number
     * @return array The response from the API
     */
    public function sendDefaultPassword(string $name, string $password, string $phoneNumber): array
    {
        $message = "Hello {$name}, your temporary password is: {$password}. Please login and change your password.";

        return $this->sendSms($phoneNumber, $message);
    }

    /**
     * Send OTP via SMS
     *
     * @param  string  $to  The recipient's phone number
     * @param  string  $otp  The OTP code
     * @param  int  $expiresInMinutes  The expiration time in minutes
     * @return array The response from the API
     */
    public function sendOtp(string $to, string $otp, int $expiresInMinutes): array
    {
        $message = "Your LMS login verification code is: {$otp}. This code expires in {$expiresInMinutes} minutes.";

        return $this->sendSms($to, $message);
    }

    /**
     * Format phone number to ensure it's in the correct format for mNotify
     *
     * @param  string  $number  The phone number to format
     * @return string The formatted phone number
     */
    public function formatPhoneNumber(string $number): string
    {
        // Remove all non-numeric characters
        $number = preg_replace('/[^0-9]/', '', $number);

        // If it starts with 0, replace with country code (assuming Ghana +233)
        if (str_starts_with($number, '0')) {
            $number = '233'.substr($number, 1);
        }

        // If it doesn't start with + or country code, assume it's missing +233
        if (! str_starts_with($number, '233') && ! str_starts_with($number, '+')) {
            $number = '233'.$number;
        }

        // Ensure it starts with +
        if (! str_starts_with($number, '+')) {
            $number = '+'.$number;
        }

        return $number;
    }
}
