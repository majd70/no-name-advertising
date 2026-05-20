<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Lightweight on-the-fly B&W SVG placeholder generator.
 *
 * Used as the fallback for any image whose DB column is null OR whose URL
 * fails to load (see the global `onerror` handler in resources/views).
 *
 * Example:
 *   /placeholder.svg?label=Aurora+%E2%80%94+Brand&w=1600&h=1100
 *
 * Why SVG (not a real image)?
 *   - Zero file I/O, zero deps, instant
 *   - Scales perfectly at any size
 *   - Matches the strict B&W design system natively
 */
class PlaceholderController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $label = trim((string) $request->query('label', ''));
        $w     = max(40, min(4000, (int) $request->query('w', 1200)));
        $h     = max(40, min(4000, (int) $request->query('h', 800)));
        $tone  = strtolower((string) $request->query('tone', 'soft')); // soft | dark | line

        [$bg, $fg, $line] = match ($tone) {
            'dark' => ['#0A0A0A', '#FFFFFF', '#1A1A1A'],
            'line' => ['#FFFFFF', '#000000', '#000000'],
            default => ['#F5F5F5', '#000000', '#E5E5E5'],
        };

        // Pick a font size that scales with the smaller dimension.
        $fontSize = max(14, (int) round(min($w, $h) * 0.06));

        // Escape and clamp label length.
        $safeLabel = htmlspecialchars(mb_substr($label, 0, 60), ENT_QUOTES | ENT_XML1, 'UTF-8');

        // A subtle diagonal hairline pattern adds texture without colour.
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img" aria-label="{$safeLabel}">
    <defs>
        <pattern id="p" width="22" height="22" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <line x1="0" y1="0" x2="0" y2="22" stroke="{$line}" stroke-width="1" opacity="0.5"/>
        </pattern>
    </defs>
    <rect width="100%" height="100%" fill="{$bg}"/>
    <rect width="100%" height="100%" fill="url(#p)"/>
    <rect x="1" y="1" width="{$w}" height="{$h}" fill="none" stroke="{$line}" stroke-width="2" stroke-dasharray="0 0"
          transform="translate(-1 -1)"/>
    <g font-family="Inter, ui-sans-serif, system-ui, sans-serif" fill="{$fg}" text-anchor="middle">
        <text x="50%" y="50%" font-size="{$fontSize}" font-weight="800" letter-spacing="-0.02em" dy="0.35em">{$safeLabel}</text>
    </g>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type'  => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
