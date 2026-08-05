<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:120',
            'email'             => 'required|email|max:180',
            'message'           => 'required|string|max:2000',
            'recaptcha_token'   => 'required|string',
        ]);

        // Verify reCAPTCHA v3 token
        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $request->input('recaptcha_token'),
            'remoteip' => $request->ip(),
        ])->json();

        $score  = $recaptchaResponse['score'] ?? 0;
        $action = $recaptchaResponse['action'] ?? '';

        if (
            empty($recaptchaResponse['success'])
            || $score < 0.5
            || $action !== 'contact_submit'
        ) {
            Log::warning('reCAPTCHA failed', ['response' => $recaptchaResponse, 'ip' => $request->ip()]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Security check failed. Please try again.'], 422);
            }

            return back()->withErrors(['recaptcha' => 'Security check failed. Please try again.'])->withInput();
        }

        // Always save to DB first — mail is best-effort
        ContactInquiry::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'message' => $validated['message'],
        ]);

        // Send via ZeptoMail API
        try {
            $this->sendViaZeptoMail(
                $validated['name'],
                $validated['email'],
                $validated['message']
            );
        } catch (\Throwable $e) {
            Log::error('ZeptoMail send failed: ' . $e->getMessage());
        }

        // JSON response for AJAX submissions
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you, ' . $validated['name'] . '. Your request has been received — we will be in touch within 24 business hours.',
            ]);
        }

        return back()->with('success', 'Thank you, ' . $validated['name'] . '. Your request has been received — we will be in touch within 24 business hours.');
    }

    private function sendViaZeptoMail(string $name, string $email, string $message): void
    {
        $apiKey      = config('services.zeptomail.key');
        $fromAddress = config('services.zeptomail.from_address', 'info@hfsconsult.org');
        $fromName    = config('services.zeptomail.from_name', 'HFS Consult');
        $toAddress   = config('services.zeptomail.to_address', 'info@hfsconsult.org');

        $htmlBody = view('mail.consultation-request', [
            'senderName'    => $name,
            'senderEmail'   => $email,
            'senderMessage' => $message,
        ])->render();

        $textBody = "New consultation request from {$name} ({$email}):\n\n{$message}";

        Http::withHeaders([
            'Authorization' => 'Zoho-enczapikey ' . $apiKey,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ])->post('https://api.zeptomail.com/v1.1/email', [
            'from' => [
                'address' => $fromAddress,
                'name'    => $fromName,
            ],
            'reply_to' => [[
                'address' => $email,
                'name'    => $name,
            ]],
            'to' => [[
                'email_address' => [
                    'address' => $toAddress,
                    'name'    => 'HFS Consult',
                ],
            ]],
            'subject'    => 'New Consultation Request — ' . $name,
            'htmlbody'   => $htmlBody,
            'textbody'   => $textBody,
        ])->throw(); // throws on 4xx/5xx so the catch above handles it
    }
}
