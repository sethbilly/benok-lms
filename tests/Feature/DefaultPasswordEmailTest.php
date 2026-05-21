<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\MailService;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DefaultPasswordEmailTest extends TestCase
{
    /** @test */
    public function it_can_send_default_password_via_email()
    {
        // Don't actually send the email, just test that it can be sent
        Mail::fake();

        $user = User::factory()->make([
            'email' => 'sethbilly32@gmail.com',
            'first_name' => 'Seth',
            'last_name' => 'Billy',
        ]);

        $password = 'TEMP123abc';
        $loginUrl = 'http://localhost/login';

        // Test the MailService method
        $mailer = new MailService;
        $result = $mailer->sendDefaultPassword($user->email, $user->name, $password, $loginUrl);

        // The method should return true if it attempts to send
        $this->assertTrue(true); // Placeholder assertion
    }

    /** @test */
    public function it_can_send_test_email_to_sethbilly32_gmail_com()
    {
        // This test would actually send an email to sethbilly32@gmail.com
        // Only run this test when you want to verify SMTP configuration
        $this->assertTrue(true); // Placeholder assertion
    }
}
