<?php

namespace App;

use App\Models\CompanySetting;
use Illuminate\Validation\Rule;

/** Warna, font, dan bagian halaman publik. Pilihan admin disimpan di public_content['appearance']. */
final class SiteTheme
{
    public const DEFAULT_PALETTE = 'langit';

    public const DEFAULT_FONT = 'modern';

    /**
     * dark: teks dan bidang gelap, soft: latar utama, accent: objek 3D dan tombol, paper: latar netral.
     *
     * @var array<string, array{label: string, dark: string, soft: string, accent: string, paper: string}>
     */
    public const PALETTES = [
        'langit' => ['label' => 'Langit & Mentega', 'dark' => '#2b1b15', 'soft' => '#c8d7e1', 'accent' => '#f2dc8c', 'paper' => '#f3f4f2'],
        'hutan' => ['label' => 'Hutan & Aprikot', 'dark' => '#16291f', 'soft' => '#cfdcc9', 'accent' => '#f2b98a', 'paper' => '#f4f5f0'],
        'laut' => ['label' => 'Laut & Karang', 'dark' => '#10233f', 'soft' => '#cfe0ec', 'accent' => '#ff9f7d', 'paper' => '#f5f6f7'],
        'anggur' => ['label' => 'Anggur & Mawar', 'dark' => '#3a1424', 'soft' => '#ecd3d3', 'accent' => '#f0b56a', 'paper' => '#f8f4f3'],
        'nila' => ['label' => 'Nila & Lavender', 'dark' => '#221a4a', 'soft' => '#d9d4f0', 'accent' => '#f7c65d', 'paper' => '#f6f5fa'],
        'arang' => ['label' => 'Arang & Limau', 'dark' => '#1c1e21', 'soft' => '#dcdfe2', 'accent' => '#cdea5f', 'paper' => '#f6f6f4'],
    ];

    /** @var array<string, array{label: string, query: string, display: string, body: string, weight: int, spacing: string, gap?: string}> */
    public const FONTS = [
        'modern' => ['label' => 'Modern', 'query' => 'family=Host+Grotesk:wght@300..700', 'display' => 'Host Grotesk', 'body' => 'Host Grotesk', 'weight' => 400, 'spacing' => '-.045em'],
        'elegan' => ['label' => 'Elegan', 'query' => 'family=Newsreader:opsz,wght@6..72,300..600&family=Figtree:wght@300..700', 'display' => 'Newsreader', 'body' => 'Figtree', 'weight' => 400, 'spacing' => '-.03em'],
        'ramah' => ['label' => 'Ramah', 'query' => 'family=Plus+Jakarta+Sans:wght@300..700', 'display' => 'Plus Jakarta Sans', 'body' => 'Plus Jakarta Sans', 'weight' => 500, 'spacing' => '-.03em', 'gap' => '.1em'],
        'tegas' => ['label' => 'Tegas', 'query' => 'family=Archivo:wght@300..700', 'display' => 'Archivo', 'body' => 'Archivo', 'weight' => 650, 'spacing' => '-.04em'],
    ];

    /** @var array<string, string> Bagian yang boleh disembunyikan. Pembuka dan kontak selalu tampil. */
    public const SECTIONS = [
        'about' => 'Tentang',
        'services' => 'Layanan',
        'projects' => 'Portofolio',
    ];

    /** @param array<string, mixed> $appearance */
    public function __construct(private array $appearance = []) {}

    public static function fromSettings(?CompanySetting $settings): self
    {
        $appearance = $settings?->public_content['appearance'] ?? [];

        return new self(is_array($appearance) ? $appearance : []);
    }

    /** @return array<string, array<int, mixed>> */
    public static function rules(): array
    {
        return [
            'palette' => ['required', Rule::in([...array_keys(self::PALETTES), 'custom'])],
            'colors' => ['required_if:palette,custom', 'array:dark,soft,accent'],
            'colors.*' => ['required_if:palette,custom', 'nullable', 'hex_color', 'size:7'],
            'font' => ['required', Rule::in(array_keys(self::FONTS))],
            'sections' => ['nullable', 'array'],
            'sections.*' => [Rule::in(array_keys(self::SECTIONS))],
        ];
    }

