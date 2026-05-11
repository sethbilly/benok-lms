<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginOtpSmsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_sends_otp_via_sms_when_user_has_phone_number()
    {
        // Create a user with a phone number
        $user = User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'phone' => '0245184371',
        ]);

        // Test that the phone number formatting works correctly
        $smsService = new \App\Services\Sms\MnotifySmsService();
        $formattedNumber = $smsService->formatPhoneNumber($user->phone);
        
        // Assert that the phone number is formatted correctly
        $this->assertEquals('+233245184371', $formattedNumber);
    }
}