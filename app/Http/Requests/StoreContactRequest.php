<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Validator;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email:rfc,dns', 'max:180'],
            'phone'   => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],

            // Honeypot — must be empty. Bots fill it.
            'website' => ['nullable', 'max:0'],

            // reCAPTCHA token from the client; verified in withValidator() below.
            'recaptcha_token' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => __('site.contact.errors.name_required'),
            'email.required'   => __('site.contact.errors.email_required'),
            'email.email'      => __('site.contact.errors.email_invalid'),
            'message.required' => __('site.contact.errors.message_required'),
            'message.min'      => __('site.contact.errors.message_short'),
        ];
    }

    /**
     * Verify reCAPTCHA v3 token against Google when a secret key is configured.
     * In local dev (no key set) verification is skipped.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if (! config('site.recaptcha.enabled')) {
                return; // no key configured — skip silently
            }

            $token = (string) $this->input('recaptcha_token');
            if ($token === '') {
                $v->errors()->add('recaptcha_token', __('site.contact.errors.recaptcha'));
                return;
            }

            try {
                $response = Http::asForm()
                    ->timeout(5)
                    ->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret'   => config('site.recaptcha.secret_key'),
                        'response' => $token,
                        'remoteip' => $this->ip(),
                    ])
                    ->json();

                $score = $response['score'] ?? 0;
                $ok    = ($response['success'] ?? false) && $score >= config('site.recaptcha.threshold');

                if (! $ok) {
                    $v->errors()->add('recaptcha_token', __('site.contact.errors.recaptcha'));
                }
            } catch (\Throwable $e) {
                report($e);
                // Don't block on transient Google outages in production — log only.
            }
        });
    }
}
