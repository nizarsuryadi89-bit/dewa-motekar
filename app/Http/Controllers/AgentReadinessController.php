<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Article;
use App\Models\Costume;
use App\Models\Division;
use App\Models\Event;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AgentReadinessController extends Controller
{
    public function sitemap(): Response
    {
        $now = now()->toAtomString();
        $settingUpdated = Setting::query()->value('updated_at');
        $defaultLastmod = $settingUpdated ? Carbon::parse($settingUpdated)->toAtomString() : $now;

        $urls = [
            ['loc' => route('home'), 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('about'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('contact'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('profile.index'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('profile.about'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('profile.structure'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('profile.vision-mission'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('profile.history'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('programs.index'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('programs.agenda'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('services.index'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('services.bintang-tamu'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('services.upacara-adat'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('services.sanggar-tari'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('costumes.index'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('staff.index'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('staff.sanggar'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('staff.manajemen'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('staff.karyawan'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('registration.create'), 'lastmod' => $defaultLastmod, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('privacy'), 'lastmod' => $defaultLastmod, 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => route('terms'), 'lastmod' => $defaultLastmod, 'changefreq' => 'yearly', 'priority' => '0.4'],
        ];

        $articles = Article::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->get(['slug', 'updated_at', 'published_at']);

        foreach ($articles as $article) {
            $lastmod = $article->updated_at ?? $article->published_at ?? now();
            $urls[] = [
                'loc' => route('article.show', $article->slug),
                'lastmod' => Carbon::parse($lastmod)->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$item['lastmod']}</lastmod>";
            $xml[] = "    <changefreq>{$item['changefreq']}</changefreq>";
            $xml[] = "    <priority>{$item['priority']}</priority>";
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml)."\n", 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    public function llmsTxt(): Response
    {
        return response($this->buildMarkdownSiteOverview(), 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
        ]);
    }

    public function serverCard(): JsonResponse
    {
        $baseUrl = rtrim(url('/'), '/');
        $setting = Setting::query()->first();
        $siteName = $setting?->site_name ?: 'Dewa Motekar';

        return response()->json([
            'name' => 'dewa-motekar',
            'version' => '1.0.0',
            'description' => "Official MCP server card for {$siteName} Cultural Arts Studio — providing structured studio information, training programs, schedules, events, and traditional costume rentals.",
            'protocolVersion' => '2025-03-26',
            'endpoint' => "{$baseUrl}/mcp",
            'url' => "{$baseUrl}/mcp",
            'documentationUrl' => "{$baseUrl}/llms.txt",
            'serverInfo' => [
                'name' => 'dewa-motekar',
                'title' => "{$siteName} Cultural Arts Studio",
                'version' => '1.0.0',
                'description' => "Official information, training schedules, cultural performances, events, and costume rentals for {$siteName}.",
            ],
            'transport' => [
                'type' => 'streamable-http',
                'endpoint' => "{$baseUrl}/mcp",
            ],
            'capabilities' => [
                'tools' => [
                    'listChanged' => false,
                ],
                'resources' => [
                    'subscribe' => false,
                    'listChanged' => false,
                ],
            ],
            'tools' => [
                [
                    'name' => 'get_studio_info',
                    'description' => 'Retrieve Dewa Motekar studio profile, contact details, social links, and operating schedules.',
                ],
                [
                    'name' => 'list_programs',
                    'description' => 'List Dewa Motekar cultural arts training programs and upcoming events.',
                ],
                [
                    'name' => 'list_costumes',
                    'description' => 'List available traditional costume rentals with pricing and stock status.',
                ],
            ],
            'resources' => [
                [
                    'uri' => "{$baseUrl}/llms.txt",
                    'name' => 'llms.txt',
                    'mimeType' => 'text/markdown',
                ],
                [
                    'uri' => "{$baseUrl}/sitemap.xml",
                    'name' => 'sitemap.xml',
                    'mimeType' => 'application/xml',
                ],
            ],
        ], 200, [
            'Access-Control-Allow-Origin' => '*',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function mcpEndpoint(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $method = (string) $request->input('method', 'initialize');
        $baseUrl = rtrim(url('/'), '/');

        if ($method === 'initialize') {
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => [
                    'protocolVersion' => '2025-03-26',
                    'serverInfo' => [
                        'name' => 'dewa-motekar',
                        'version' => '1.0.0',
                    ],
                    'capabilities' => [
                        'tools' => ['listChanged' => false],
                        'resources' => ['subscribe' => false, 'listChanged' => false],
                    ],
                ],
            ]);
        }

        if ($method === 'tools/list') {
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => [
                    'tools' => [
                        [
                            'name' => 'get_studio_info',
                            'description' => 'Retrieve Dewa Motekar studio profile, contact details, social links, and operating schedules.',
                            'inputSchema' => [
                                'type' => 'object',
                                'properties' => (object) [],
                            ],
                        ],
                        [
                            'name' => 'list_programs',
                            'description' => 'List Dewa Motekar cultural arts training programs and upcoming events.',
                            'inputSchema' => [
                                'type' => 'object',
                                'properties' => (object) [],
                            ],
                        ],
                        [
                            'name' => 'list_costumes',
                            'description' => 'List available traditional costume rentals with pricing and stock status.',
                            'inputSchema' => [
                                'type' => 'object',
                                'properties' => (object) [],
                            ],
                        ],
                    ],
                ],
            ]);
        }

        if ($method === 'tools/call') {
            $toolName = (string) $request->input('params.name', '');
            $payload = match ($toolName) {
                'get_studio_info' => $this->studioInfoData(),
                'list_programs' => [
                    'programs' => Program::query()->get(['title', 'slug', 'description'])->toArray(),
                    'events' => Event::query()->orderBy('event_date')->get(['name', 'event_date', 'location'])->toArray(),
                ],
                'list_costumes' => [
                    'costumes' => Costume::query()->get(['name', 'price', 'size', 'stock', 'is_available'])->toArray(),
                ],
                default => null,
            };

            if ($payload === null) {
                return response()->json([
                    'jsonrpc' => '2.0',
                    'id' => $id,
                    'error' => ['code' => -32601, 'message' => 'Tool not found'],
                ], 404);
            }

            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => [
                    'content' => [
                        ['type' => 'text', 'text' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
                    ],
                ],
            ]);
        }

        if ($method === 'resources/list') {
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => [
                    'resources' => [
                        ['uri' => "{$baseUrl}/llms.txt", 'name' => 'llms.txt', 'mimeType' => 'text/markdown'],
                        ['uri' => "{$baseUrl}/sitemap.xml", 'name' => 'sitemap.xml', 'mimeType' => 'application/xml'],
                    ],
                ],
            ]);
        }

        if ($method === 'resources/read') {
            $uri = (string) $request->input('params.uri', "{$baseUrl}/llms.txt");

            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => [
                    'contents' => [
                        [
                            'uri' => $uri,
                            'mimeType' => 'text/markdown',
                            'text' => $this->buildMarkdownSiteOverview(),
                        ],
                    ],
                ],
            ]);
        }

        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => ['code' => -32601, 'message' => 'Method not found'],
        ], 404);
    }

    public function about(): View
    {
        $setting = Setting::query()->first();

        return view('legal', [
            'pageType' => 'about',
            'title' => __('Tentang Kami'),
            'metaDescription' => __('Mengenal lebih dekat Sanggar Seni Budaya Dewa Motekar, visi, misi, dan layanan seni tradisi.'),
            'setting' => $setting,
        ]);
    }

    public function contact(): View
    {
        $setting = Setting::query()->first();

        return view('legal', [
            'pageType' => 'contact',
            'title' => __('Kontak Kami'),
            'metaDescription' => __('Hubungi Sanggar Seni Budaya Dewa Motekar melalui email, WhatsApp, atau kunjungi lokasi sanggar kami.'),
            'setting' => $setting,
        ]);
    }

    public function privacy(): View
    {
        $setting = Setting::query()->first();

        return view('legal', [
            'pageType' => 'privacy',
            'title' => __('Kebijakan Privasi'),
            'metaDescription' => __('Kebijakan privasi pengelolaan data anggota dan pengunjung situs resmi Dewa Motekar.'),
            'setting' => $setting,
        ]);
    }

    public function terms(): View
    {
        $setting = Setting::query()->first();

        return view('legal', [
            'pageType' => 'terms',
            'title' => __('Syarat & Ketentuan'),
            'metaDescription' => __('Syarat dan ketentuan layanan pelatihan, pertunjukan seni, serta penyewaan kostum Dewa Motekar.'),
            'setting' => $setting,
        ]);
    }

    public function buildMarkdownSiteOverview(): string
    {
        $setting = Setting::query()->first();
        $siteName = $setting?->site_name ?: 'Dewa Motekar';
        $motto = $setting?->getTranslation('motto') ?: 'Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif dalam menjawab tantangan global.';
        $email = $setting?->email ?: 'info@dewamotekar.zarnizar.com';
        $phone = $setting?->whatsapp_number ?: '+62 812-2463-2720';
        $address = $setting?->address ?: 'Tasikmalaya, Jawa Barat, Indonesia';

        $lines = [
            "# {$siteName}",
            '',
            "> {$motto}",
            '',
            "{$siteName} is an Indonesian traditional arts and culture studio (Sanggar Seni & Budaya) based in {$address}. We offer structured dance and traditional music training, Sundanese traditional ceremonies, guest stage performances, and traditional costume rentals.",
            '',
            '- Website: '.route('home'),
            "- Email: {$email}",
            "- Phone / WhatsApp: {$phone}",
            "- Location: {$address}",
        ];

        $socials = array_filter([
            'Instagram' => $setting?->instagram_url,
            'YouTube' => $setting?->youtube_url,
            'Facebook' => $setting?->facebook_url,
        ]);

        foreach ($socials as $label => $socialUrl) {
            $lines[] = "- {$label}: {$socialUrl}";
        }

        $lines[] = '';
        $lines[] = '## Core Pages';
        $lines[] = '- [Home]('.route('home').'): Main landing page featuring studio highlights, latest news, schedules, events, achievements, and gallery.';
        $lines[] = '- [About Us]('.route('about').'): Studio overview, mission, vision, and cultural background.';
        $lines[] = '- [Company Profile]('.route('profile.index').'): Detailed organizational profile, history, and structure.';
        $lines[] = '- [Training Programs]('.route('programs.index').'): Cultural arts training programs and classes.';
        $lines[] = '- [Event Agenda]('.route('programs.agenda').'): Upcoming cultural events and studio agenda.';
        $lines[] = '- [Services]('.route('services.index').'): Guest performances, traditional ceremonies, and dance studio services.';
        $lines[] = '- [Costume Rental]('.route('costumes.index').'): Traditional and modern costume catalog with daily rental pricing.';
        $lines[] = '- [Member Registration]('.route('registration.create').'): Online registration form for prospective studio members.';
        $lines[] = '- [Contact Us]('.route('contact').'): Direct contact details including email, phone/WhatsApp, and studio location.';

        $divisions = Division::query()->get();
        if ($divisions->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Art Divisions';
            foreach ($divisions as $division) {
                $desc = trim(strip_tags((string) $division->getTranslation('description')));
                $lines[] = "- **{$division->getTranslation('name')}**".($desc !== '' ? ": {$desc}" : '');
            }
        }

        $costumes = Costume::query()->get();
        if ($costumes->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Costume Rental Pricing';
            foreach ($costumes as $costume) {
                $price = 'Rp '.number_format((float) $costume->price, 0, ',', '.').'/day';
                $availability = ($costume->is_available && $costume->stock > 0) ? 'Available' : 'Unavailable';
                $lines[] = "- [{$costume->getTranslation('name')}](".route('costumes.index')."): {$price} ({$availability})";
            }
        }

        $services = Service::query()->where('is_available', true)->get();
        if ($services->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Cultural Services';
            foreach ($services as $service) {
                $priceText = $service->price ? ' — Rp '.number_format((float) $service->price, 0, ',', '.') : '';
                $lines[] = "- [{$service->getTranslation('name')}](".route('services.index')."){$priceText}";
            }
        }

        $schedules = Schedule::query()->where('is_active', true)->get();
        if ($schedules->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Training Schedule';
            foreach ($schedules as $schedule) {
                $start = Carbon::parse($schedule->start_time)->format('H:i');
                $end = Carbon::parse($schedule->end_time)->format('H:i');
                $location = $schedule->getTranslation('location') ?: $address;
                $lines[] = "- {$schedule->day}, {$start}-{$end}: {$schedule->getTranslation('activity')} ({$location})";
            }
        }

        $events = Event::query()->orderBy('event_date')->take(5)->get();
        if ($events->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Upcoming Events';
            foreach ($events as $event) {
                $lines[] = "- [{$event->getTranslation('name')}](".route('programs.agenda')."): {$event->event_date} — {$event->getTranslation('location')}";
            }
        }

        $articles = Article::query()->where('is_published', true)->orderByDesc('published_at')->take(5)->get();
        if ($articles->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Latest News';
            foreach ($articles as $article) {
                $lines[] = "- [{$article->getTranslation('title')}](".route('article.show', $article->slug).')';
            }
        }

        $achievements = Achievement::query()->orderByDesc('year')->take(5)->get();
        if ($achievements->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Achievements';
            foreach ($achievements as $achievement) {
                $org = $achievement->getTranslation('organizer');
                $lines[] = "- {$achievement->year}: {$achievement->getTranslation('title')}".($org ? " ({$org})" : '');
            }
        }

        $lines[] = '';
        $lines[] = '## Legal & Machine-Readable Endpoints';
        $lines[] = '- [Privacy Policy]('.route('privacy').'): How Dewa Motekar handles member and visitor data.';
        $lines[] = '- [Terms & Conditions]('.route('terms').'): Terms governing studio membership, performances, and costume rentals.';
        $lines[] = '- [XML Sitemap]('.route('sitemap').'): Machine-readable sitemap listing all public pages.';
        $lines[] = '- [MCP Server Card]('.route('mcp.server-card').'): SEP-1649 MCP discovery document.';

        return implode("\n", $lines)."\n";
    }

    /**
     * @return array<string, mixed>
     */
    private function studioInfoData(): array
    {
        $setting = Setting::query()->first();

        return [
            'name' => $setting?->site_name ?: 'Dewa Motekar',
            'motto' => $setting?->getTranslation('motto'),
            'email' => $setting?->email ?: 'info@dewamotekar.zarnizar.com',
            'phone' => $setting?->whatsapp_number ?: '+62 812-2463-2720',
            'address' => $setting?->address ?: 'Tasikmalaya, Jawa Barat, Indonesia',
            'website' => route('home'),
            'schedules' => Schedule::query()->where('is_active', true)->get(['day', 'start_time', 'end_time', 'activity', 'location'])->toArray(),
        ];
    }
}
