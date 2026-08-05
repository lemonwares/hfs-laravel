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
            'name'           => 'required|string|max:120',
            'email'          => 'required|email|max:180',
            'message'        => 'required|string|max:2000',
            'website'        => 'nullable|string|max:200', // honeypot — must stay empty
            'form_loaded_at' => 'required|integer',
        ]);

        // Honeypot: bots often fill every field; humans never see this one
        if (filled($validated['website'] ?? null)) {
            Log::warning('Contact honeypot tripped', ['ip' => $request->ip()]);

            return $this->botRejectedResponse($request, $validated['name'] ?? 'there');
        }

        // Timing: reject instant (bot) or stale submissions
        $elapsed = time() - (int) $validated['form_loaded_at'];
        if ($elapsed < 3 || $elapsed > 3600) {
            Log::warning('Contact timing check failed', [
                'elapsed' => $elapsed,
                'ip'      => $request->ip(),
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please take a moment to complete the form, then try again.',
                ], 422);
            }

            return back()->withErrors([
                'message' => 'Please take a moment to complete the form, then try again.',
            ])->withInput();
        }

        ContactInquiry::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'message' => $validated['message'],
        ]);

        try {
            $this->sendViaZeptoMail(
                $validated['name'],
                $validated['email'],
                $validated['message']
            );
        } catch (\Throwable $e) {
            Log::error('ZeptoMail send failed: ' . $e->getMessage());
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you, ' . $validated['name'] . '. Your request has been received — we will be in touch within 24 business hours.',
            ]);
        }

        return back()->with('success', 'Thank you, ' . $validated['name'] . '. Your request has been received — we will be in touch within 24 business hours.');
    }

    /**
     * Fake a success response so bots think the spam went through.
     */
    private function botRejectedResponse(Request $request, string $name)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you, ' . $name . '. Your request has been received — we will be in touch within 24 business hours.',
            ]);
        }

        return back()->with('success', 'Thank you, ' . $name . '. Your request has been received — we will be in touch within 24 business hours.');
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
        ])->throw();
    }
}
