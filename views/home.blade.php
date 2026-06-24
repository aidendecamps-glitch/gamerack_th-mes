<?php
/*
 * This file is part of the CLIENTXCMS project.
 * It is the property of the CLIENTXCMS association.
 */
?>
@extends('layouts/front')
@section('title', setting('theme_home_title_meta', setting('app.name')))
@section('content')

{{-- ========== HERO ========== --}}
<section class="gr-hero">
    <div class="gr-hero-badge">
         Hébergement de serveurs de jeux pour admins exigeants ⚡
    </div>

    <h1>
        GameRack  Hébergement pour les <span class="gr-accent-word">communautés</span> de joueurs
    </h1>

    <p class="gr-hero-subtitle">
        Performances réelles, Pour tous les budgets.
    </p>

    <p class="gr-hero-description">
        Infrastructure Ryzen 7 9700X @ 5.5GHz, NVMe, Anti-DDoS dernière génération, panel Pterodactyl. Déployez votre serveur en moins d'une minute, hébergé en France.
    </p>

    <div class="gr-hero-ctas">
        <a href="/store/games" class="btn-cta">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            Découvrir nos offres
        </a>
        <a href="/store/games" class="btn-cta-outline">
            🧪 Essai gratuit 7 jours
        </a>
    </div>

    <div class="gr-trust-bar">
        <div class="gr-trust-item">
            <span class="gr-trust-icon">🛡️</span>
            <span>Protection Anti-DDoS sérieuse</span>
        </div>
        <div class="gr-trust-item">
            <span class="gr-trust-green">✅</span>
            <span>Haute disponibilité garantie</span>
        </div>
        <div class="gr-trust-item">
            <span class="gr-trust-icon">💬</span>
            <span>Support via Discord</span>
        </div>
        <div class="gr-trust-item">
            <span class="gr-trust-green">🧪</span>
            <span>Test gratuit 7 jours, sans engagement</span>
        </div>
    </div>
</section>

{{-- ========== STATS ========== --}}
<section class="gr-section-wrap">
    <div class="gr-stats-grid gr-reveal gr-stagger">
        <div class="gr-stat-card">
            <div class="gr-stat-number">France</div>
            <div class="gr-stat-label">Datacenter hébergé en france</div>
        </div>
        <div class="gr-stat-card">
            <div class="gr-stat-number">5.5<span>GHz</span></div>
            <div class="gr-stat-label">Ryzen 7 9700X</div>
        </div>
        <div class="gr-stat-card">
            <div class="gr-stat-number">99.9<span>%</span></div>
            <div class="gr-stat-label">Disponibilité</div>
        </div>
        <div class="gr-stat-card">
            <div class="gr-stat-number">&lt;1<span>min</span></div>
            <div class="gr-stat-label">Déploiement</div>
        </div>
    </div>
</section>

{{-- ========== SECTIONS ADMIN (store cards, features, etc.) ========== --}}
{!! render_theme_sections() !!}

{{-- ========== JEUX HÉBERGÉS ========== --}}
<section class="gr-section-wrap">
    <div class="text-center mb-10 gr-reveal">
        <span class="gr-section-label">🎮 Catalogue complet</span>
        <h2 class="gr-section-heading">Tous les jeux disponibles</h2>
        <p class="gr-section-subtitle mx-auto text-center">7 jeux supportés, des dizaines de configurations possibles.</p>
    </div>

    <div class="gr-games-showcase gr-reveal gr-stagger">
        <a href="/store/games/minecraft" class="gr-game-chip">
            <span class="gr-game-chip-icon">⛏️</span>
            <span class="gr-game-chip-name">Minecraft</span>
            <span class="gr-game-chip-price">dès 3.99€</span>
            <span class="gr-game-chip-badge">🏆</span>
        </a>
        <a href="/store/games/gta-rp" class="gr-game-chip">
            <span class="gr-game-chip-icon">🚗</span>
            <span class="gr-game-chip-name">GTA-RP</span>
            <span class="gr-game-chip-price">dès 3.99€</span>
        </a>
        <a href="/store/games/rust" class="gr-game-chip">
            <span class="gr-game-chip-icon">🔧</span>
            <span class="gr-game-chip-name">Rust</span>
            <span class="gr-game-chip-price">dès 4.99€</span>
        </a>
        <a href="/store/games/palworld" class="gr-game-chip">
            <span class="gr-game-chip-icon">🐾</span>
            <span class="gr-game-chip-name">Palworld</span>
            <span class="gr-game-chip-price">dès 4.99€</span>
            <span class="gr-game-chip-badge" style="background:rgba(34,197,94,0.15);color:#22c55e;border-color:rgba(34,197,94,0.3);">🆕</span>
        </a>
        <a href="/store/games/ark" class="gr-game-chip">
            <span class="gr-game-chip-icon">🦕</span>
            <span class="gr-game-chip-name">ARK</span>
            <span class="gr-game-chip-price">dès 5.99€</span>
        </a>
        <a href="/store/games/hytale" class="gr-game-chip">
            <span class="gr-game-chip-icon">⚔️</span>
            <span class="gr-game-chip-name">Hytale</span>
            <span class="gr-game-chip-price">dès 5.99€</span>
            <span class="gr-game-chip-badge" style="background:rgba(34,197,94,0.15);color:#22c55e;border-color:rgba(34,197,94,0.3);">🆕</span>
        </a>
        <a href="/store/games/the-isle" class="gr-game-chip">
            <span class="gr-game-chip-icon">🦖</span>
            <span class="gr-game-chip-name">The Isle</span>
            <span class="gr-game-chip-price">dès 5.99€</span>
        </a>
    </div>
</section>

{{-- ========== CTA BANNER (style Cerbonix) ========== --}}
<section class="gr-section-wrap">
    <div class="gr-cta-banner gr-reveal">
        <div class="gr-cta-glow"></div>
        <div class="gr-cta-content">
            <p style="color:var(--gr-accent-light);font-weight:700;font-size:1rem;margin-bottom:0.5rem;">
                <span style="color:var(--gr-accent);">Pas sûr de votre choix ?</span> On vous aide à trouver le bon serveur.
            </p>
            <h2 class="gr-cta-title">Prêt à lancer votre serveur ?</h2>
            <div class="gr-cta-separator">
                <span class="gr-cta-sep-item">Déploiement instantané</span>
                <span class="gr-cta-sep-item">Anti-DDoS inclus</span>
                <span class="gr-cta-sep-item">Sans engagement</span>
            </div>
            <div class="gr-hero-ctas" style="margin-top:0;">
                <a href="/store/games" class="btn-cta">
                    🚀 Commencer maintenant →
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-cta-outline" style="background:rgba(255,255,255,0.04);border-color:rgba(255,255,255,0.15);color:var(--gr-text-secondary);">
                        Voir les offres
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
