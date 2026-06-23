<?php

/*
 * This file is part of the CLIENTXCMS project.
 * It is the property of the CLIENTXCMS association.
 *
 * Personal and non-commercial use of this source code is permitted.
 * However, any use in a project that generates profit (directly or indirectly),
 * or any reuse for commercial purposes, requires prior authorization from CLIENTXCMS.
 *
 * To request permission or for more information, please contact our support:
 * https://clientxcms.com/client/support
 *
 * Learn more about CLIENTXCMS License at:
 * https://clientxcms.com/eula
 *
 * Year: 2025
 */

namespace App\Services\Core;

use Illuminate\Support\Facades\Cache;

class SeoService
{
    private array $local = [];

    private array $pageMeta = [];

    private array $jsonLd = [];

    public function addJsonLd(array $schema): void
    {
        $this->jsonLd[] = $schema;
    }

    public function renderJsonLd(): string
    {
        $output = '';
        foreach ($this->jsonLd as $schema) {
            $output .= '<script type="application/ld+json">'
                . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                . '</script>';
        }

        return $output;
    }

    public function setPageMeta(string $title = '', string $description = '', string $image = ''): void
    {
        if ($title !== '')       $this->pageMeta['title']       = $title;
        if ($description !== '') $this->pageMeta['description'] = $description;
        if ($image !== '')       $this->pageMeta['image']       = $image;
    }

    public function addHead(string $content, string $context = 'front'): void
    {
        $head = $this->get('seo_head_'.$context);
        $head .= $content;
        Cache::put('seo_head_'.$context, $head);
        $this->put('seo_head_'.$context, $head);
    }

    public function replaceInHead(string $search, string $replace, string $context = 'front'): void
    {
        $head = $this->get('seo_head_'.$context);
        $head = str_replace($search, $replace, $head);
        $this->put('seo_head_'.$context, $head);
    }

    public function replaceInFooter(string $search, string $replace, string $context = 'front'): void
    {
        $footer = $this->get('seo_footer');
        $footer = str_replace($search, $replace, $footer);
        $this->put('seo_footer', $footer);
    }

    public function replaceInHeader(string $search, string $replace, string $context = 'front'): void
    {
        $header = $this->get('seo_header_'.$context);
        $header = str_replace($search, $replace, $header);
        $this->put('seo_header_'.$context, $header);
    }

    public function addFooter(string $content, string $context = 'front'): void
    {
        $footer = $this->get('seo_footer_'.$context);
        $footer .= $content;
        $this->put('seo_footer_'.$context, $footer);
    }

    public function addHeader(string $content, string $context = 'front'): void
    {
        $header = $this->get('seo_header_'.$context);
        $header .= $content;
        $this->put('seo_header_'.$context, $header);
    }

    public function addFooterIfNotExists(string $content, string $context = 'front'): void
    {
        $footer = $this->get('seo_footer_'.$context);
        if (str_contains($footer, $content) === false) {
            $footer .= $content;
            $this->put('seo_footer_'.$context, $footer);
        }
    }

    public function addHeadIfNotExists(string $content, string $context = 'front'): void
    {
        $head = $this->get('seo_head_'.$context);
        if (str_contains($head, $content) === false) {
            $head .= $content;
            $this->put('seo_head_'.$context, $head);
        }
    }

    public function addHeaderIfNotExists(string $search, string $content, string $context = 'front'): void
    {
        $head = $this->get('seo_header_'.$context);
        if (str_contains($head, $search) === false) {
            $head .= $content;
            $this->put('seo_header_'.$context, $head);
        }
    }

    public function head(string $context = 'front', ?string $append = null): string
    {
        return $this->get('seo_head_'.$context, $this->generateHead($append)).$append;
    }

    public function foot(string $context = 'front', ?string $append = null): string
    {
        return $this->get('seo_footer_'.$context, setting('seo_footscripts', '')).$append;
    }

    public function header(string $context = 'front', ?string $append = null): string
    {
        return $this->get('seo_header_'.$context, '').$append;
    }

    public function favicon(): string
    {
        return '<link rel="icon" type="image/png" href="'.setting('app_favicon').'">';
    }

    private function generateHead(?string $append = null): string
    {
        $head = '';
        $desc = ($this->pageMeta['description'] ?? null) ?: setting('seo_description');
        if ($desc && ! str_contains((string) $append, '<meta name="description"')) {
            $head .= '<meta name="description" content="'.e($desc).'">';
        }
        if (setting('seo_keywords')) {
            $head .= '<meta name="keywords" content="'.setting('seo_keywords').'">';
        }
        if (setting('seo_theme_color')) {
            $head .= '<meta name="theme-color" content="'.setting('seo_theme_color').'">';
        }
        if (setting('seo_headscripts')) {
            $head .= setting('seo_headscripts');
        }
        if (setting('seo_disablereferencement')) {
            $head .= '<meta name="robots" content="noindex, nofollow">';
        }

        $head .= $this->generateCanonical();
        $head .= $this->generateHreflang();
        $head .= $this->generateOpenGraph();
        $head .= $this->generateTwitterCard();

        return $head;
    }

    private function generateCanonical(): string
    {
        return '<link rel="canonical" href="'.e(url()->current()).'">';
    }

    private function generateHreflang(): string
    {
        $url = e(url()->current());
        return '<link rel="alternate" hreflang="fr" href="'.$url.'">'
             . '<link rel="alternate" hreflang="x-default" href="'.$url.'">';
    }

    private function generateOpenGraph(): string
    {
        $og = '';

        $ogTitle = ($this->pageMeta['title'] ?? null) ?: (setting('seo_og_title') ?: setting('app_name'));
        $ogDesc  = ($this->pageMeta['description'] ?? null) ?: (setting('seo_og_description') ?: setting('seo_description'));
        $ogImage = ($this->pageMeta['image'] ?? null) ?: (setting('seo_og_image') ?: setting('app_logo'));

        if ($ogTitle) {
            $og .= '<meta property="og:title" content="'.e($ogTitle).'">';
        }
        if ($ogDesc) {
            $og .= '<meta property="og:description" content="'.e($ogDesc).'">';
        }
        $og .= '<meta property="og:url" content="'.e(url()->current()).'">';
        $og .= '<meta property="og:type" content="website">';
        if ($ogImage) {
            $og .= '<meta property="og:image" content="'.e(url($ogImage)).'">';
        }
        $siteName = setting('app_name');
        if ($siteName) {
            $og .= '<meta property="og:site_name" content="'.e($siteName).'">';
        }

        return $og;
    }

    private function generateTwitterCard(): string
    {
        $twitter = '<meta name="twitter:card" content="summary_large_image">';

        $title = ($this->pageMeta['title'] ?? null) ?: (setting('seo_og_title') ?: setting('app_name'));
        $desc  = ($this->pageMeta['description'] ?? null) ?: (setting('seo_og_description') ?: setting('seo_description'));

        if ($title) {
            $twitter .= '<meta name="twitter:title" content="'.e($title).'">';
        }
        if ($desc) {
            $twitter .= '<meta name="twitter:description" content="'.e($desc).'">';
        }

        $twitterHandle = setting('seo_twitter_handle');
        if ($twitterHandle) {
            $twitter .= '<meta name="twitter:site" content="'.e($twitterHandle).'">';
        }

        return $twitter;
    }

    private function get(string $key, string $default = '')
    {
        if (isset($this->local[$key])) {
            return $this->local[$key];
        }

        return $default;
    }

    private function put(string $key, $value)
    {
        $this->local[$key] = $value;
    }
}
