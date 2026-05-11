<?php

namespace App\Services;

use App\Mail\DefaultPasswordMail;
use App\Mail\LoginOtpMail;
use App\Services\Sms\MnotifySmsService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailService
{
    /**
     * Send a generated default password to a newly approved/created user.
     */
    public function sendDefaultPassword(string $email, string $name, string $password, string $loginUrl): bool
    {
        try {
            Mail::to($email, $name)->send(new DefaultPasswordMail(
                name: $name,
                email: $email,
                password: $password,
                loginUrl: $loginUrl,
            ));

            return true;
        } catch (\Throwable $e) {
            Log::error('Default password mail failed: '.$e->getMessage(), ['to' => $email]);

            return false;
        }
    }
    
    /**
     * Send a generated default password to a newly approved/created user via SMS.
     */
    public function sendDefaultPasswordSms(string $name, string $password, string $phoneNumber): bool
    {
        try {
            $smsService = new MnotifySmsService();
            $result = $smsService->sendDefaultPassword($name, $password, $phoneNumber);
            
            return $result['success'] ?? false;
        } catch (\Throwable $e) {
            Log::error('Default password SMS failed: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Send a one-time password to a user attempting to log in.
     */
    // public function sendLoginOtp(string $email, string $name, string $otp, int $expiresInMinutes, ?string $phoneNumber = null): bool
    // {
    //     // Send email OTP
    //     try {
    //         Mail::to($email, $name)->send(new LoginOtpMail(
    //             name: $name,
    //             otp: $otp,
    //             expiresInMinutes: $expiresInMinutes,
    //         ));
    //     } catch (\Throwable $e) {
    //         Log::error('Login OTP mail failed: '.$e->getMessage(), ['to' => $email]);
    //     }

    //     // Send SMS OTP if phone number is provided
    //     if ($phoneNumber) {
    //         try {
    //             $smsService = new MnotifySmsService();
    //             $result = $smsService->sendOtp($phoneNumber, $otp, $expiresInMinutes);
                
    //             if (!$result['success']) {
    //                 Log::error('Login OTP SMS failed: ' . ($result['error'] ?? 'Unknown error'), [
    //                     'to' => $phoneNumber,
    //                 ]);
    //                 return false;
    //             }
                
    //             return true;
    //         } catch (\Throwable $e) {
    //             Log::error('Login OTP SMS exception: '.$e->getMessage(), [
    //                 'to' => $phoneNumber,
    //             ]);
    //             return false;
    //         }
    //     }

    //     return true;
    // }

    /**
     * Send a generated default password to a newly approved/created user via SMS.
     */
    // public function sendDefaultPasswordSms(string $name, string $password, string $phoneNumber): bool
    // {
    //     try {
    //         $smsService = new MnotifySmsService();
    //         $message = "Hello {$name}, your temporary password is: {$password}. Please login and change your password.";
    //         $result = $smsService->sendSms($phoneNumber, $message);
            
    //         return $result['success'] ?? false;
    //     } catch (\Throwable $e) {
    //         Log::error('Default password SMS failed: '.$e->getMessage());
    //         return false;
    //     }
    // }
    
    /**
     * Send a one-time password to a user attempting to log in.
     */
    // public function sendLoginOtp(string $email, string $name, string $otp, int $expiresInMinutes, ?string $phoneNumber = null): bool
    // {
    //     // Send email OTP
    //     try {
    //         Mail::to($email, $name)->send(new LoginOtpMail(
    //             name: $name,
    //             otp: $otp,
    //             expiresInMinutes: $expiresInMinutes,
    //         ));
    //     } catch (\Throwable $e) {
    //         Log::error('Login OTP mail failed: '.$e->getMessage(), ['to' => $email]);
    //     }

    //     // Send SMS OTP if phone number is provided
    //     if ($phoneNumber) {
    //         try {
    //             $smsService = new MnotifySmsService();
    //             $result = $smsService->sendOtp($phoneNumber, $otp, $expiresInMinutes);
                
    //             if (!$result['success']) {
    //                 Log::error('Login OTP SMS failed: ' . ($result['error'] ?? 'Unknown error'), [
    //                     'to' => $phoneNumber,
    //                 ]);
    //                 return false;
    //             }
                
    //             return true;
    //         } catch (\Throwable $e) {
    //             Log::error('Login OTP SMS exception: '.$e->getMessage(), [
    //                 'to' => $phoneNumber,
    //             ]);
    //             return false;
    //         }
    //     }

    //     return true;
    // }

    /**
     * Send a one-time password to a user attempting to log in.
     */
    public function sendLoginOtp(string $email, string $name, string $otp, int $expiresInMinutes, ?string $phoneNumber = null): bool
    {
        // Send email OTP
        try {
            Mail::to($email, $name)->send(new LoginOtpMail(
                name: $name,
                otp: $otp,
                expiresInMinutes: $expiresInMinutes,
            ));
        } catch (\Throwable $e) {
            Log::error('Login OTP mail failed: '.$e->getMessage(), ['to' => $email]);
        }

        // Send SMS OTP if phone number is provided
        if ($phoneNumber) {
            Log::debug('Sending OTP via SMS', [
                'to' => $phoneNumber,
                'user' => $name,
                'email' => $email,
            ]);
            
            try {
                $smsService = new MnotifySmsService();
                $result = $smsService->sendOtp($phoneNumber, $otp, $expiresInMinutes);
                
                if (!$result['success']) {
                    Log::error('Login OTP SMS failed: ' . ($result['error'] ?? 'Unknown error'), [
                        'to' => $phoneNumber,
                        'user' => $name
                    ]);
                    return false;
                }
                
                Log::debug('Login OTP SMS sent successfully', [
                    'to' => $phoneNumber,
                    'user' => $name,
                    'result' => $result,
                ]);
                
                return true;
            } catch (\Throwable $e) {
                Log::error('Login OTP SMS exception: '.$e->getMessage(), [
                    'to' => $phoneNumber,
                    'user' => $name
                ]);
                return false;
            }
        }

        return true;
    }
}
