/**
 * Contact section:
 *  - Title chars reveal
 *  - Form fields fade-in sequentially
 *  - Map mask reveal on scroll
 *  - Submit handler: validates client-side, requests reCAPTCHA token, posts
 *    via fetch, morphs the button to success state.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function init(container) {
    const root = container || document;

    const ctx = gsap.context(() => {
        const chars = root.querySelectorAll('h1 .char');
        if (chars.length) {
            gsap.set(chars, { yPercent: 110, opacity: 0 });
            gsap.to(chars, { yPercent: 0, opacity: 1, duration: 0.9, ease: 'expo.out', stagger: 0.02 });
        }

        gsap.from(root.querySelectorAll('.field'), {
            y: 30, autoAlpha: 0, duration: 0.7, ease: 'power3.out', stagger: 0.1, delay: 0.2,
        });

        gsap.utils.toArray('[data-anim-mask]', root).forEach((wrap) => {
            gsap.fromTo(wrap,
                { clipPath: 'inset(0 0 100% 0)' },
                {
                    clipPath: 'inset(0 0 0% 0)',
                    duration: 1.2,
                    ease: 'expo.out',
                    scrollTrigger: { trigger: wrap, start: 'top 85%' },
                });
        });
    }, root);

    // ── Form submission ──────────────────────────────────────────────────
    const form = root.querySelector('[data-contact-form]');
    if (form) wireFormSubmit(form);

    return () => ctx.revert();
}

function wireFormSubmit(form) {
    const button     = form.querySelector('[data-contact-submit]');
    const label      = form.querySelector('[data-submit-label]');
    const tokenInput = form.querySelector('[data-recaptcha-token]');
    const recaptchaSite = document.querySelector('meta[name="recaptcha-site-key"]')?.content;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (button.disabled) return;

        button.disabled = true;
        if (label) label.textContent = label.dataset.sending || 'Sending…';

        // reCAPTCHA v3 (if configured)
        if (recaptchaSite && window.grecaptcha) {
            try {
                await new Promise((resolve) => window.grecaptcha.ready(resolve));
                const token = await window.grecaptcha.execute(recaptchaSite, { action: 'contact' });
                if (tokenInput) tokenInput.value = token;
            } catch (err) {
                console.warn('reCAPTCHA failed', err);
            }
        }

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
                body: new FormData(form),
            });

            if (!res.ok) throw new Error('http_'+res.status);
            const data = await res.json();

            // Morph button → success
            morphSuccess(button, label, data.message);
            form.reset();
        } catch (err) {
            morphError(button, label);
            console.error(err);
        }
    });
}

function morphSuccess(button, label, message) {
    button.classList.add('!bg-green-700');
    if (label) label.textContent = message || '✓';
    emitPulseRings(button, 3);
    setTimeout(() => {
        button.disabled = false;
        button.classList.remove('!bg-green-700');
        if (label) label.textContent = label.dataset.idle || 'Send message';
    }, 4500);
}

function morphError(button, label) {
    button.classList.add('!bg-red-700');
    if (label) label.textContent = 'Try again';
    emitPulseRings(button, 1, 'error');
    setTimeout(() => {
        button.disabled = false;
        button.classList.remove('!bg-red-700');
        if (label) label.textContent = label.dataset.idle || 'Send message';
    }, 3000);
}

/**
 * Append N concentric pulse-ring elements that scale + fade outward from
 * the button. Pure CSS animation, self-removing on animationend so we
 * don't leak nodes. Used on form submit success/error for a tactile
 * "confirmation" reward.
 */
function emitPulseRings(button, count = 3, variant = 'success') {
    // Anchor the rings to the button itself.
    if (getComputedStyle(button).position === 'static') {
        button.style.position = 'relative';
    }
    for (let i = 0; i < count; i++) {
        const ring = document.createElement('span');
        ring.className = `pulse-ring pulse-ring--${variant}`;
        ring.style.animationDelay = `${i * 220}ms`;
        ring.setAttribute('aria-hidden', 'true');
        button.appendChild(ring);
        ring.addEventListener('animationend', () => ring.remove(), { once: true });
    }
}