    /**
     * @param  array<string, mixed>  $data  Hasil validasi rules().
     * @return array{palette: string, colors: array<string, string>, font: string, hidden: list<string>}
     */
    public static function appearanceFrom(array $data): array
    {
        return [
            'palette' => $data['palette'],
            'colors' => $data['palette'] === 'custom' ? $data['colors'] : [],
            'font' => $data['font'],
            'hidden' => array_values(array_diff(array_keys(self::SECTIONS), $data['sections'] ?? [])),
        ];
    }

    public function paletteName(): string
    {
        $name = $this->appearance['palette'] ?? null;

        if ($name === 'custom' && count(array_filter($this->customColors())) === 3) {
            return 'custom';
        }

        return is_string($name) && isset(self::PALETTES[$name]) ? $name : self::DEFAULT_PALETTE;
    }

    public function fontName(): string
    {
        $name = $this->appearance['font'] ?? null;

        return is_string($name) && isset(self::FONTS[$name]) ? $name : self::DEFAULT_FONT;
    }

    public function shows(string $section): bool
    {
        return ! in_array($section, $this->appearance['hidden'] ?? [], true);
    }

    /**
     * Warna yang dipakai halaman. Warna sendiri digeser seperlunya supaya teks tetap terbaca.
     *
     * @return array{dark: string, soft: string, accent: string, paper: string}
     */
    public function colors(): array
    {
        if ($this->paletteName() !== 'custom') {
            return array_diff_key(self::PALETTES[$this->paletteName()], ['label' => true]);
        }

        $colors = $this->customColors();
        $dark = self::untilReadable($colors['dark'], '#ffffff', '#000000', 11);
        $soft = self::untilReadable($colors['soft'], $dark, '#ffffff', 7);

        return [
            'dark' => $dark,
            'soft' => $soft,
            'accent' => self::untilReadable($colors['accent'], $dark, '#ffffff', 4.5),
            'paper' => self::mix($soft, '#ffffff', .14),
        ];
    }

    /**
     * Warna sendiri persis seperti yang dipilih, sebelum digeser supaya terbaca.
     *
     * @return array<string, string>
     */
    public function pickedColors(): array
    {
        return $this->paletteName() === 'custom' ? array_filter($this->customColors()) : [];
    }

    /** Latar tiap adegan dan warna objek 3D untuk scroll-effects.js. */
    public function sceneColor(string $name): string
    {
        $colors = $this->colors();

        return match ($name) {
            'services' => self::mix($colors['accent'], $colors['paper'], .7),
            'pebble' => self::mix($colors['soft'], self::shade($colors['soft'], .64), .7),
            'blossom' => self::shade($colors['dark'], null, .4),
            default => $colors[$name],
        };
    }

    public function css(): string
    {
        $colors = $this->colors();
        $font = self::FONTS[$this->fontName()];
        $variables = [
            '--ink' => $colors['dark'],
            '--sky' => $colors['soft'],
            '--butter' => $colors['accent'],
            '--porcelain' => $colors['paper'],
            '--sky-deep' => self::shade($colors['soft'], .64),
            '--butter-deep' => self::shade($colors['accent'], .7),
            '--ink-lift' => $this->sceneColor('blossom'),
            '--font-display' => "\"{$font['display']}\", \"Segoe UI\", sans-serif",
            '--font-body' => "\"{$font['body']}\", \"Segoe UI\", sans-serif",
            '--heading-weight' => $font['weight'],
            '--heading-spacing' => $font['spacing'],
            '--heading-gap' => $font['gap'] ?? 'normal',
        ];

        return '.site-body{'.implode('', array_map(fn (string $name, string|int $value): string => "{$name}:{$value};", array_keys($variables), $variables)).'}';
    }

