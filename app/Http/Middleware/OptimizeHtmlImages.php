<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizeHtmlImages
{
    /** @var array<string, array{0:int,1:int}|null> */
    private static array $dimensionCache = [];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            ! $request->isMethod('GET')
            || $request->is('admin', 'admin/*', 'sitemap.xml', 'llms.txt')
            || $response->getStatusCode() !== 200
        ) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if ($contentType !== '' && ! str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (! is_string($html) || ! str_contains($html, '<img')) {
            return $response;
        }

        $baseUrl = rtrim($request->getBaseUrl(), '/');
        $imgIndex = 0;

        $optimized = preg_replace_callback('/<img\b([^>]*?)(\s*\/?)>/is', function (array $matches) use (&$imgIndex, $baseUrl): string {
            $attrs = $matches[1];
            $closing = $matches[2];
            $imgIndex++;

            $hasTitle = (bool) preg_match('/\btitle\s*=/i', $attrs);
            $hasLoading = (bool) preg_match('/\bloading\s*=/i', $attrs);
            $hasWidth = (bool) preg_match('/\bwidth\s*=/i', $attrs);
            $hasHeight = (bool) preg_match('/\bheight\s*=/i', $attrs);

            $src = '';
            if (preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/is', $attrs, $srcMatch)) {
                $src = html_entity_decode($srcMatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }

            $alt = '';
            if (preg_match('/\balt\s*=\s*(["\'])(.*?)\1/is', $attrs, $altMatch)) {
                $alt = trim(html_entity_decode($altMatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }

            $additions = '';

            // 1. Add loading, decoding, and fetchpriority attributes for Core Web Vitals (LCP)
            if (! $hasLoading) {
                $loadingValue = $imgIndex <= 2 ? 'eager' : 'lazy';
                $additions .= ' loading="' . $loadingValue . '"';
            }
            if (! preg_match('/\bdecoding\s*=/i', $attrs)) {
                $additions .= ' decoding="' . ($imgIndex <= 2 ? 'sync' : 'async') . '"';
            }
            if ($imgIndex === 2 && ! preg_match('/\bfetchpriority\s*=/i', $attrs)) {
                $additions .= ' fetchpriority="high"';
            }

            // 2. Add title attribute from alt text or clean filename fallback
            if (! $hasTitle) {
                $title = $alt !== '' ? $alt : $this->humanizeFilename($src);
                $additions .= ' title="' . e($title) . '"';
            }

            // 3. Add real intrinsic width & height attributes from local file
            if (! $hasWidth || ! $hasHeight) {
                $dims = $this->resolveDimensions($src, $baseUrl);
                if ($dims !== null) {
                    if (! $hasWidth) {
                        $additions .= ' width="' . $dims[0] . '"';
                    }
                    if (! $hasHeight) {
                        $additions .= ' height="' . $dims[1] . '"';
                    }
                }
            }

            return '<img' . $attrs . $additions . $closing . '>';
        }, $html);

        if (is_string($optimized)) {
            $response->setContent($optimized);
        }

        return $response;
    }

    /**
     * @return array{0:int,1:int}|null
     */
    private function resolveDimensions(string $src, string $baseUrl): ?array
    {
        if ($src === '' || str_starts_with($src, 'data:') || str_starts_with($src, 'blob:')) {
            return null;
        }

        $path = parse_url($src, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            return null;
        }

        if ($baseUrl !== '' && str_starts_with($path, $baseUrl . '/')) {
            $path = substr($path, strlen($baseUrl));
        }

        $fullPath = public_path(ltrim($path, '/'));
        if (array_key_exists($fullPath, self::$dimensionCache)) {
            return self::$dimensionCache[$fullPath];
        }

        if (! is_file($fullPath)) {
            return self::$dimensionCache[$fullPath] = null;
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            $svg = (string) @file_get_contents($fullPath, false, null, 0, 2048);
            $w = 0;
            $h = 0;

            if (preg_match('/\bviewBox\s*=\s*["\']\s*[-\d.]+\s+[-\d.]+\s+([\d.]+)\s+([\d.]+)\s*["\']/i', $svg, $vb)) {
                $w = (int) round((float) $vb[1]);
                $h = (int) round((float) $vb[2]);
            }

            if (($w <= 0 || $h <= 0) && preg_match('/\bwidth\s*=\s*["\']([\d.]+)(?:px)?["\']/i', $svg, $wm) && preg_match('/\bheight\s*=\s*["\']([\d.]+)(?:px)?["\']/i', $svg, $hm)) {
                $w = (int) round((float) $wm[1]);
                $h = (int) round((float) $hm[1]);
            }

            return self::$dimensionCache[$fullPath] = ($w > 0 && $h > 0) ? [$w, $h] : null;
        }

        $info = @getimagesize($fullPath);
        if (is_array($info) && ($info[0] ?? 0) > 0 && ($info[1] ?? 0) > 0) {
            return self::$dimensionCache[$fullPath] = [(int) $info[0], (int) $info[1]];
        }

        return self::$dimensionCache[$fullPath] = null;
    }

    private function humanizeFilename(string $src): string
    {
        $path = (string) (parse_url($src, PHP_URL_PATH) ?: '');
        $name = pathinfo($path, PATHINFO_FILENAME);

        // If filename is empty or looks like a UUID/random hash, use clean brand label
        if ($name === '' || preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-/i', $name) || preg_match('/^[A-Za-z0-9]{24,}$/', $name)) {
            return '247Marketing';
        }

        $clean = trim(preg_replace('/[-_]+/', ' ', $name) ?? '');

        return $clean !== '' ? ucfirst($clean) : '247Marketing';
    }
}
