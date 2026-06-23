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
?>
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <title>@hasSection('title')@yield('title') | {{ translated_setting('seo_site_title') }}@else{{ translated_setting('seo_site_title') }}@endif</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @yield('styles')
    @vite('resources/themes/gamerack/css/app.scss')
    @vite('resources/themes/default/js/app.js')
    @php
        /* ── JSON-LD global : Organization + WebSite ── */
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => setting('app_name'),
            'url'      => url('/'),
        ];
        if ($appLogo = setting('app_logo')) {
            $orgSchema['logo'] = ['@type' => 'ImageObject', 'url' => url($appLogo)];
        }
        $sameAs = [];
        if ($handle = setting('seo_twitter_handle')) {
            $sameAs[] = 'https://twitter.com/' . ltrim($handle, '@');
        }
        if (! empty($sameAs)) {
            $orgSchema['sameAs'] = $sameAs;
        }
        if (app('extension')->extensionIsEnabled('contact')) {
            $orgSchema['contactPoint'] = [
                '@type'       => 'ContactPoint',
                'contactType' => 'customer support',
                'url'         => route('contact.index'),
            ];
        }

        $websiteSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'WebSite',
            'name'            => setting('app_name'),
            'url'             => url('/'),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => route('front.store.index') . '?search={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    {!! app('seo')->renderJsonLd() !!}
    {!! app('seo')->head('front', $meta_append ?? null) !!}
    {!! app('seo')->favicon('front') !!}
    <style>
        /* Fix mobile : empêche les dropdowns desktop de déborder */
        @media (max-width: 1023px) {
            .hs-dropdown-menu { display: none !important; }
        }
        /* Sidebar mobile */
        #gr-mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.16,1,0.3,1);
        }
        #gr-mobile-menu.gr-open {
            transform: translateX(0);
        }
        #gr-mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 59;
            backdrop-filter: blur(2px);
        }
        #gr-mobile-overlay.gr-open {
            display: block;
        }
    </style>
</head>
<body class="dark gamerack-front flex flex-col h-full">
<div id="gr-cursor-glow"></div>
    {!! app('seo')->header() !!}

