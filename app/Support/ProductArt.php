<?php

namespace App\Support;

/**
 * Vanspor Store için özgün, telifsiz SVG ürün mockup üreticisi.
 * Hiçbir kulüp logosu / resmî arma kullanılmaz; tüm grafikler temsilidir.
 */
class ProductArt
{
    public const W = 800;
    public const H = 1000;

    public const RED = '#D0121B';
    public const BORDO = '#9E0E16';
    public const BLACK = '#121212';
    public const WHITE = '#F7F5F2';

    private string $uid;

    /**
     * @param  string  $type    tshirt|oversize|hoodie|sweatshirt|tracksuit|scarf|cap|tote|mug|keychain|phonecase|sticker|poster|pin|box
     * @param  string  $view    front|back|detail
     * @param  array   $opt     ['motif'=>..., 'back'=>..., 'text'=>..., 'back_text'=>...]
     */
    public function render(string $type, string $hex, string $view, array $opt = []): string
    {
        $this->uid = substr(md5($type.$hex.$view.json_encode($opt)), 0, 6);
        $motif = $opt['motif'] ?? 'type';
        $ink = $this->ink($hex);
        $accent = $this->accent($hex);
        $text = $opt['text'] ?? 'VAN';
        $backText = $opt['back_text'] ?? 'VAN 65';

        $method = 'draw'.ucfirst($type);
        if (! method_exists($this, $method)) {
            $method = 'drawTshirt';
        }
        [$body, $focus] = $this->$method($hex, $ink, $accent, $view, $motif, $text, $backText, $opt);

        $viewBox = '0 0 '.self::W.' '.self::H;
        if ($view === 'detail' && $focus) {
            $viewBox = implode(' ', $focus);
            $body .= $this->fabricTexture($focus);
        }

        return $this->wrap($body, $viewBox, $view);
    }

    /* ---------------------------------------------------------------- yardımcılar */

    public function ink(string $hex): string
    {
        return $this->luma($hex) < 0.55 ? self::WHITE : self::BLACK;
    }

    public function accent(string $hex): string
    {
        [$r, $g, $b] = $this->rgb($hex);
        $isRed = $r > 110 && $r > $g * 1.8 && $r > $b * 1.6;
        if ($isRed) {
            return self::BLACK;
        }

        return self::RED;
    }