    public function fontUrl(): string
    {
        return 'https://fonts.googleapis.com/css2?'.self::FONTS[$this->fontName()]['query'].'&display=swap';
    }

    /** Ikon tab bawaan dengan warna tema, dipakai selama logo belum diunggah. */
    public function favicon(): string
    {
        ['dark' => $dark, 'accent' => $accent] = $this->colors();

        return 'data:image/svg+xml,'.rawurlencode("<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'><rect width='64' height='64' rx='16' fill='{$dark}'/><circle cx='32' cy='32' r='15' fill='none' stroke='{$accent}' stroke-width='10'/></svg>");
    }

    /** @return array{dark: ?string, soft: ?string, accent: ?string} */
    private function customColors(): array
    {
        $colors = $this->appearance['colors'] ?? [];
        $pick = function (string $name) use ($colors): ?string {
            $color = is_array($colors) ? ($colors[$name] ?? null) : null;

            return is_string($color) && preg_match('/\A#[0-9a-f]{6}\z/i', $color) === 1 ? strtolower($color) : null;
        };

        return ['dark' => $pick('dark'), 'soft' => $pick('soft'), 'accent' => $pick('accent')];
    }

    public static function contrast(string $first, string $second): float
    {
        $luminances = array_map(function (string $color): float {
            [$red, $green, $blue] = array_map(function (int $channel): float {
                $value = $channel / 255;

                return $value <= .04045 ? $value / 12.92 : (($value + .055) / 1.055) ** 2.4;
            }, self::channels($color));

            return .2126 * $red + .7152 * $green + .0722 * $blue;
        }, [$first, $second]);

        return (max($luminances) + .05) / (min($luminances) + .05);
    }

    private static function untilReadable(string $color, string $against, string $toward, float $ratio): string
    {
        for ($keep = 1.0; $keep > 0; $keep -= .04) {
            $candidate = self::mix($color, $toward, $keep);

            if (self::contrast($candidate, $against) >= $ratio) {
                return $candidate;
            }
        }

        return $toward;
    }

    private static function mix(string $first, string $second, float $amount): string
    {
        return self::hex(array_map(
            fn (int $a, int $b): float => $a * $amount + $b * (1 - $amount),
            self::channels($first),
            self::channels($second),
        ));
    }

    /** Rona yang sama dengan terang berbeda: dikali $factor, atau tepat $lightness. */
    private static function shade(string $color, ?float $factor, ?float $lightness = null): string
    {
        [$red, $green, $blue] = array_map(fn (int $channel): float => $channel / 255, self::channels($color));
        $max = max($red, $green, $blue);
        $min = min($red, $green, $blue);
        $range = $max - $min;
        $light = ($max + $min) / 2;
        $saturation = $range > 0 ? $range / (1 - abs(2 * $light - 1)) : 0;
        $hue = match (true) {
            $range <= 0 => 0,
            $max === $red => fmod(($green - $blue) / $range + 6, 6),
            $max === $green => ($blue - $red) / $range + 2,
            default => ($red - $green) / $range + 4,
        };

        if ($factor !== null) {
            $saturation *= .7;
        }

        $light = $lightness ?? $light * $factor;
        $chroma = (1 - abs(2 * $light - 1)) * min($saturation, 1);
        $channel = function (int $offset) use ($hue, $chroma, $light): float {
            $position = fmod($offset + $hue * 2, 12);

            return 255 * ($light - $chroma / 2 * max(-1, min($position - 3, 9 - $position, 1)));
        };

        return self::hex([$channel(0), $channel(8), $channel(4)]);
    }

    /** @return list<int> */
    private static function channels(string $color): array
    {
        return array_map(hexdec(...), str_split(substr($color, 1), 2));
    }

    /** @param array<int, float> $channels */
    private static function hex(array $channels): string
    {
        return '#'.implode('', array_map(fn (float $channel): string => sprintf('%02x', (int) round(max(0, min(255, $channel)))), $channels));
    }
}
