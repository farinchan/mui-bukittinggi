<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\Kajian;
use App\Models\MuiKecamatan;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\OrganisasiOtonom;
use App\Models\Pengumuman;
use App\Models\Profile;
use App\Models\SettingWebsite;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = Cache::remember('seo.sitemap.xml', now()->addHours(2), function () {
            $urls = [];

            $pushUrl = function (
                string $loc,
                ?string $lastmod = null,
                string $changefreq = 'weekly',
                string $priority = '0.7',
                ?string $image = null,
                ?string $imageTitle = null
            ) use (&$urls) {
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => $lastmod,
                    'changefreq' => $changefreq,
                    'priority' => $priority,
                    'image' => $image,
                    'image_title' => $imageTitle,
                ];
            };

            // Halaman utama & statis
            $pushUrl(route('home'), now()->toAtomString(), 'daily', '1.0');
            $pushUrl(route('welcome.speech'), null, 'monthly', '0.7');
            $pushUrl(route('news'), null, 'daily', '0.9');
            $pushUrl(route('kajian'), null, 'daily', '0.9');
            $pushUrl(route('asset'), null, 'weekly', '0.7');
            $pushUrl(route('keanggotaan'), null, 'weekly', '0.8');
            $pushUrl(route('contact'), null, 'monthly', '0.7');

            // Profil Lembaga
            Profile::query()->select(['slug', 'updated_at'])->get()->each(function ($item) use ($pushUrl) {
                $pushUrl(route('profile', $item->slug), $item->updated_at?->toAtomString(), 'monthly', '0.8');
            });

            // Kategori Berita
            NewsCategory::query()->select(['slug', 'updated_at'])->get()->each(function ($item) use ($pushUrl) {
                $pushUrl(route('news.category', $item->slug), $item->updated_at?->toAtomString(), 'weekly', '0.7');
            });

            // Berita Terbit
            News::query()
                ->where('status', 'published')
                ->latest('updated_at')
                ->get(['slug', 'title', 'thumbnail', 'updated_at'])
                ->each(function ($item) use ($pushUrl) {
                    $img = $item->thumbnail ? $item->getThumbnail() : null;
                    $pushUrl(route('news.detail', $item->slug), $item->updated_at?->toAtomString(), 'weekly', '0.8', $img, $item->title);
                });

            // Kajian Terbit
            Kajian::query()
                ->where('status', 'published')
                ->latest('updated_at')
                ->get(['slug', 'title', 'thumbnail', 'updated_at'])
                ->each(function ($item) use ($pushUrl) {
                    $img = $item->thumbnail ? $item->getThumbnail() : null;
                    $pushUrl(route('kajian.detail', $item->slug), $item->updated_at?->toAtomString(), 'weekly', '0.8', $img, $item->title);
                });

            // Pengumuman Aktif
            Pengumuman::query()
                ->where('is_active', true)
                ->latest('updated_at')
                ->get(['slug', 'title', 'image', 'updated_at'])
                ->each(function ($item) use ($pushUrl) {
                    $img = $item->image ? $item->getImage() : null;
                    $pushUrl(route('pengumuman.detail', $item->slug), $item->updated_at?->toAtomString(), 'weekly', '0.7', $img, $item->title);
                });

            // Agenda / Event Aktif
            Event::query()
                ->where('is_active', true)
                ->latest('updated_at')
                ->get(['slug', 'title', 'image', 'updated_at'])
                ->each(function ($item) use ($pushUrl) {
                    $img = $item->image ? $item->getThumbnail() : null;
                    $pushUrl(route('event.detail', $item->slug), $item->updated_at?->toAtomString(), 'weekly', '0.7', $img, $item->title);
                });

            // Album Galeri
            GalleryAlbum::query()
                ->latest('updated_at')
                ->get(['slug', 'title', 'thumbnail', 'updated_at'])
                ->each(function ($item) use ($pushUrl) {
                    $img = $item->thumbnail ? $item->getThumbnail() : null;
                    $pushUrl(route('gallery.detail', $item->slug), $item->updated_at?->toAtomString(), 'monthly', '0.6', $img, $item->title);
                });

            // Komisi MUI
            OrganisasiOtonom::query()->select(['slug', 'updated_at'])->get()->each(function ($item) use ($pushUrl) {
                $pushUrl(route('ortom', $item->slug), $item->updated_at?->toAtomString(), 'monthly', '0.7');
            });

            // MUI Kecamatan
            MuiKecamatan::query()->select(['slug', 'updated_at'])->get()->each(function ($item) use ($pushUrl) {
                $pushUrl(route('mui-kecamatan', $item->slug), $item->updated_at?->toAtomString(), 'monthly', '0.7');
            });

            // Keanggotaan Aktif
            User::query()
                ->where('status', '1')
                ->get(['id', 'updated_at'])
                ->each(function ($item) use ($pushUrl) {
                    $pushUrl(route('keanggotaan.detail', $item->id), $item->updated_at?->toAtomString(), 'monthly', '0.5');
                });

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">',
            ];

            foreach ($urls as $u) {
                $lines[] = '  <url>';
                $lines[] = '    <loc>' . e($u['loc']) . '</loc>';
                if (!empty($u['lastmod'])) {
                    $lines[] = '    <lastmod>' . e($u['lastmod']) . '</lastmod>';
                }
                $lines[] = '    <changefreq>' . e($u['changefreq']) . '</changefreq>';
                $lines[] = '    <priority>' . e($u['priority']) . '</priority>';
                if (!empty($u['image'])) {
                    $lines[] = '    <image:image>';
                    $lines[] = '      <image:loc>' . e($u['image']) . '</image:loc>';
                    if (!empty($u['image_title'])) {
                        $lines[] = '      <image:title>' . e($u['image_title']) . '</image:title>';
                    }
                    $lines[] = '    </image:image>';
                }
                $lines[] = '  </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /management',
            'Disallow: /management/',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /visit',
            '',
            'Sitemap: ' . route('seo.sitemap'),
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    public function rss(): Response
    {
        $xml = Cache::remember('seo.rss.xml', now()->addHour(), function () {
            $setting = SettingWebsite::query()->first();
            $siteName = $setting?->name ?? 'Majelis Ulama Indonesia Kota Bukittinggi';
            $siteDesc = Str::limit(strip_tags((string) ($setting?->about ?? 'Portal resmi Majelis Ulama Indonesia Kota Bukittinggi.')), 220);

            $newsItems = News::query()
                ->with('category')
                ->where('status', 'published')
                ->latest('created_at')
                ->limit(20)
                ->get();

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">',
                '  <channel>',
                '    <title>' . e($siteName) . '</title>',
                '    <link>' . e(route('home')) . '</link>',
                '    <description>' . e($siteDesc) . '</description>',
                '    <language>id-ID</language>',
                '    <atom:link href="' . e(route('seo.rss')) . '" rel="self" type="application/rss+xml" />',
            ];

            foreach ($newsItems as $item) {
                $link = route('news.detail', $item->slug);
                $excerpt = Str::limit(trim(strip_tags((string) $item->content)), 300);

                $lines[] = '    <item>';
                $lines[] = '      <title>' . e($item->title) . '</title>';
                $lines[] = '      <link>' . e($link) . '</link>';
                $lines[] = '      <guid isPermaLink="true">' . e($link) . '</guid>';
                if ($item->created_at) {
                    $lines[] = '      <pubDate>' . e($item->created_at->toRssString()) . '</pubDate>';
                }
                if ($item->category?->name) {
                    $lines[] = '      <category>' . e($item->category->name) . '</category>';
                }
                $lines[] = '      <description>' . e($excerpt) . '</description>';
                $lines[] = '    </item>';
            }

            $lines[] = '  </channel>';
            $lines[] = '</rss>';

            return implode("\n", $lines);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=utf-8',
        ]);
    }
}