<div class="gamerack-bg h-full">
    <main id="content" role="main" class="shrink-0">
        <div class="overflow-hidden">

            {{-- ====== NAVBAR ====== --}}
            <header class="gr-navbar print:hidden" id="gr-navbar">
                <nav class="max-w-7xl flex items-center mx-auto px-4 sm:px-6 lg:px-8 py-3 gap-2" aria-label="Global">

                    {{-- Logo --}}
                    <div class="flex-none me-4 md:me-8">
                        @if (setting('theme_header_logo', false))
                            <a href="/" class="flex items-center">
                                <img class="h-9 w-auto" src="{{ setting('app_logo_text', asset('images/logo.png')) }}" alt="{{ setting('app_name') }}" height="36" fetchpriority="high">
                            </a>
                        @else
                            <a href="/" class="text-xl font-black tracking-tight text-white" style="font-family:'Outfit',sans-serif;">
                                {{ setting('app_name', 'GameRack') }}
                            </a>
                        @endif
                    </div>

                    {{-- ======= DESKTOP NAV (caché sur mobile) ======= --}}
                    <div class="hidden lg:flex items-center gap-0.5 flex-1">

                        <a href="/" class="gr-nav-link {{ request()->is('/') ? 'active' : '' }}">
                            <svg class="gr-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            Accueil
                        </a>

                        {{-- MEGA-MENU : Nos Offres --}}
                        <div class="hs-dropdown relative" data-hs-dropdown-options='{"placement":"bottom-left","offset":12,"strategy":"fixed"}'>
                            <button type="button" class="hs-dropdown-toggle gr-nav-link">
                                <svg class="gr-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                                Nos Offres
                                <svg class="hs-dropdown-open:rotate-180 transition-transform duration-200 ms-0.5" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div class="hs-dropdown-menu gr-mega-menu transition-[opacity,transform] duration-[250ms] hs-dropdown-open:opacity-100 hs-dropdown-open:translate-y-0 opacity-0 translate-y-[-10px] hidden z-50">
                                <div class="gr-mega-grid">
                                    <div class="gr-mega-col">
                                        <p class="gr-mega-heading">🎮 Jeux hébergés</p>
                                        <a href="/store/games/minecraft" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(34,197,94,0.12);border-color:rgba(34,197,94,0.2);">⛏️</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">Minecraft</span><span class="gr-mega-item-desc">Java, Bedrock, Proxy</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                        <a href="/store/games/gta-rp" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(251,146,60,0.12);border-color:rgba(251,146,60,0.2);">🚗</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">GTA-RP</span><span class="gr-mega-item-desc">FiveM, AltV, RageMP</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                        <a href="/store/games/rust" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(239,68,68,0.12);border-color:rgba(239,68,68,0.2);">🔧</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">Rust</span><span class="gr-mega-item-desc">Vanilla & moddé</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                    <div class="gr-mega-col">
                                        <p class="gr-mega-heading">🆕 Nouveautés</p>
                                        <a href="/store/games/palworld" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(168,85,247,0.12);border-color:rgba(168,85,247,0.2);">🐾</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">Palworld</span><span class="gr-mega-item-desc">dès 4.99€/mois</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                        <a href="/store/games/hytale" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(139,92,246,0.12);border-color:rgba(139,92,246,0.2);">⚔️</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">Hytale</span><span class="gr-mega-item-desc">dès 5.99€/mois</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                        <a href="/store/games/ark" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(16,185,129,0.12);border-color:rgba(16,185,129,0.2);">🦕</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">ARK</span><span class="gr-mega-item-desc">Ascended & Evolved</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                    <div class="gr-mega-col">
                                        <p class="gr-mega-heading">🖥️ Infrastructure</p>
                                        <a href="/store/vps/vps-kvm" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(59,130,246,0.12);border-color:rgba(59,130,246,0.2);">🖥️</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">VPS KVM</span><span class="gr-mega-item-desc">dès 8.99€/mois</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                        <a href="/store/vps/vps-kvm" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(99,102,241,0.12);border-color:rgba(99,102,241,0.2);">⚡</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">VPS KVM PERF</span><span class="gr-mega-item-desc">Haute performance</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                        <a href="/client/support" class="gr-mega-item">
                                            <span class="gr-mega-icon" style="background:rgba(20,184,166,0.12);border-color:rgba(20,184,166,0.2);">💬</span>
                                            <span class="gr-mega-item-text"><span class="gr-mega-item-name">Support Discord</span><span class="gr-mega-item-desc">Réactif</span></span>
                                            <svg class="gr-mega-item-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="gr-mega-footer">
                                    <div class="gr-mega-footer-left">
                                        <span class="gr-mega-footer-dot"></span>
                                        <span>Essai gratuit 7 jours, sans engagement</span>
                                    </div>
                                    <a href="/store/games" class="gr-mega-footer-btn">Commencer →</a>
                                </div>
                            </div>
                        </div>

                        {{-- Dropdown Jeux --}}
                        <div class="hs-dropdown relative" data-hs-dropdown-options='{"placement":"bottom-left","offset":8,"strategy":"fixed"}'>
                            <button type="button" class="hs-dropdown-toggle gr-nav-link {{ request()->is('store/games*') ? 'active' : '' }}">
                                Jeux
                                <svg class="hs-dropdown-open:rotate-180 transition-transform duration-200 ms-1" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div class="hs-dropdown-menu gr-dropdown transition-[opacity,transform] duration-[250ms] hs-dropdown-open:opacity-100 hs-dropdown-open:translate-y-0 opacity-0 translate-y-[-8px] hidden min-w-[320px] z-50">
                                <div class="gr-dropdown-grid">
                                    <a href="/store/games/minecraft" class="gr-dropdown-item"><span class="gr-dropdown-icon">⛏️</span><span><span class="gr-dropdown-title">Minecraft</span><span class="gr-dropdown-desc">dès 3.99€</span></span><span class="gr-dropdown-badge">🏆</span></a>
                                    <a href="/store/games/gta-rp" class="gr-dropdown-item"><span class="gr-dropdown-icon">🚗</span><span><span class="gr-dropdown-title">GTA-RP</span><span class="gr-dropdown-desc">dès 3.99€</span></span></a>
                                    <a href="/store/games/rust" class="gr-dropdown-item"><span class="gr-dropdown-icon">🔧</span><span><span class="gr-dropdown-title">Rust</span><span class="gr-dropdown-desc">dès 4.99€</span></span></a>
                                    <a href="/store/games/palworld" class="gr-dropdown-item"><span class="gr-dropdown-icon">🐾</span><span><span class="gr-dropdown-title">Palworld</span><span class="gr-dropdown-desc">dès 4.99€</span></span><span class="gr-dropdown-badge" style="background:rgba(34,197,94,0.15);color:#22c55e;border-color:rgba(34,197,94,0.3);">🆕</span></a>
                                    <a href="/store/games/ark" class="gr-dropdown-item"><span class="gr-dropdown-icon">🦕</span><span><span class="gr-dropdown-title">ARK</span><span class="gr-dropdown-desc">dès 5.99€</span></span></a>
                                    <a href="/store/games/hytale" class="gr-dropdown-item"><span class="gr-dropdown-icon">⚔️</span><span><span class="gr-dropdown-title">Hytale</span><span class="gr-dropdown-desc">dès 5.99€</span></span><span class="gr-dropdown-badge" style="background:rgba(34,197,94,0.15);color:#22c55e;border-color:rgba(34,197,94,0.3);">🆕</span></a>
                                    <a href="/store/games/the-isle" class="gr-dropdown-item"><span class="gr-dropdown-icon">🦖</span><span><span class="gr-dropdown-title">The Isle</span><span class="gr-dropdown-desc">dès 5.99€</span></span></a>
                                </div>
                                <div class="gr-dropdown-divider"></div>
                                <a href="/store/games" class="gr-dropdown-item gr-dropdown-item--cta"><span>Voir tous les jeux</span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                            </div>
                        </div>

                        <a href="/store/vps/vps-kvm" class="gr-nav-link {{ request()->is('store/vps*') ? 'active' : '' }}">
                            <svg class="gr-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/></svg>
                            VPS
                        </a>
                        <a href="/client/support" class="gr-nav-link {{ request()->is('support*') ? 'active' : '' }}">
                            <svg class="gr-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            Support
                        </a>
                        <a href="/faq" class="gr-nav-link {{ request()->is('faq*') ? 'active' : '' }}">
                            <svg class="gr-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            FAQ
                        </a>

                        @foreach (app('theme')->getFrontLinks() as $link)
                            @php
                                $staticUrls = ['/', '/store/vps', '/support', '/faq'];
                                $linkUrl = $link->trans('url');
                                $isStatic = in_array($linkUrl, $staticUrls) || str_contains($linkUrl, 'store/games') || str_contains($linkUrl, 'store/vps');
                            @endphp
                            @if (!$isStatic)
                                <a class="gr-nav-link {{ is_subroute($linkUrl) ? 'active' : '' }}" href="{{ $linkUrl }}">
                                    {!! $link->getHtmlIcon() !!} {{ $link->trans('name') }}
                                    @if (isset($link->badge))<span class="gr-nav-badge">{{ $link->trans('badge') }}</span>@endif
                                </a>
                            @endif
                        @endforeach
                    </div>

                    {{-- Droite : icônes + auth + hamburger --}}
                    <div class="flex items-center gap-2 ms-auto">

                        {{-- Icônes (panier, langue, compte) — desktop seulement --}}
                        <div class="hidden lg:flex items-center gap-2">
                            @include('shared.layouts.iconright')
                        </div>

                        {{-- Auth desktop --}}
                        <div class="hidden lg:flex items-center gap-2 ms-1">
                            @guest('web')
                                <a href="{{ route('login') }}" class="gr-btn-login">Connexion</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="gr-btn-register">S'inscrire</a>
                                @endif
                            @endguest
                        </div>

                        {{-- Hamburger mobile --}}
                        <button type="button"
                                id="gr-hamburger"
                                class="lg:hidden size-9 flex justify-center items-center rounded-lg text-gray-300 hover:bg-white/10 transition-colors"
                                aria-label="Ouvrir le menu">
                            <svg id="gr-icon-open" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <line x1="3" x2="21" y1="6" y2="6"/><line x1="3" x2="21" y1="12" y2="12"/><line x1="3" x2="21" y1="18" y2="18"/>
                            </svg>
                            <svg id="gr-icon-close" class="size-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>
                </nav>
            </header>

            {{-- Overlay sombre derrière le menu mobile --}}
            <div id="gr-mobile-overlay" aria-hidden="true"></div>

            {{-- ======= MENU MOBILE (sidebar) ======= --}}
            <div id="gr-mobile-menu"
                 class="gr-mobile-menu fixed top-0 start-0 h-full max-w-xs w-full z-[60] lg:hidden"
                 role="dialog" aria-modal="true" aria-label="Menu navigation">
                <div class="flex flex-col h-full overflow-y-auto p-5">

                    {{-- Header sidebar --}}
                    <div class="flex items-center justify-between mb-6">
                        @if (setting('theme_header_logo', false))
                            <img class="h-8 w-auto" src="{{ setting('app_logo_text', asset('images/logo.png')) }}" alt="{{ setting('app_name') }}" height="32" loading="lazy">
                        @else
                            <span class="text-lg font-black text-white" style="font-family:'Outfit',sans-serif;">{{ setting('app_name', 'GameRack') }}</span>
                        @endif
                        <button id="gr-menu-close" class="size-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition-colors" aria-label="Fermer">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>

                    {{-- Navigation mobile --}}
                    <nav class="flex flex-col gap-0.5 flex-1">
                        <a href="/" class="gr-nav-link {{ request()->is('/') ? 'active' : '' }}">🏠 Accueil</a>

                        {{-- Accordéon Nos Offres --}}
                        <div>
                            <button class="gr-nav-link w-full text-left justify-between gr-accordion-btn" data-target="mob-offres">
                                <span>🛒 Nos Offres</span>
                                <svg class="gr-chevron size-4 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div id="mob-offres" class="hidden pl-4 mt-1 flex flex-col gap-0.5">
                                <a href="/store/games" class="gr-nav-link text-sm">🎮 Serveurs de jeux</a>
                                <a href="/store/vps/vps-kvm" class="gr-nav-link text-sm">🖥️ VPS KVM</a>
                            </div>
                        </div>

                        {{-- Accordéon Jeux --}}
                        <div>
                            <button class="gr-nav-link w-full text-left justify-between gr-accordion-btn" data-target="mob-jeux">
                                <span>🎮 Jeux</span>
                                <svg class="gr-chevron size-4 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div id="mob-jeux" class="hidden pl-4 mt-1 flex flex-col gap-0.5">
                                <a href="/store/games/minecraft" class="gr-nav-link text-sm">⛏️ Minecraft</a>
                                <a href="/store/games/gta-rp" class="gr-nav-link text-sm">🚗 GTA-RP</a>
                                <a href="/store/games/rust" class="gr-nav-link text-sm">🔧 Rust</a>
                                <a href="/store/games/palworld" class="gr-nav-link text-sm">🐾 Palworld</a>
                                <a href="/store/games/ark" class="gr-nav-link text-sm">🦕 ARK</a>
                                <a href="/store/games/hytale" class="gr-nav-link text-sm">⚔️ Hytale</a>
                                <a href="/store/games/the-isle" class="gr-nav-link text-sm">🦖 The Isle</a>
                            </div>
                        </div>

                        <a href="/store/vps/vps-kvm" class="gr-nav-link">🖥️ VPS</a>
                        <a href="/client/support" class="gr-nav-link">💬 Support</a>
                        <a href="/faq" class="gr-nav-link">❓ FAQ</a>
                    </nav>

                    {{-- Auth + icônes mobile --}}
                    <div class="mt-4 pt-4 border-t border-white/10">
                        <div class="flex items-center gap-3 mb-4">
                            @include('shared.layouts.iconright')
                        </div>
                        @guest('web')
                            <div class="flex flex-col gap-2">
                                <a href="{{ route('login') }}" class="gr-btn-login text-center justify-center">Connexion</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="gr-btn-register text-center justify-center">S'inscrire gratuitement</a>
                                @endif
                            </div>
                        @endguest
                    </div>

                </div>
            </div>

        </div>

        @yield('content')
    </main>

    @include('layouts.footer')
