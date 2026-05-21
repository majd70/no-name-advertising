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
 * Query params:
 *   label   = string shown on the artwork
 *   w / h   = pixel dimensions (clamped 40..4000)
 *   tone    = soft | dark | line   (palette)
 *   variant = poster | monogram | split | stripes  (layout)
 *
 * Each variant produces a visually-distinct, editorial-feeling composition
 * so a row of placeholders reads like a row of actual work rather than five
 * identical grey rectangles. Strictly B&W — matches the site aesthetic.
 */
class PlaceholderController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $label = trim((string) $request->query('label', ''));
        $w     = max(40, min(4000, (int) $request->query('w', 1200)));
        $h     = max(40, min(4000, (int) $request->query('h', 800)));
        $tone  = strtolower((string) $request->query('tone', 'soft'));
        $tone  = in_array($tone, ['soft', 'dark', 'line'], true) ? $tone : 'soft';

        $variant = strtolower((string) $request->query('variant', 'poster'));
        $variant = in_array($variant, ['poster', 'monogram', 'split', 'stripes'], true)
            ? $variant : 'poster';

        [$bg, $fg, $line] = match ($tone) {
            'dark' => ['#0A0A0A', '#FFFFFF', '#1A1A1A'],
            'line' => ['#FFFFFF', '#000000', '#000000'],
            default => ['#F5F5F5', '#000000', '#E5E5E5'],
        };

        // Escape and clamp label length.
        $safeLabel = htmlspecialchars(mb_substr($label, 0, 60), ENT_QUOTES | ENT_XML1, 'UTF-8');
        $monogram  = htmlspecialchars(mb_strtoupper(mb_substr($label, 0, 1) ?: '·'), ENT_QUOTES | ENT_XML1, 'UTF-8');

        $svg = match ($variant) {
            'monogram' => $this->monogram($w, $h, $bg, $fg, $line, $safeLabel, $monogram),
            'split'    => $this->split($w, $h, $bg, $fg, $line, $safeLabel),
            'stripes'  => $this->stripes($w, $h, $bg, $fg, $line, $safeLabel),
            default    => $this->poster($w, $h, $bg, $fg, $line, $safeLabel),
        };

        return response($svg, 200, [
            'Content-Type'  => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    /** Editorial poster — bold uppercase label centered on a hairline-patterned ground. */
    private function poster(int $w, int $h, string $bg, string $fg, string $line, string $label): string
    {
        $fontSize = max(14, (int) round(min($w, $h) * 0.07));
        $smallFont = max(10, (int) round(min($w, $h) * 0.022));
        $pad = (int) round(min($w, $h) * 0.06);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img" aria-label="{$label}">
    <defs>
        <pattern id="p" width="24" height="24" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <line x1="0" y1="0" x2="0" y2="24" stroke="{$line}" stroke-width="1" opacity="0.55"/>
        </pattern>
    </defs>
    <rect width="100%" height="100%" fill="{$bg}"/>
    <rect width="100%" height="100%" fill="url(#p)"/>
    <g font-family="Inter, ui-sans-serif, system-ui, sans-serif" fill="{$fg}">
        <text x="{$pad}" y="{$pad}" font-size="{$smallFont}" font-weight="600" letter-spacing="0.22em" dominant-baseline="hanging" text-transform="uppercase">NO NAME · STUDIO</text>
        <text x="50%" y="50%" font-size="{$fontSize}" font-weight="800" letter-spacing="-0.02em" text-anchor="middle" dy="0.35em">{$label}</text>
    </g>
</svg>
SVG;
    }

    /** Single huge monogram + small caption below. Logo-plate vibe. */
    private function monogram(int $w, int $h, string $bg, string $fg, string $line, string $label, string $letter): string
    {
        $bigFont = (int) round(min($w, $h) * 0.55);
        $capFont = max(12, (int) round(min($w, $h) * 0.028));
        $pad = (int) round(min($w, $h) * 0.06);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img" aria-label="{$label}">
    <rect width="100%" height="100%" fill="{$bg}"/>
    <g font-family="Inter, ui-sans-serif, system-ui, sans-serif" fill="{$fg}">
        <text x="50%" y="46%" font-size="{$bigFont}" font-weight="800" letter-spacing="-0.06em" text-anchor="middle" dy="0.35em">{$letter}</text>
        <line x1="{$pad}" y1="{$pad}" x2="{$pad}" y2="{$pad}" stroke="{$line}"/>
        <text x="50%" y="86%" font-size="{$capFont}" font-weight="600" letter-spacing="0.24em" text-anchor="middle" text-transform="uppercase">{$label}</text>
    </g>
</svg>
SVG;
    }

    /** Horizontal split panel — top ink, bottom soft, label straddles divider. */
    private function split(int $w, int $h, string $bg, string $fg, string $line, string $label): string
    {
        $splitY = (int) round($h * 0.55);
        $fontSize = max(14, (int) round(min($w, $h) * 0.055));
        $smallFont = max(10, (int) round(min($w, $h) * 0.024));
        $pad = (int) round(min($w, $h) * 0.06);

        // Always ink top / paper bottom regardless of tone, but tint the
        // bottom band with the requested tone for variety.
        $topFill    = '#0A0A0A';
        $topFg      = '#FFFFFF';
        $bottomFill = $bg;
        $bottomFg   = $fg;

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img" aria-label="{$label}">
    <rect x="0" y="0" width="{$w}" height="{$splitY}" fill="{$topFill}"/>
    <rect x="0" y="{$splitY}" width="{$w}" height="{$h}" fill="{$bottomFill}"/>
    <g font-family="Inter, ui-sans-serif, system-ui, sans-serif">
        <text x="{$pad}" y="{$pad}" fill="{$topFg}" font-size="{$smallFont}" font-weight="600" letter-spacing="0.22em" dominant-baseline="hanging" text-transform="uppercase">EDITORIAL</text>
        <text x="{$pad}" y="{$splitY}" fill="{$topFg}" font-size="{$fontSize}" font-weight="800" letter-spacing="-0.02em" text-anchor="start" dy="-0.4em">{$label}</text>
        <text x="{$pad}" y="{$splitY}" fill="{$bottomFg}" font-size="{$smallFont}" font-weight="600" letter-spacing="0.22em" dominant-baseline="hanging" dy="0.4em" text-transform="uppercase">CASE · 2025</text>
    </g>
</svg>
SVG;
    }

    /** Bold horizontal stripe bands with the label centered on a clean band. */
    private function stripes(int $w, int $h, string $bg, string $fg, string $line, string $label): string
    {
        $bandH = (int) round($h / 7);
        $fontSize = max(14, (int) round(min($w, $h) * 0.06));
        $stripes = '';
        for ($i = 0; $i < 7; $i++) {
            $y = $i * $bandH;
            $fill = ($i % 2 === 0) ? $bg : $line;
            // Skip the middle band so the label sits cleanly on the bg.
            if ($i === 3) $fill = $bg;
            $stripes .= "<rect x=\"0\" y=\"{$y}\" width=\"{$w}\" height=\"{$bandH}\" fill=\"{$fill}\"/>\n    ";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img" aria-label="{$label}">
    {$stripes}
    <g font-family="Inter, ui-sans-serif, system-ui, sans-serif" fill="{$fg}">
        <text x="50%" y="50%" font-size="{$fontSize}" font-weight="800" letter-spacing="-0.02em" text-anchor="middle" dy="0.35em">{$label}</text>
    </g>
</svg>
SVG;
    }
}
