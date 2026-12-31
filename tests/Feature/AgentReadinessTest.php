<?php

use Database\Factories\HeroSliderFactory;
use Database\Factories\SettingFactory;

beforeEach(function (): void {
    $this->withoutVite();
});

test('sitemap xml is valid and lists public pages with lastmod dates', function (): void {
    $response = $this->get('/sitemap.xml')
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'application/xml; charset=utf-8');

    $xml = simplexml_load_string((string) $response->getContent());
    expect($xml)->not->toBeFalse();
    expect(count($xml->url))->toBeGreaterThanOrEqual(15);

    $locs = [];
    foreach ($xml->url as $url) {
        $locs[] = (string) $url->loc;
        expect((string) $url->lastmod)->not->toBeEmpty();
    }

    expect($locs)->toContain(route('home'))
        ->toContain(route('about'))
        ->toContain(route('contact'))
        ->toContain(route('privacy'))
        ->toContain(route('terms'));
});

test('robots txt declares sitemap and content signals', function (): void {
    $robots = file_get_contents(public_path('robots.txt'));

    expect($robots)->toContain('Sitemap: https://dewamotekar.zarnizar.com/sitemap.xml')
        ->toContain('Content-Signal:');
});

test('llms txt is served and well-formed markdown', function (): void {
    $response = $this->get('/llms.txt')
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'text/markdown; charset=utf-8');

    $body = (string) $response->getContent();

    expect($body)->toContain('# ')
        ->toContain('> ')
        ->toContain('## Core Pages')
        ->toContain('- [Home](')
        ->toContain('/sitemap.xml');
});

test('mcp server card is published at well-known endpoint', function (): void {
    $response = $this->get('/.well-known/mcp/server-card.json')
        ->assertSuccessful()
        ->assertHeader('Access-Control-Allow-Origin', '*')
        ->assertJsonStructure([
            'name',
            'version',
            'endpoint',
            'capabilities' => ['tools', 'resources'],
            'serverInfo' => ['name', 'version'],
            'transport' => ['type', 'endpoint'],
        ]);

    expect($response->json('name'))->toBe('dewa-motekar')
        ->and(file_get_contents(base_path('.htaccess')))->toContain('!^/\.well-known(/|$)');
});

test('mcp json-rpc endpoint handles initialize and tools list', function (): void {
    $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'initialize',
    ])->assertSuccessful()->assertJsonPath('result.serverInfo.name', 'dewa-motekar');

    $this->postJson('/mcp', [
        'jsonrpc' => '2.0',
        'id' => 2,
        'method' => 'tools/list',
    ])->assertSuccessful()->assertJsonCount(3, 'result.tools');
});

test('homepage includes metadata, single h1, json-ld, trust links, contact, webmcp, and link headers', function (): void {
    SettingFactory::new()->create([
        'site_name' => 'Dewa Motekar',
        'email' => 'dewamotekar@gmail.com',
        'whatsapp_number' => '+62 812-2463-2720',
        'address' => 'Tasikmalaya',
        'instagram_url' => 'https://www.instagram.com/dewamotekar_pro/?hl=id',
        'youtube_url' => 'https://www.youtube.com/@DewaMotekar_pro',
    ]);
    HeroSliderFactory::new()->create(['title' => 'Slide Satu', 'sort_order' => 1]);
    HeroSliderFactory::new()->create(['title' => 'Slide Dua', 'sort_order' => 2]);

    $response = $this->get('/')->assertSuccessful();
    $html = (string) $response->getContent();

    // Link & Vary headers
    expect((string) $response->headers->get('Link'))
        ->toContain('/llms.txt>; rel="describedby"')
        ->toContain('/sitemap.xml>; rel="sitemap"')
        ->toContain('/.well-known/mcp/server-card.json>; rel="service-desc"');
    expect(strtolower((string) $response->headers->get('Vary')))->toContain('accept');

    // Head metadata
    expect($html)->toContain('<meta name="description"')
        ->toContain('<link rel="canonical"');

    // Exactly one H1
    preg_match_all('/<h1\b[^>]*>/i', $html, $h1Matches);
    expect(count($h1Matches[0]))->toBe(1);

    // JSON-LD structured data
    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/is', $html, $jsonLdMatches);
    expect(count($jsonLdMatches[1]))->toBeGreaterThanOrEqual(2);

    $types = [];
    $hasSameAs = false;
    $hasContact = false;

    foreach ($jsonLdMatches[1] as $rawJson) {
        $decoded = json_decode($rawJson, true);
        expect($decoded)->toBeArray();

        foreach ($decoded['@graph'] ?? [] as $node) {
            foreach ((array) ($node['@type'] ?? []) as $type) {
                $types[] = $type;
            }
            if (! empty($node['sameAs'])) {
                $hasSameAs = true;
            }
            if (! empty($node['email']) && ! empty($node['telephone'])) {
                $hasContact = true;
            }
        }
    }

    expect($types)->toContain('LocalBusiness')
        ->toContain('Organization')
        ->toContain('WebSite')
        ->toContain('WebPage')
        ->toContain('Service');
    expect($hasSameAs)->toBeTrue();
    expect($hasContact)->toBeTrue();

    // Trust anchors & machine-readable contact
    expect($html)->toContain(route('about'))
        ->toContain(route('contact'))
        ->toContain(route('privacy'))
        ->toContain(route('terms'))
        ->toContain('mailto:dewamotekar@gmail.com')
        ->toContain('tel:+6281224632720');

    // WebMCP imperative & declarative support
    expect($html)->toContain('navigator.modelContext.registerTool')
        ->toContain('toolname="search_dewa_motekar_programs"');
});

test('homepage serves markdown when agent sends accept text markdown header', function (): void {
    $response = $this->withHeaders(['Accept' => 'text/markdown'])
        ->get('/')
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'text/markdown; charset=utf-8');

    expect((string) $response->getContent())
        ->toContain('# Dewa Motekar')
        ->toContain('## Core Pages');
});

test('about contact privacy and terms pages render with a single h1', function (string $path): void {
    $response = $this->get($path)->assertSuccessful();
    preg_match_all('/<h1\b[^>]*>/i', (string) $response->getContent(), $h1Matches);

    expect(count($h1Matches[0]))->toBe(1);
})->with(['/about', '/contact', '/privacy-policy', '/terms']);
