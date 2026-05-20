@extends('layouts.app')

@section('section')
<div data-barba="container" data-barba-namespace="contact" class="pt-32 lg:pt-40" data-contact>

    <section class="container-x grid lg:grid-cols-12 gap-12">
        {{-- Left: heading + studio info --}}
        <div class="lg:col-span-5 lg:sticky lg:top-32 self-start">
            <p class="eyebrow" data-anim-scramble>{{ __('site.contact.eyebrow') }}</p>
            <h1 class="display mt-4 split-reveal" data-splitting>{{ __('site.contact.title') }}</h1>
            <p class="mt-8 max-w-md text-lg text-[var(--color-mute)]" data-anim-words>{{ __('site.contact.lead') }}</p>

            <dl class="mt-12 space-y-6 text-sm">
                <div>
                    <dt class="eyebrow">{{ __('site.contact.email_label') }}</dt>
                    <dd class="mt-2 text-lg">
                        <a href="mailto:{{ config('site.contact.email') }}" data-no-barba class="hover:opacity-60 transition-opacity">{{ config('site.contact.email') }}</a>
                    </dd>
                </div>
                <div>
                    <dt class="eyebrow">{{ __('site.contact.phone_label') }}</dt>
                    <dd class="mt-2 text-lg">
                        <a href="tel:{{ preg_replace('/\s/', '', config('site.contact.phone')) }}" data-no-barba class="hover:opacity-60 transition-opacity">{{ config('site.contact.phone_display') }}</a>
                    </dd>
                </div>
                <div>
                    <dt class="eyebrow">{{ __('site.contact.office') }}</dt>
                    <dd class="mt-2 text-lg leading-relaxed">{{ config('site.contact.address.'.app()->getLocale()) }}</dd>
                </div>
            </dl>
        </div>

        {{-- Right: form --}}
        <div class="lg:col-span-7">
            @if(session('contact_success'))
                <div class="mb-8 p-6 border hairline bg-[var(--color-soft)]" role="status">{{ session('contact_success') }}</div>
            @endif

            <form id="contact-form" method="POST" action="{{ route('contact.store') }}"
                  novalidate class="space-y-10" data-contact-form>
                @csrf

                {{-- Honeypot (hidden from real users) --}}
                <input type="text" name="website" tabindex="-1" autocomplete="off"
                       aria-hidden="true"
                       class="absolute -z-10 -end-[9999px] opacity-0 pointer-events-none" value="">

                <input type="hidden" name="recaptcha_token" data-recaptcha-token>

                <div class="field">
                    <input type="text" id="name" name="name" placeholder=" " required value="{{ old('name') }}" autocomplete="name">
                    <label for="name">{{ __('site.contact.fields.name') }}</label>
                    @error('name') <p class="text-xs text-red-700 mt-2">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <input type="email" id="email" name="email" placeholder=" " required value="{{ old('email') }}" autocomplete="email">
                    <label for="email">{{ __('site.contact.fields.email') }}</label>
                    @error('email') <p class="text-xs text-red-700 mt-2">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <input type="tel" id="phone" name="phone" placeholder=" " value="{{ old('phone') }}" autocomplete="tel">
                    <label for="phone">{{ __('site.contact.fields.phone') }}</label>
                    @error('phone') <p class="text-xs text-red-700 mt-2">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <textarea id="message" name="message" rows="5" placeholder=" " required>{{ old('message') }}</textarea>
                    <label for="message">{{ __('site.contact.fields.message') }}</label>
                    @error('message') <p class="text-xs text-red-700 mt-2">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="magnetic inline-flex items-center gap-3 rounded-full bg-[var(--color-ink)] text-[var(--color-paper)] px-8 py-4 text-sm uppercase tracking-wider font-semibold hover:bg-[var(--color-coal)] transition-colors"
                        data-contact-submit>
                    <span data-submit-label>{{ __('site.contact.submit') }}</span>
                    <span aria-hidden="true" class="rtl:rotate-180">→</span>
                </button>
            </form>
        </div>
    </section>

    {{-- Map --}}
    <section class="section">
        <div class="container-x">
            <div class="aspect-[16/7] overflow-hidden border hairline bg-[var(--color-soft)]" data-anim-mask>
                <iframe src="{{ config('site.contact.map_embed') }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full h-full grayscale contrast-105 hover:grayscale-0 transition-[filter] duration-700"
                        title="Studio location"></iframe>
            </div>
        </div>
    </section>

</div>
@endsection
