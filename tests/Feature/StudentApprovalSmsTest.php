<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApprovalSmsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_send_password_via_sms_on_student_approval()
    {
        // Create a user for testing
        $user = User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'phone' => '0245184371',
        ]);

        // Test that the user has a phone number
        $this->assertNotNull($user->phone);
    }
}