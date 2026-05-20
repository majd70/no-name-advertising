<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactSubmissionReceived;
use App\Models\ContactSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Handle a contact-form submission.
     *
     * Honors:
     *   - Honeypot field `website` (must be empty)
     *   - reCAPTCHA v3 token (verified in StoreContactRequest if enabled)
     *   - Rate limiter middleware applied in routes/web.php
     *
     * Responds with:
     *   - JSON when X-Requested-With or Accept: application/json (used by the
     *     fetch() call from the animated submit button)
     *   - Otherwise: redirect back with flash success.
     */
    public function store(StoreContactRequest $request): RedirectResponse|JsonResponse
    {
        // Honeypot — silently succeed for bots (no DB write, no mail).
        if ($request->filled('website')) {
            return $this->ok($request, 'Message received.');
        }

        $submission = ContactSubmission::create([
            'name'       => $request->string('name'),
            'email'      => $request->string('email'),
            'phone'      => $request->string('phone'),
            'message'    => $request->string('message'),
            'locale'     => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        try {
            Mail::to(config('site.contact.email'))
                ->send(new ContactSubmissionReceived($submission));
        } catch (\Throwable $e) {
            report($e); // log but never break the user flow
        }

        return $this->ok($request, __('site.contact.success'));
    }

    private function ok(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->back()->with('contact_success', $message);
    }
}
