<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PwaController extends Controller
{
    public function manifest(): Response
    {
        $setting = $this->resolveSetting();
        $siteName = $setting?->site_name ?: 'Dewa Motekar';
        $description = $setting?->getTranslation('motto')
            ?: 'Sanggar Seni & Budaya Dewa Motekar — Pelatihan tari tradisi, karawitan, upacara adat, dan sewa kostum.';
        $version = $setting?->updated_at?->timestamp ?? 1;

        $manifest = [
            'id' => '/',
            'name' => $siteName,
            'short_name' => mb_substr($siteName, 0, 20),
            'description' => $description,
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait-primary',
            'lang' => app()->getLocale(),
            'background_color' => '#4c0f1b',
            'theme_color' => '#9e1b32',
            'categories' => ['arts', 'culture', 'education', 'entertainment'],
            'icons' => [
                [
                    'src' => "/pwa/icon/192?v={$version}",
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
                [
                    'src' => "/pwa/icon/512?v={$version}",
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any',
                ],
                [
                    'src' => "/pwa/icon/maskable?v={$version}",
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'maskable',
                ],
            ],
            'shortcuts' => [
                [
                    'name' => 'Daftar Member',
                    'short_name' => 'Daftar',
                    'url' => '/daftar',
                ],
                [
                    'name' => 'Sewa Kostum',
                    'short_name' => 'Kostum',
                    'url' => '/sewa-kostum',
                ],
                [
                    'name' => 'Program & Agenda',
                    'short_name' => 'Program',
                    'url' => '/program',
                ],
                [
                    'name' => 'Panel Admin',
                    'short_name' => 'Admin',
                    'url' => '/admin',
                ],
            ],
        ];

        return response(
            json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
            200,
            [
                'Content-Type' => 'application/manifest+json; charset=utf-8',
                'Cache-Control' => 'public, max-age=3600',
            ],
        );
    }

    public function icon(string $variant): Response|BinaryFileResponse
    {
        $spec = match ($variant) {
            '192' => ['size' => 192, 'maskable' => false, 'fallback' => 'icons/icon-192.png'],
            '512' => ['size' => 512, 'maskable' => false, 'fallback' => 'icons/icon-512.png'],
            'maskable' => ['size' => 512, 'maskable' => true, 'fallback' => 'icons/icon-512-maskable.png'],
            'apple' => ['size' => 180, 'maskable' => false, 'fallback' => 'icons/apple-touch-icon.png'],
            default => abort(404),
        };

        $setting = $this->resolveSetting();

        if (
            $setting?->logo
            && function_exists('imagecreatefromstring')
            && Storage::disk('public')->exists($setting->logo)
        ) {
            $binary = Storage::disk('public')->get($setting->logo);
            $rendered = $this->renderPngIcon($binary, $spec['size'], $spec['maskable']);

            if ($rendered !== null) {
                return response($rendered, 200, [
                    'Content-Type' => 'image/png',
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        }

        $fallbackPath = public_path($spec['fallback']);
        abort_unless(is_file($fallbackPath), 404);

        return response()->file($fallbackPath, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function offline(): View
    {
        return view('offline', [
            'setting' => $this->resolveSetting(),
        ]);
    }

    private function resolveSetting(): ?Setting
    {
        try {
            if (Schema::hasTable('settings')) {
                return Setting::first();
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    private function renderPngIcon(string $binary, int $size, bool $maskable): ?string
    {
        $source = @imagecreatefromstring($binary);

        if ($source === false) {
            return null;
        }

        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);

        if ($srcWidth <= 0 || $srcHeight <= 0) {
            imagedestroy($source);

            return null;
        }

        $canvas = imagecreatetruecolor($size, $size);

        if ($canvas === false) {
            imagedestroy($source);

            return null;
        }

        imagealphablending($canvas, true);
        imagesavealpha($canvas, true);

        if ($maskable) {
            $bg = imagecolorallocate($canvas, 76, 15, 27); // #4c0f1b Crimson Deep
            imagefill($canvas, 0, 0, $bg);
            $innerSize = (int) round($size * 0.76);
            $offset = (int) round(($size - $innerSize) / 2);
            imagecopyresampled($canvas, $source, $offset, $offset, 0, 0, $innerSize, $innerSize, $srcWidth, $srcHeight);
        } else {
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefill($canvas, 0, 0, $transparent);
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $size, $size, $srcWidth, $srcHeight);
        }

        ob_start();
        imagepng($canvas, null, 6);
        $png = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        return is_string($png) && $png !== '' ? $png : null;
    }
}
