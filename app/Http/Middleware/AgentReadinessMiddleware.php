<?php

namespace App\Http\Middleware;

use App\Http\Controllers\AgentReadinessController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgentReadinessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $isPublicGet = $request->isMethod('GET')
            && ! $request->is('admin', 'admin/*', 'livewire/*', 'filament/*', 'sitemap.xml', 'llms.txt', '.well-known/*', 'mcp', 'lang/*', 'up');

        if ($isPublicGet && $this->prefersMarkdown($request)) {
            if ($request->path() === '/') {
                $markdown = app(AgentReadinessController::class)->buildMarkdownSiteOverview();

                return $this->attachDiscoveryHeaders(
                    response($markdown, 200, ['Content-Type' => 'text/markdown; charset=utf-8']),
                    $request
                );
            }

            $response = $next($request);
            if ($response->getStatusCode() === 200 && str_contains((string) $response->headers->get('Content-Type', ''), 'text/html')) {
                $markdown = $this->htmlToMarkdown((string) $response->getContent(), $request->fullUrl());

                return $this->attachDiscoveryHeaders(
                    response($markdown, 200, ['Content-Type' => 'text/markdown; charset=utf-8']),
                    $request
                );
            }

            return $response;
        }

        $response = $next($request);

        if ($isPublicGet && str_contains((string) $response->headers->get('Content-Type', ''), 'text/html')) {
            return $this->attachDiscoveryHeaders($response, $request);
        }

        return $response;
    }

    private function prefersMarkdown(Request $request): bool
    {
        $accept = strtolower((string) $request->header('Accept', ''));
        if ($accept === '' || ! str_contains($accept, 'text/markdown')) {
            return false;
        }

        $markdownQ = $this->qualityFor($accept, 'text/markdown');
        $htmlQ = $this->qualityFor($accept, 'text/html');

        return $markdownQ >= $htmlQ && $markdownQ > 0.0;
    }

    private function qualityFor(string $accept, string $mime): float
    {
        foreach (explode(',', $accept) as $part) {
            $segments = array_map('trim', explode(';', trim($part)));
            if (($segments[0] ?? '') !== $mime) {
                continue;
            }

            foreach (array_slice($segments, 1) as $param) {
                if (str_starts_with($param, 'q=')) {
                    return (float) substr($param, 2);
                }
            }

            return 1.0;
        }

        return 0.0;
    }

    private function attachDiscoveryHeaders(Response $response, Request $request): Response
    {
        $baseUrl = rtrim($request->getSchemeAndHttpHost(), '/');
        $links = [
            "<{$baseUrl}/llms.txt>; rel=\"describedby\"; type=\"text/markdown\"",
            "<{$baseUrl}/sitemap.xml>; rel=\"sitemap\"; type=\"application/xml\"",
            "<{$baseUrl}/.well-known/mcp/server-card.json>; rel=\"service-desc\"; type=\"application/json\"",
        ];

        $response->headers->set('Link', implode(', ', $links));

        $vary = (string) $response->headers->get('Vary', '');
        if (! str_contains(strtolower($vary), 'accept')) {
            $response->headers->set('Vary', $vary !== '' ? "{$vary}, Accept" : 'Accept');
        }

        return $response;
    }

    private function htmlToMarkdown(string $html, string $url): string
    {
        $title = 'Dewa Motekar';
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $titleMatch)) {
            $title = html_entity_decode(trim(strip_tags($titleMatch[1])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        $body = $html;
        if (preg_match('/<main[^>]*>(.*?)<\/main>/is', $html, $mainMatch)) {
            $body = $mainMatch[1];
        }

        $body = preg_replace('/<(script|style|noscript|svg)[^>]*>.*?<\/\1>/is', '', $body) ?? $body;
        $body = preg_replace('/<h1[^>]*>(.*?)<\/h1>/is', "\n# $1\n", $body) ?? $body;
        $body = preg_replace('/<h2[^>]*>(.*?)<\/h2>/is', "\n## $1\n", $body) ?? $body;
        $body = preg_replace('/<h3[^>]*>(.*?)<\/h3>/is', "\n### $1\n", $body) ?? $body;
        $body = preg_replace('/<li[^>]*>(.*?)<\/li>/is', "- $1\n", $body) ?? $body;
        $body = preg_replace('/<(p|div|tr|section|article)[^>]*>/i', "\n", $body) ?? $body;
        $text = html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;

        return "# {$title}\n\nSource: {$url}\n\n".trim($text)."\n";
    }
}
