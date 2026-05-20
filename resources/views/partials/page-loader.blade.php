<div class="page-loader" id="page-loader" aria-hidden="true">
    <div class="text-center select-none">
        <div class="font-display font-extrabold text-6xl tracking-tighter overflow-hidden">
            <span class="inline-block opacity-0 translate-y-full" data-loader-letter>{{ config('site.brand.short') }}<span aria-hidden="true">.</span></span>
        </div>
        <div class="mt-4 text-xs tracking-[0.2em] uppercase text-white/60" data-loader-sub>{{ config('site.brand.tagline.'.app()->getLocale()) }}</div>
    </div>
</div>
