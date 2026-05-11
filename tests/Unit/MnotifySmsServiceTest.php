<?php

namespace Tests\Unit;

use App\Services\Sms\MnotifySmsService;
use Tests\TestCase;

class MnotifySmsServiceTest extends TestCase
{
    /** @test */
    public function it_can_format_phone_numbers_correctly()
    {
        $service = new MnotifySmsService();
        
        // Test Ghanaian phone number formatting
        $this->assertEquals('+233245184371', $service->formatPhoneNumber('0245184371'));
        $this->assertEquals('+233245184371', $service->formatPhoneNumber('245184371'));
        $this->assertEquals('+233245184371', $service->formatPhoneNumber('+233245184371'));
    }
}