    private function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private function luma(string $hex): float
    {
        [$r, $g, $b] = $this->rgb($hex);

        return (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;
    }

    public function shade(string $hex, float $amt): string
    {
        [$r, $g, $b] = $this->rgb($hex);
        $f = fn ($c) => max(0, min(255, (int) round($amt < 0 ? $c * (1 + $amt) : $c + (255 - $c) * $amt)));

        return sprintf('#%02x%02x%02x', $f($r), $f($g), $f($b));
    }

    private function e(string $s): string
    {
        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function wrap(string $body, string $viewBox, string $view): string
    {
        $u = $this->uid;
        $bg = <<<SVG
<defs>
  <radialGradient id="bg$u" cx="50%" cy="38%" r="75%"><stop offset="0" stop-color="#f6f5f3"/><stop offset="1" stop-color="#dcdad6"/></radialGradient>
  <linearGradient id="sh$u" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity=".18"/><stop offset=".45" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".22"/></linearGradient>
  <linearGradient id="vs$u" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".16"/></linearGradient>
  <radialGradient id="fl$u" cx="50%" cy="50%" r="50%"><stop offset="0" stop-color="#000" stop-opacity=".28"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
  <pattern id="kn$u" width="8" height="8" patternUnits="userSpaceOnUse"><path d="M0 4h8M4 0v8" stroke="#000" stroke-opacity=".05" stroke-width="1"/></pattern>
</defs>
<rect width="800" height="1000" fill="url(#bg$u)"/>
<ellipse cx="400" cy="900" rx="300" ry="34" fill="url(#fl$u)"/>
SVG;

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="'.$viewBox.'" width="800" height="1000" preserveAspectRatio="xMidYMid slice" font-family="\'Archivo Black\',\'Arial Black\',Impact,Arial,sans-serif">'
            .$bg.$body.'</svg>';
    }

    private function fabricTexture(array $f): string
    {
        [$x, $y, $w, $h] = $f;

        return '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" fill="url(#kn'.$this->uid.')"/>';
    }

    private function place(string $motif, float $cx, float $cy, float $size, string $ink, string $accent, string $bg, string $text = 'VAN'): string
    {
        $s = $size / 300;
        $x = $cx - $size / 2;
        $y = $cy - $size / 2;

        return '<g transform="translate('.round($x, 1).' '.round($y, 1).') scale('.round($s, 4).')">'.$this->motif($motif, $ink, $accent, $bg, $text).'</g>';
    }

    private function garmentShading(string $path): string
    {
        $u = $this->uid;

        return '<path d="'.$path.'" fill="url(#sh'.$u.')"/><path d="'.$path.'" fill="url(#vs'.$u.')"/>';
    }

    private function backPrint(string $backText, float $cy, string $ink, string $accent, float $width = 330): string
    {
        $parts = preg_split('/\s+/', trim($backText), 2);
        $top = $this->e($parts[0] ?? '');
        $bottom = $this->e($parts[1] ?? '');
        $fs = min(120, $width / max(1, mb_strlen($parts[0] ?? 'VAN')) * 1.2);
        $fs2 = min(130, $width / max(1, mb_strlen($parts[1] ?? '')) * 1.15);
        $o = '<text x="400" y="'.$cy.'" text-anchor="middle" font-size="'.round($fs).'" font-weight="900" fill="'.$ink.'" letter-spacing="4">'.$top.'</text>';
        if ($bottom !== '') {
            $o .= '<text x="400" y="'.($cy + 120).'" text-anchor="middle" font-size="'.round($fs2).'" font-weight="900" fill="none" stroke="'.$accent.'" stroke-width="5">'.$bottom.'</text>';
        }
        $o .= '<text x="400" y="'.($cy + 175).'" text-anchor="middle" font-size="18" fill="'.$ink.'" letter-spacing="6" opacity=".85">VANSPOR FUTBOL KULÜBÜ</text>';

        return $o;
    }

    private function label(string $hex, float $x, float $y): string
    {
        return '<rect x="'.$x.'" y="'.$y.'" width="54" height="22" rx="3" fill="'.self::BORDO.'"/><text x="'.($x + 27).'" y="'.($y + 15).'" text-anchor="middle" font-size="10" fill="#fff" letter-spacing="1">VS·STORE</text>';
    }

    /* ---------------------------------------------------------------- giysiler */

    private function garment(string $kind, string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $dark = $this->shade($hex, -0.18);
        $paths = [
            'tshirt' => 'M300 210 Q400 262 500 210 L592 236 L702 332 L640 412 L592 378 L592 822 Q400 842 208 822 L208 378 L160 412 L98 332 L208 236 Z',
            'oversize' => 'M306 205 Q400 255 494 205 L622 232 L742 384 L662 452 L616 412 L620 842 Q400 862 180 842 L184 412 L138 452 L58 384 L178 232 Z',
            'sweat' => 'M305 212 Q400 256 495 212 L596 234 Q652 252 674 322 L746 692 L680 714 L606 444 L606 800 L194 800 L194 444 L120 714 L54 692 L126 322 Q148 252 204 234 Z',
        ];
        $base = match ($kind) {
            'tshirt' => $paths['tshirt'],
            'oversize' => $paths['oversize'],
            default => $paths['sweat'],
        };
        if ($view === 'back') {
            $base = str_replace(['Q400 262 500 210', 'Q400 255 494 205', 'Q400 256 495 212'], ['Q400 228 500 210', 'Q400 222 494 205', 'Q400 226 495 212'], $base);
        }

        $o = '';
        // kapüşon (arka parça)
        if ($kind === 'hoodie') {
            $o .= $view === 'back'
                ? '<path d="M282 240 Q272 92 400 80 Q528 92 518 240 Q400 270 282 240 Z" fill="'.$dark.'"/>'
                : '<path d="M296 222 Q286 104 400 92 Q514 104 504 222 Z" fill="'.$dark.'"/>';
        }
        $o .= '<path d="'.$base.'" fill="'.$hex.'"/>';

        $isLong = in_array($kind, ['hoodie', 'sweatshirt', 'tracksuit']);
        if ($isLong) {
            // ribanalar
            $o .= '<path d="M194 800 L606 800 L606 842 Q400 856 194 842 Z" fill="'.$dark.'"/>';
            $o .= '<path d="M54 692 L120 714 L110 752 L44 730 Z" fill="'.$dark.'"/><path d="M746 692 L680 714 L690 752 L756 730 Z" fill="'.$dark.'"/>';
            $o .= '<path d="M194 820 H606" stroke="#000" stroke-opacity=".08" stroke-width="2" stroke-dasharray="3 5"/>';
        } else {
            $o .= '<path d="'.($kind === 'oversize' ? 'M138 452 L58 384' : 'M160 412 L98 332').'" stroke="#000" stroke-opacity=".1" stroke-width="3"/>';
        }

        // kıvrımlar
        $o .= '<path d="M300 520 Q330 640 290 780" stroke="#000" stroke-opacity=".06" stroke-width="10" fill="none" stroke-linecap="round"/>';
        $o .= '<path d="M520 470 Q500 600 530 760" stroke="#fff" stroke-opacity=".07" stroke-width="12" fill="none" stroke-linecap="round"/>';

        // yaka
        if ($view !== 'back') {
            if ($kind === 'hoodie') {
                $o .= '<path d="M326 220 Q400 312 474 220 Q456 150 400 146 Q344 150 326 220 Z" fill="'.$this->shade($hex, -0.35).'"/>';
                $o .= '<path d="M378 262 L372 372 M422 262 L428 372" stroke="'.$this->shade($hex, 0.35).'" stroke-width="6" stroke-linecap="round"/>';
                $o .= '<circle cx="372" cy="376" r="6" fill="#c9c9c9"/><circle cx="428" cy="376" r="6" fill="#c9c9c9"/>';
                $o .= '<path d="M262 612 L538 612 L566 772 L234 772 Z" fill="none" stroke="#000" stroke-opacity=".14" stroke-width="3"/>';
            } elseif ($kind === 'tracksuit') {
                $o .= '<path d="M318 212 Q400 250 482 212 L478 190 Q400 222 322 190 Z" fill="'.$dark.'"/>';
                $o .= '<path d="M400 236 V842" stroke="#bdbdbd" stroke-width="5"/><rect x="393" y="236" width="14" height="30" rx="3" fill="#d9d9d9"/>';
                // kol şeritleri
                $o .= '<path d="M140 330 L70 690 M160 340 L92 698" stroke="'.$accent.'" stroke-width="9"/>';
                $o .= '<path d="M660 330 L730 690 M640 340 L708 698" stroke="'.$accent.'" stroke-width="9"/>';
            } else {
                $neck = $kind === 'oversize' ? 'M306 205 Q400 255 494 205 Q400 282 306 205 Z' : ($kind === 'tshirt' ? 'M300 210 Q400 262 500 210 Q400 290 300 210 Z' : 'M305 212 Q400 256 495 212 Q400 286 305 212 Z');
                $o .= '<path d="'.$neck.'" fill="'.$dark.'"/>';
            }
        } else {
            $o .= '<path d="M318 214 Q400 236 482 214" stroke="'.$dark.'" stroke-width="10" fill="none"/>';
        }

        $o .= $this->garmentShading($base);

        // baskılar
        if ($view === 'back') {
            $o .= $this->backPrint($backText, 400, $ink, $accent, $kind === 'oversize' ? 380 : 320);
            $focus = [220, 280, 360, 450];
        } else {
            [$cx, $cy, $size] = match ($kind) {
                'oversize' => [400, 450, 300],
                'hoodie' => [400, 470, 210],
                'tracksuit' => [480, 360, 90],
                'sweatshirt' => [400, 440, 260],
                default => [400, 440, 250],
            };
            $o .= $this->place($motif, $cx, $cy, $size, $ink, $accent, $hex, $text);
            if ($kind !== 'tracksuit') {
                $o .= $this->label($hex, 373, $kind === 'hoodie' ? 282 : 236);
            }
            $pad = $size * 0.12;
            $focus = [$cx - $size / 2 - $pad, $cy - ($size * 1.25) / 2 - $pad, $size + 2 * $pad, ($size + 2 * $pad) * 1.25];
            if ($kind === 'tracksuit') {
                $focus = [300, 180, 300, 375];
            }
        }

        return [$o, $focus];
    }

    private function drawTshirt(...$a): array { return $this->garment('tshirt', ...$a); }
    private function drawOversize(...$a): array { return $this->garment('oversize', ...$a); }
    private function drawHoodie(...$a): array { return $this->garment('hoodie', ...$a); }
    private function drawSweatshirt(...$a): array { return $this->garment('sweatshirt', ...$a); }

    private function drawTracksuit(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        if ($view !== 'detail') {
            return $this->garment('tracksuit', $hex, $ink, $accent, $view, $motif, $text, $backText, $opt);
        }
        // detay: eşofman altı
        $dark = $this->shade($hex, -0.18);
        $p = 'M296 170 L504 170 L528 870 L418 870 L400 400 L382 870 L272 870 Z';
        $o = '<path d="'.$p.'" fill="'.$hex.'"/><rect x="292" y="160" width="216" height="46" rx="6" fill="'.$dark.'"/>';
        $o .= '<path d="M370 206 Q380 260 360 300 M430 206 Q420 260 440 300" stroke="'.$this->shade($hex, 0.4).'" stroke-width="5" fill="none"/>';
        $o .= '<path d="M300 210 L280 862 M314 210 L294 862" stroke="'.$accent.'" stroke-width="8"/><path d="M500 210 L520 862 M486 210 L506 862" stroke="'.$accent.'" stroke-width="8"/>';
        $o .= '<rect x="272" y="840" width="110" height="30" fill="'.$dark.'"/><rect x="418" y="840" width="110" height="30" fill="'.$dark.'"/>';
        $o .= $this->place($motif, 450, 300, 70, $ink, $accent, $hex, $text);
        $o .= $this->garmentShading($p);

        return [$o, null];
    }

    /* ---------------------------------------------------------------- aksesuarlar */

    private function drawScarf(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $second = $opt['second'] ?? ($this->luma($hex) < 0.3 ? self::WHITE : self::BLACK);
        $word = $this->e($view === 'back' ? ($opt['back_text'] ?? 'ŞEHRİN RUHU') : $text);
        $u = $this->uid;
        $o = '<g transform="rotate(-8 400 500)">';
        $o .= '<rect x="70" y="390" width="660" height="210" fill="'.$hex.'"/>';
        $o .= '<rect x="70" y="390" width="660" height="26" fill="'.$second.'"/><rect x="70" y="574" width="660" height="26" fill="'.$second.'"/>';
        $o .= '<rect x="70" y="424" width="660" height="6" fill="'.$accent.'"/><rect x="70" y="560" width="660" height="6" fill="'.$accent.'"/>';
        // uç blokları
        foreach ([70, 640] as $x) {
            for ($i = 0; $i < 6; $i++) {
                $o .= '<rect x="'.($x + $i * 15).'" y="430" width="8" height="130" fill="'.($i % 2 ? $second : $accent).'" opacity=".9"/>';
            }
        }
        $o .= '<text x="400" y="530" text-anchor="middle" font-size="'.(mb_strlen($word) > 6 ? 62 : 96).'" font-weight="900" fill="'.$second.'" letter-spacing="10">'.$word.'</text>';
        // püsküller
        for ($i = 0; $i < 14; $i++) {
            $y = 396 + $i * 15;
            $o .= '<path d="M70 '.$y.' l-38 '.(($i % 3) - 1) * 3 .'" stroke="'.($i % 2 ? $hex : $second).'" stroke-width="6" stroke-linecap="round"/>';
            $o .= '<path d="M730 '.$y.' l38 '.(($i % 3) - 1) * 3 .'" stroke="'.($i % 2 ? $hex : $second).'" stroke-width="6" stroke-linecap="round"/>';
        }
        $o .= '<rect x="70" y="390" width="660" height="210" fill="url(#kn'.$u.')"/>';
        $o .= '<rect x="70" y="390" width="660" height="210" fill="url(#sh'.$u.')"/>';
        $o .= '</g>';

        return [$o, [40, 360, 300, 375]];
    }

    private function drawCap(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $dark = $this->shade($hex, -0.2);
        $crown = 'M226 560 Q232 318 400 300 Q568 318 574 560 Z';
        $o = '<path d="'.$crown.'" fill="'.$hex.'"/>';
        $o .= '<path d="M400 300 V560 M300 330 Q330 440 316 560 M500 330 Q470 440 484 560" stroke="#000" stroke-opacity=".12" stroke-width="3" fill="none"/>';
        $o .= '<circle cx="400" cy="302" r="12" fill="'.$dark.'"/>';
        if ($view === 'back') {
            $o .= '<path d="M340 560 Q400 470 460 560 Z" fill="#d8d6d2"/><rect x="330" y="546" width="140" height="16" rx="6" fill="'.$dark.'"/><rect x="380" y="542" width="26" height="24" rx="3" fill="#bbb"/>';
            $o .= '<text x="400" y="440" text-anchor="middle" font-size="30" fill="'.$ink.'" letter-spacing="4">'.$this->e($backText).'</text>';
            $o .= $this->garmentShading($crown);
            $o .= '<path d="M226 560 Q400 590 574 560" stroke="'.$dark.'" stroke-width="12" fill="none"/>';

            return ['<g transform="translate(400 480) scale(1.35) translate(-400 -480)">'.$o.'</g>', [240, 300, 320, 400]];
        }
        $o .= '<path d="M206 556 Q400 520 594 556 Q630 640 400 668 Q170 640 206 556 Z" fill="'.$dark.'"/>';
        $o .= '<path d="M226 566 Q400 600 574 566" stroke="#000" stroke-opacity=".2" stroke-width="3" fill="none" stroke-dasharray="6 6"/>';
        $o .= $this->garmentShading($crown);
        $o .= $this->place($motif, 400, 440, 170, $ink, $accent, $hex, $text);

        return ['<g transform="translate(400 480) scale(1.35) translate(-400 -480)">'.$o.'</g>', [270, 270, 260, 325]];
    }

    private function drawTote(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $dark = $this->shade($hex, -0.15);
        $o = '<path d="M300 380 Q300 190 400 190 Q500 190 500 380" stroke="'.$dark.'" stroke-width="26" fill="none"/>';
        $bag = 'M210 370 H590 L606 870 H194 Z';
        $o .= '<path d="'.$bag.'" fill="'.$hex.'"/><path d="M210 370 H590 V400 H210 Z" fill="'.$dark.'" opacity=".6"/>';
        $o .= '<path d="'.$bag.'" fill="url(#kn'.$this->uid.')"/>'.$this->garmentShading($bag);
        if ($view === 'back') {
            $o .= '<text x="400" y="640" text-anchor="middle" font-size="34" fill="'.$ink.'" letter-spacing="6">'.$this->e($backText).'</text>';
            $o .= '<text x="400" y="680" text-anchor="middle" font-size="14" fill="'.$ink.'" letter-spacing="5" opacity=".8">VANSPOR · RESMİ MAĞAZA</text>';

            return [$o, [250, 520, 300, 375]];
        }
        $o .= $this->place($motif, 400, 620, 300, $ink, $accent, $hex, $text);

        return [$o, [260, 460, 280, 350]];
    }

    private function drawMug(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $flip = $view === 'back';
        $hx = $flip ? 240 : 560;
        $handle = $flip
            ? 'M262 450 Q170 450 170 560 Q170 670 262 670'
            : 'M538 450 Q630 450 630 560 Q630 670 538 670';
        $o = '<path d="'.$handle.'" stroke="'.$hex.'" stroke-width="34" fill="none" stroke-linecap="round"/>';
        $body = 'M250 380 H550 V760 Q400 800 250 760 Z';
        $o .= '<path d="'.$body.'" fill="'.$hex.'"/><ellipse cx="400" cy="380" rx="150" ry="28" fill="'.$this->shade($hex, -0.25).'"/><ellipse cx="400" cy="384" rx="134" ry="20" fill="#3b2418"/>';
        $o .= $this->garmentShading($body);
        $o .= '<path d="M285 400 V740" stroke="#fff" stroke-opacity=".35" stroke-width="14" stroke-linecap="round"/>';
        if ($flip) {
            $o .= '<text x="400" y="560" text-anchor="middle" font-size="38" fill="'.$ink.'" letter-spacing="4">'.$this->e($backText).'</text><text x="400" y="600" text-anchor="middle" font-size="14" letter-spacing="5" fill="'.$ink.'">GÜNAYDIN VAN</text>';

            return [$o, [270, 450, 260, 325]];
        }
        $o .= $this->place($motif, 400, 575, 230, $ink, $accent, $hex, $text);

        return [$o, [270, 440, 260, 325]];
    }

    private function drawKeychain(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $o = '<circle cx="400" cy="210" r="62" fill="none" stroke="#9b9b9b" stroke-width="12"/><circle cx="400" cy="210" r="62" fill="none" stroke="#e6e6e6" stroke-width="4" stroke-dasharray="40 300"/>';
        $o .= '<rect x="392" y="268" width="16" height="44" rx="6" fill="none" stroke="#9b9b9b" stroke-width="7"/>';
        $o .= '<rect x="270" y="320" width="260" height="400" rx="56" fill="'.$hex.'" stroke="#fff" stroke-opacity=".6" stroke-width="6"/>';
        $o .= '<circle cx="400" cy="356" r="14" fill="#e8e6e2" stroke="#9b9b9b" stroke-width="4"/>';
        if ($view === 'back') {
            $o .= '<text x="400" y="540" text-anchor="middle" font-size="40" fill="'.$ink.'">'.$this->e($backText).'</text>';
        } else {
            $o .= $this->place($motif, 400, 540, 220, $ink, $accent, $hex, $text);
        }
        $o .= '<path d="M290 360 Q300 340 330 336 V700 Q290 690 290 660 Z" fill="#fff" opacity=".18"/>';

        return [$o, [270, 380, 260, 325]];
    }

    private function drawPhonecase(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $o = '<rect x="262" y="150" width="276" height="700" rx="56" fill="'.$this->shade($hex, -0.3).'"/><rect x="272" y="160" width="256" height="680" rx="48" fill="'.$hex.'"/>';
        if ($view === 'back') {
            // yandan görünüm + ekran tarafı
            $o = '<rect x="262" y="150" width="276" height="700" rx="56" fill="'.$this->shade($hex, -0.3).'"/><rect x="284" y="172" width="232" height="656" rx="40" fill="#151515"/><rect x="296" y="184" width="208" height="632" rx="32" fill="#22252b"/>';
            $o .= '<text x="400" y="480" text-anchor="middle" font-size="64" fill="#fff">22:09</text><text x="400" y="520" text-anchor="middle" font-size="16" fill="#cfcfcf" letter-spacing="3">'.$this->e($backText).'</text>';

            return [$o, [262, 380, 276, 345]];
        }
        $o .= '<rect x="296" y="186" width="118" height="128" rx="30" fill="'.$this->shade($hex, -0.25).'"/>';
        foreach ([[330, 222], [380, 222], [330, 278]] as [$x, $y]) {
            $o .= '<circle cx="'.$x.'" cy="'.$y.'" r="19" fill="#111" stroke="#666" stroke-width="3"/><circle cx="'.($x - 5).'" cy="'.($y - 5).'" r="5" fill="#4b5d78"/>';
        }
        $o .= $this->place($motif, 400, 560, 230, $ink, $accent, $hex, $text);
        $o .= '<rect x="272" y="160" width="256" height="680" rx="48" fill="url(#sh'.$this->uid.')"/>';

        return [$o, [272, 420, 256, 320]];
    }

    private function drawSticker(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        if ($view === 'back') {
            $o = '<rect x="170" y="150" width="460" height="700" rx="18" fill="#fff" stroke="#ddd"/>';
            $pos = [[290, 300, 160], [510, 300, 160], [290, 540, 160], [510, 540, 160], [400, 740, 150]];
            foreach ($pos as $i => [$x, $y, $s]) {
                $o .= '<circle cx="'.$x.'" cy="'.$y.'" r="'.($s / 2 + 12).'" fill="#fff" stroke="#cfcfcf" stroke-dasharray="4 4"/><circle cx="'.$x.'" cy="'.$y.'" r="'.($s / 2).'" fill="'.($i % 2 ? self::BLACK : $hex).'"/>';
                $o .= $this->place($motif, $x, $y, $s * 0.82, $i % 2 ? self::WHITE : $ink, $accent, $hex, $text);
            }

            return [$o, [190, 200, 220, 275]];
        }
        $o = '<circle cx="400" cy="480" r="262" fill="#000" opacity=".12" transform="translate(8 14)"/><circle cx="400" cy="480" r="262" fill="#fff"/><circle cx="400" cy="480" r="234" fill="'.$hex.'"/>';
        $o .= $this->place($motif, 400, 480, 360, $ink, $accent, $hex, $text);
        $o .= '<path d="M560 670 Q600 650 615 600 Q640 680 560 670 Z" fill="#e9e7e4" stroke="#ccc"/>';

        return [$o, [250, 330, 300, 375]];
    }

    private function drawPoster(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $u = $this->uid;
        $inner = '<rect x="230" y="170" width="340" height="476" fill="'.$hex.'"/>'
            .$this->place($motif, 400, 380, 300, $ink, $accent, $hex, $text)
            .'<text x="400" y="580" text-anchor="middle" font-size="30" fill="'.$ink.'" letter-spacing="4">'.$this->e($backText).'</text>'
            .'<text x="400" y="612" text-anchor="middle" font-size="11" fill="'.$ink.'" letter-spacing="5" opacity=".75">VANSPOR FK · 1982</text>';
        if ($view === 'back') {
            $o = '<g transform="rotate(-3 400 420)"><rect x="200" y="140" width="400" height="536" fill="#fff"/>'.str_replace(['x="230" y="170" width="340" height="476"'], ['x="220" y="160" width="360" height="496"'], $inner)
                .'<rect x="360" y="128" width="80" height="26" fill="#f1e5b8" opacity=".85"/></g>';

            return [$o, [230, 250, 340, 425]];
        }
        $o = '<rect x="0" y="0" width="800" height="820" fill="#ebe8e3"/><rect x="0" y="820" width="800" height="180" fill="#cdbfae"/>';
        $o .= '<rect x="170" y="110" width="460" height="596" fill="#1a1a1a"/><rect x="184" y="124" width="432" height="568" fill="#fbfaf8"/>';
        $o .= $inner.'<rect x="184" y="124" width="432" height="568" fill="url(#sh'.$u.')" opacity=".5"/>';
        $o .= '<rect x="250" y="840" width="300" height="20" rx="4" fill="#a99887"/>';

        return [$o, [240, 200, 320, 400]];
    }

    private function drawPin(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        if ($view === 'back') {
            $o = '<circle cx="400" cy="480" r="210" fill="#cfcfcf"/><circle cx="400" cy="480" r="196" fill="#e6e6e6"/>';
            $o .= '<rect x="250" y="470" width="300" height="16" rx="8" fill="#9a9a9a"/><circle cx="260" cy="478" r="22" fill="#b5b5b5"/><path d="M540 478 l36 -8 v16 z" fill="#8a8a8a"/>';
            $o .= '<text x="400" y="600" text-anchor="middle" font-size="18" fill="#777" letter-spacing="4">VS STORE · DEMO</text>';

            return [$o, [250, 330, 300, 375]];
        }
        $o = '<circle cx="408" cy="494" r="214" fill="#000" opacity=".18"/><circle cx="400" cy="480" r="214" fill="#bdbdbd"/><circle cx="400" cy="480" r="200" fill="'.$hex.'"/>';
        $o .= $this->place($motif, 400, 480, 300, $ink, $accent, $hex, $text);
        $o .= '<ellipse cx="330" cy="370" rx="120" ry="60" fill="#fff" opacity=".22" transform="rotate(-30 330 370)"/>';

        return [$o, [270, 350, 260, 325]];
    }

    private function drawBox(string $hex, string $ink, string $accent, string $view, string $motif, string $text, string $backText, array $opt): array
    {
        $kraft = '#c69c6d';
        $o = '';
        if ($view === 'back') {
            $o .= '<path d="M170 420 L400 340 L630 420 L400 500 Z" fill="'.$this->shade($kraft, 0.12).'"/>';
            $o .= '<path d="M170 420 L400 500 V840 L170 760 Z" fill="'.$kraft.'"/><path d="M630 420 L400 500 V840 L630 760 Z" fill="'.$this->shade($kraft, -0.15).'"/>';
            $o .= '<path d="M285 380 L515 460 V800" stroke="'.$hex.'" stroke-width="26" fill="none"/>';
            $o .= '<g transform="matrix(1 .35 0 1 0 0)"><text x="285" y="510" text-anchor="middle" font-size="26" fill="#3a2a1a">'.$this->e($backText).'</text></g>';

            return [$o, [200, 420, 300, 375]];
        }
        // kapak
        $o .= '<path d="M170 470 L630 470 L560 300 L240 300 Z" fill="'.$this->shade($kraft, -0.25).'"/>';
        // ürünler
        $o .= '<rect x="270" y="360" width="80" height="150" rx="14" fill="'.$hex.'"/><text x="310" y="440" font-size="20" text-anchor="middle" fill="'.$ink.'" transform="rotate(-90 310 440)">ATKI</text>';
        $o .= '<path d="M392 340 Q380 400 402 450 L402 500 L470 500 L470 450 Q492 400 480 340 Z" fill="#f6efe6" stroke="#bbb" stroke-width="3"/><path d="M398 380 Q392 420 410 460 H462 Q480 420 474 380 Z" fill="#a2321b" opacity=".85"/>';
        $o .= '<circle cx="540" cy="420" r="52" fill="'.self::BLACK.'"/>'.$this->place($motif, 540, 420, 80, self::WHITE, self::RED, self::BLACK, $text);
        // kutu ön yüz
        $o .= '<rect x="170" y="470" width="460" height="360" fill="'.$kraft.'"/><rect x="170" y="470" width="460" height="22" fill="'.$this->shade($kraft, -0.2).'"/>';
        $o .= '<rect x="250" y="540" width="300" height="230" rx="8" fill="'.$hex.'"/>';
        $o .= $this->place($motif, 400, 625, 140, $ink, $accent, $hex, $text);
        $o .= '<text x="400" y="742" text-anchor="middle" font-size="24" fill="'.$ink.'" letter-spacing="3">TARAFTAR KUTUSU</text>';
        $o .= '<rect x="170" y="470" width="460" height="360" fill="url(#sh'.$this->uid.')"/>';

        return [$o, [240, 520, 320, 400]];
    }

    /* ---------------------------------------------------------------- motifler (300x300 kutu) */

    public function motif(string $key, string $ink, string $accent, string $bg, string $text = 'VAN'): string
    {
        $t = $this->e($text);
        $id = $this->uid.substr(md5($key.$ink), 0, 4);

        switch ($key) {
            case 'silhouette':
                return '<circle cx="222" cy="78" r="34" fill="'.$accent.'"/>'
                    .'<path d="M0 196 L52 128 L86 160 L140 64 L192 146 L226 112 L300 196 Z" fill="'.$ink.'" opacity=".35"/>'
                    .'<path d="M18 200 Q70 170 120 168 L150 150 L170 150 L176 140 L196 140 L200 152 L240 160 Q270 176 290 200 Z" fill="'.$ink.'"/>'
                    .$this->crenels(120, 150, 80, $ink)
                    .'<rect x="30" y="182" width="16" height="18" fill="'.$ink.'"/><rect x="52" y="172" width="12" height="28" fill="'.$ink.'"/><rect x="250" y="176" width="14" height="24" fill="'.$ink.'"/>'
                    .'<rect x="0" y="202" width="300" height="4" fill="'.$accent.'"/>'
                    .'<text x="150" y="276" text-anchor="middle" font-size="'.$this->fit($t, 72, 14, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="14">'.$t.'</text>';

            case 'lake':
                $w = '';
                for ($i = 0; $i < 5; $i++) {
                    $y = 168 + $i * 16;
                    $w .= '<path d="M20 '.$y.' q20 -10 40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0" stroke="'.$ink.'" stroke-width="'.(5 - $i * 0.6).'" fill="none" opacity="'.(1 - $i * 0.15).'"/>';
                }

                return '<circle cx="150" cy="110" r="58" fill="'.$accent.'"/><path d="M60 158 L118 104 L150 128 L196 86 L250 158 Z" fill="'.$ink.'" opacity=".9"/>'.$w
                    .'<text x="150" y="282" text-anchor="middle" font-size="'.$this->fit($t, 40, 6, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="6">'.$t.'</text>';

            case 'castle':
                return '<path d="M0 230 Q40 200 70 196 L90 150 L120 146 L150 120 L210 124 L240 150 L268 160 Q290 190 300 230 Z" fill="'.$ink.'"/>'
                    .$this->crenels(90, 146, 60, $ink).$this->crenels(150, 120, 60, $ink).$this->crenels(240, 150, 30, $ink)
                    .'<rect x="182" y="96" width="12" height="28" fill="'.$ink.'"/><path d="M176 96 h24 l-12 -14 z" fill="'.$accent.'"/>'
                    .'<rect x="0" y="232" width="300" height="5" fill="'.$accent.'"/>'
                    .'<text x="150" y="70" text-anchor="middle" font-size="22" fill="'.$ink.'" letter-spacing="10">TARİHİ</text>'
                    .'<text x="150" y="290" text-anchor="middle" font-size="'.$this->fit($t, 46, 10, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="10">'.$t.'</text>';

            case 'cat':
                $fur = $this->luma($bg) > 0.8 ? '#ffffff' : '#fbfbf8';
                $stroke = $this->luma($bg) > 0.8 ? $ink : 'none';

                return '<path d="M70 120 L84 40 L132 88 Q150 82 168 88 L216 40 L230 120 Q246 150 238 186 Q220 236 150 240 Q80 236 62 186 Q54 150 70 120 Z" fill="'.$fur.'" stroke="'.$stroke.'" stroke-width="4"/>'
                    .'<path d="M90 60 L100 96 L120 86 Z M210 60 L200 96 L180 86 Z" fill="#f2b8bd"/>'
                    .'<ellipse cx="118" cy="148" rx="20" ry="16" fill="#3d8ee0"/><ellipse cx="182" cy="148" rx="20" ry="16" fill="#e2a428"/>'
                    .'<ellipse cx="118" cy="148" rx="5" ry="13" fill="#111"/><ellipse cx="182" cy="148" rx="5" ry="13" fill="#111"/>'
                    .'<path d="M142 178 h16 l-8 10 z" fill="#e48d9a"/><path d="M150 188 q-10 14 -22 8 M150 188 q10 14 22 8" stroke="#555" stroke-width="3" fill="none"/>'
                    .'<path d="M100 186 L40 176 M100 194 L42 200 M200 186 L260 176 M200 194 L258 200" stroke="#9a9a9a" stroke-width="2.5"/>'
                    .'<text x="150" y="286" text-anchor="middle" font-size="'.$this->fit($t, 34, 5, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="5">'.$t.'</text>';

            case 'tribune':
                $rows = '';
                for ($i = 0; $i < 6; $i++) {
                    $y = 120 + $i * 18;
                    $rows .= '<path d="M'.(40 - $i * 6).' '.$y.' H'.(260 + $i * 6).'" stroke="'.$ink.'" stroke-width="3" opacity=".5"/>';
                    for ($k = 0; $k < 12 + $i; $k++) {
                        $rows .= '<circle cx="'.(46 - $i * 6 + $k * (214 + $i * 12) / (11 + $i)).'" cy="'.($y - 6).'" r="5" fill="'.$ink.'"/>';
                    }
                }

                return '<circle cx="70" cy="80" r="30" fill="'.$accent.'" opacity=".55"/><circle cx="96" cy="60" r="22" fill="'.$accent.'" opacity=".4"/><circle cx="232" cy="74" r="34" fill="'.$accent.'" opacity=".5"/>'
                    .'<path d="M70 110 l4 -36 l6 36 z M232 110 l4 -40 l6 40 z" fill="'.$accent.'"/>'.$rows
                    .'<text x="150" y="282" text-anchor="middle" font-size="'.$this->fit($t, 46, 8, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="8">'.$t.'</text>';

            case 'plate':
                return '<rect x="10" y="90" width="280" height="110" rx="14" fill="none" stroke="'.$ink.'" stroke-width="7"/>'
                    .'<rect x="10" y="90" width="44" height="110" rx="10" fill="'.$accent.'"/><text x="32" y="186" text-anchor="middle" font-size="18" fill="#fff">TR</text>'
                    .'<text x="172" y="178" text-anchor="middle" font-size="84" font-weight="900" fill="'.$ink.'" letter-spacing="6">65</text>'
                    .'<text x="150" y="250" text-anchor="middle" font-size="'.$this->fit($t, 34, 12, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="12">'.$t.'</text>';

            case 'ring':
                return '<defs><path id="r'.$id.'" d="M150 150 m-112 0 a112 112 0 1 1 224 0 a112 112 0 1 1 -224 0"/></defs>'
                    .'<circle cx="150" cy="150" r="140" fill="none" stroke="'.$ink.'" stroke-width="5"/><circle cx="150" cy="150" r="88" fill="'.$accent.'"/>'
                    .'<text font-size="21" fill="'.$ink.'" letter-spacing="5"><textPath href="#r'.$id.'">VANSPOR FUTBOL KULÜBÜ · 1982 ·</textPath></text>'
                    .'<text x="150" y="172" text-anchor="middle" font-size="'.$this->fit($t, 60, 0, 150).'" font-weight="900" fill="#fff">'.$t.'</text>';

            case 'tea':
                return '<path d="M120 40 q-14 20 0 40 t0 40 M160 30 q-14 20 0 40 t0 40" stroke="'.$ink.'" stroke-width="4" fill="none" opacity=".6"/>'
                    .'<path d="M100 110 Q90 160 116 196 Q96 220 104 240 H196 Q204 220 184 196 Q210 160 200 110 Z" fill="none" stroke="'.$ink.'" stroke-width="6"/>'
                    .'<path d="M106 140 Q100 170 120 196 H180 Q200 170 194 140 Z" fill="'.$accent.'"/>'
                    .'<ellipse cx="150" cy="250" rx="80" ry="12" fill="'.$ink.'" opacity=".85"/>'
                    .'<text x="150" y="294" text-anchor="middle" font-size="'.$this->fit($t, 30, 4, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="4">'.$t.'</text>';

            case 'mountain':
                return '<path d="M0 220 L90 90 L130 140 L190 50 L300 220 Z" fill="'.$ink.'"/>'
                    .'<path d="M90 90 L110 118 L98 114 L84 126 L76 110 Z M190 50 L222 98 L204 92 L190 106 L174 94 L166 86 Z" fill="'.$accent.'"/>'
                    .'<text x="150" y="282" text-anchor="middle" font-size="'.$this->fit($t, 58, 16, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="16">'.$t.'</text>';

            case 'island':
                return '<circle cx="210" cy="90" r="44" fill="'.$accent.'"/>'
                    .'<path d="M40 200 Q90 150 150 152 Q210 150 260 200 Z" fill="'.$ink.'"/>'
                    .'<path d="M136 152 V118 L150 100 L164 118 V152 Z" fill="'.$ink.'"/><path d="M146 100 q4 -16 8 0" fill="'.$ink.'"/>'
                    .'<path d="M196 150 l6 -40 l6 40 M100 160 l5 -26 l5 26" stroke="'.$ink.'" stroke-width="5"/>'
                    .'<path d="M20 218 q20 -8 40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0" stroke="'.$ink.'" stroke-width="4" fill="none"/>'
                    .'<text x="150" y="282" text-anchor="middle" font-size="'.$this->fit($t, 44, 8, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="8">'.$t.'</text>';

            case 'wave65':
                $lines = '';
                for ($i = 0; $i < 14; $i++) {
                    $lines .= '<path d="M-10 '.(40 + $i * 16).' q25 -10 50 0 t50 0 t50 0 t50 0 t50 0 t50 0 t50 0" stroke="'.$accent.'" stroke-width="5" fill="none"/>';
                }

                return '<defs><clipPath id="c'.$id.'"><text x="150" y="210" text-anchor="middle" font-size="200" font-weight="900">65</text></clipPath></defs>'
                    .'<text x="150" y="210" text-anchor="middle" font-size="200" font-weight="900" fill="'.$ink.'">65</text>'
                    .'<g clip-path="url(#c'.$id.')">'.$lines.'</g>'
                    .'<text x="150" y="268" text-anchor="middle" font-size="'.$this->fit($t.' · 1982', 22, 5, 280).'" fill="'.$ink.'" letter-spacing="5">'.$t.' · 1982</text>';

            case 'heart':
                return '<path d="M150 250 C40 170 30 90 92 70 C126 60 146 84 150 104 C154 84 174 60 208 70 C270 90 260 170 150 250 Z" fill="'.$accent.'"/>'
                    .'<text x="150" y="168" text-anchor="middle" font-size="'.$this->fit($t, 58, 0, 150).'" font-weight="900" fill="#fff">'.$t.'</text>'
                    .'<text x="150" y="292" text-anchor="middle" font-size="24" fill="'.$ink.'" letter-spacing="6">KALBİM BURADA</text>';

            case 'retro':
                $rays = '';
                for ($i = 0; $i < 9; $i++) {
                    $a = deg2rad(200 + $i * 17.5);
                    $rays .= '<path d="M150 170 L'.round(150 + cos($a) * 150, 1).' '.round(170 + sin($a) * 150, 1).'" stroke="'.$accent.'" stroke-width="10"/>';
                }

                return '<clipPath id="c'.$id.'"><rect x="10" y="20" width="280" height="150"/></clipPath><g clip-path="url(#c'.$id.')">'.$rays.'</g>'
                    .'<rect x="10" y="150" width="280" height="80" rx="8" fill="'.$ink.'"/>'
                    .'<text x="150" y="206" text-anchor="middle" font-size="46" font-weight="900" fill="'.$accent.'" letter-spacing="6">RETRO</text>'
                    .'<text x="150" y="272" text-anchor="middle" font-size="'.$this->fit($t.' TRİBÜN KÜLTÜRÜ', 22, 6, 280).'" fill="'.$ink.'" letter-spacing="6">'.$t.' TRİBÜN KÜLTÜRÜ</text>';

            case 'stripes':
                return '<clipPath id="c'.$id.'"><circle cx="150" cy="140" r="120"/></clipPath><g clip-path="url(#c'.$id.')">'
                    .'<path d="M-20 260 L200 -20 H260 L40 260 Z" fill="'.$accent.'"/><path d="M60 260 L280 -20 H320 L100 260 Z" fill="'.$ink.'"/><path d="M-80 260 L140 -20 H160 L-60 260 Z" fill="'.$ink.'" opacity=".6"/></g>'
                    .'<circle cx="150" cy="140" r="120" fill="none" stroke="'.$ink.'" stroke-width="5"/>'
                    .'<text x="150" y="292" text-anchor="middle" font-size="'.$this->fit($t.' 1982', 36, 10, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="10">'.$t.' 1982</text>';

            case 'type':
            default:
                [$t1, $t2] = $text === 'VANSPOR' ? ['VAN', 'SPOR'] : [$t, $t];

                return '<text x="150" y="120" text-anchor="middle" font-size="'.$this->fit($t1, 110, 6, 280).'" font-weight="900" fill="'.$ink.'" letter-spacing="6">'.$t1.'</text>'
                    .'<text x="150" y="220" text-anchor="middle" font-size="'.$this->fit($t2, 110, 6, 280).'" font-weight="900" fill="none" stroke="'.$accent.'" stroke-width="4" letter-spacing="6">'.$t2.'</text>'
                    .'<rect x="30" y="240" width="240" height="4" fill="'.$accent.'"/>'
                    .'<text x="150" y="276" text-anchor="middle" font-size="15" fill="'.$ink.'" letter-spacing="3">FUTBOL KULÜBÜ · 1982</text>';
        }
    }

    /** Metni verilen genişliğe sığdıran yazı boyutu (yaklaşık, kalın yazı için). */
    private function fit(string $str, float $base, float $ls, float $max): int
    {
        $n = max(1, mb_strlen(html_entity_decode($str)));

        return (int) floor(min($base, ($max / $n - $ls) / 0.84));
    }

    private function crenels(float $x, float $y, float $w, string $ink): string
    {
        $o = '';
        for ($i = 0; $i * 12 < $w; $i++) {
            $o .= '<rect x="'.($x + $i * 12).'" y="'.($y - 8).'" width="7" height="9" fill="'.$ink.'"/>';
        }

        return $o;
    }

    /* ---------------------------------------------------------------- sahne / banner görselleri */

    public function scene(string $variant = 'lake', int $w = 1600, int $h = 900): string
    {
        $u = substr(md5($variant.$w), 0, 6);
        $sky = match ($variant) {
            'tribune' => ['#2a0a10', '#0d0d0d'],
            'castle' => ['#5a0f1e', '#140608'],
            default => ['#7A1428', '#120507'],
        };
        $o = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$w.' '.$h.'" preserveAspectRatio="xMidYMid slice" width="'.$w.'" height="'.$h.'">';
        $o .= '<defs><linearGradient id="s'.$u.'" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="'.$sky[1].'"/><stop offset=".62" stop-color="'.$sky[0].'"/><stop offset="1" stop-color="'.$sky[1].'"/></linearGradient>';
        $o .= '<radialGradient id="g'.$u.'" cx="70%" cy="52%" r="40%"><stop offset="0" stop-color="#ff5a4a" stop-opacity=".55"/><stop offset="1" stop-color="#ff5a4a" stop-opacity="0"/></radialGradient></defs>';
        $o .= '<rect width="'.$w.'" height="'.$h.'" fill="url(#s'.$u.')"/><rect width="'.$w.'" height="'.$h.'" fill="url(#g'.$u.')"/>';
        $hz = $h * 0.62;
        $o .= '<circle cx="'.($w * 0.7).'" cy="'.($hz - 40).'" r="'.($h * 0.13).'" fill="#e8402f" opacity=".9"/>';
        if ($variant === 'tribune') {
            for ($i = 0; $i < 9; $i++) {
                $y = $hz - 140 + $i * 34;
                $o .= '<path d="M0 '.$y.' H'.$w.'" stroke="#fff" stroke-opacity=".08" stroke-width="3"/>';
                for ($k = 0; $k < 60; $k++) {
                    $o .= '<circle cx="'.($k * $w / 59).'" cy="'.($y - 10).'" r="9" fill="#000" opacity=".75"/>';
                }
            }
            foreach ([0.18, 0.42, 0.66, 0.88] as $fx) {
                $o .= '<circle cx="'.($w * $fx).'" cy="'.($hz - 200).'" r="'.($h * 0.12).'" fill="#c8102e" opacity=".22"/><path d="M'.($w * $fx).' '.($hz - 110).' l6 -70 l8 70z" fill="#ff6a3d"/>';
            }
        } else {
            $o .= '<path d="M0 '.$hz.' L'.($w * .12).' '.($hz - 160).' L'.($w * .2).' '.($hz - 90).' L'.($w * .34).' '.($hz - 260).' L'.($w * .46).' '.($hz - 120).' L'.($w * .56).' '.($hz - 180).' L'.($w * .72).' '.($hz - 70).' L'.($w * .86).' '.($hz - 150).' L'.$w.' '.($hz - 40).' V'.$hz.' Z" fill="#000" opacity=".45"/>';
            $o .= '<path d="M'.($w * .3).' '.$hz.' Q'.($w * .36).' '.($hz - 70).' '.($w * .44).' '.($hz - 76).' L'.($w * .48).' '.($hz - 110).' L'.($w * .6).' '.($hz - 104).' L'.($w * .64).' '.($hz - 80).' Q'.($w * .7).' '.($hz - 50).' '.($w * .76).' '.$hz.' Z" fill="#050505"/>';
            for ($i = 0; $i < 14; $i++) {
                $o .= '<rect x="'.($w * .48 + $i * 13).'" y="'.($hz - 122).'" width="8" height="12" fill="#050505"/>';
            }
            for ($i = 0; $i < 16; $i++) {
                $y = $hz + 14 + $i * ($h - $hz) / 16;
                $o .= '<path d="M'.($w * 0.05 + ($i % 3) * 30).' '.$y.' H'.($w * 0.95 - ($i % 4) * 40).'" stroke="#ff7a5c" stroke-opacity="'.(0.28 - $i * 0.015).'" stroke-width="3" stroke-dasharray="'.(40 + $i * 6).' '.(18 + $i * 3).'"/>';
            }
        }
        $o .= '</svg>';

        return $o;
    }
}