</div>

@yield('scripts')
{!! app('seo')->foot('front') !!}
<form method="POST" action="{{ route('logout') }}" id="logout-form">@csrf</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" async></script>
<script>
(function() {
    // ===== MOBILE MENU =====
    var hamburger   = document.getElementById('gr-hamburger');
    var menuClose   = document.getElementById('gr-menu-close');
    var menu        = document.getElementById('gr-mobile-menu');
    var overlay     = document.getElementById('gr-mobile-overlay');
    var iconOpen    = document.getElementById('gr-icon-open');
    var iconClose   = document.getElementById('gr-icon-close');

    function openMenu() {
        menu.classList.add('gr-open');
        overlay.classList.add('gr-open');
        iconOpen.classList.add('hidden');
        iconClose.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        menu.classList.remove('gr-open');
        overlay.classList.remove('gr-open');
        iconOpen.classList.remove('hidden');
        iconClose.classList.add('hidden');
        document.body.style.overflow = '';
    }

    if (hamburger) hamburger.addEventListener('click', openMenu);
    if (menuClose) menuClose.addEventListener('click', closeMenu);
    if (overlay)   overlay.addEventListener('click', closeMenu);

    // Fermer avec Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMenu();
    });

    // ===== ACCORDÉONS MOBILE =====
    document.querySelectorAll('.gr-accordion-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var targetId = btn.getAttribute('data-target');
            var panel    = document.getElementById(targetId);
            var chevron  = btn.querySelector('.gr-chevron');
            if (!panel) return;
            var isOpen = !panel.classList.contains('hidden');
            panel.classList.toggle('hidden', isOpen);
            if (chevron) chevron.style.transform = isOpen ? '' : 'rotate(180deg)';
        });
    });

    // ===== NAVBAR SCROLL =====
    var nav = document.getElementById('gr-navbar');
    if (nav) {
        window.addEventListener('scroll', function() {
            nav.classList.toggle('scrolled', window.scrollY > 20);
        }, { passive: true });
    }

    // ===== SCROLL REVEAL =====
    var obs = new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
            if (e.isIntersecting) e.target.classList.add('gr-visible');
        });
    }, { threshold: 0.08 });
    document.querySelectorAll('.gr-reveal').forEach(function(el) { obs.observe(el); });

    // ===== SWEETALERT CONFIRMATION =====
    document.querySelectorAll('.confirmation-popup').forEach(function(el) {
        el.addEventListener('submit', function(e) {
            e.preventDefault();
            if (typeof Swal === 'undefined') { el.submit(); return; }
            Swal.fire({
                text: el.getAttribute('data-text') ?? '{{ __('admin.doyouwantreally') }}',
                icon: el.getAttribute('data-icon') ?? 'warning',
                confirmButtonText: el.getAttribute('data-confirm-button-text') ?? '{{ __('global.delete') }}',
                showCancelButton: true,
                cancelButtonText: el.getAttribute('data-cancel-button-text') ?? '{{ __('global.cancel') }}',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#7c3aed',
                background: '#0d0f1a',
                color: '#f1f1f1',
            }).then(function(r) { if (r.isConfirmed) el.submit(); });
        });
    });

    // ===== CURSOR GLOW =====
    var glow = document.getElementById('gr-cursor-glow');
    if (glow) {
        document.addEventListener('mousemove', function(e) {
            glow.style.setProperty('--cx', e.clientX + 'px');
            glow.style.setProperty('--cy', e.clientY + 'px');
        });
        document.addEventListener('mouseleave', function() {
            glow.style.setProperty('--cx', '-200px');
            glow.style.setProperty('--cy', '-200px');
        });
    }
})();
</script>
</body>
</html>

