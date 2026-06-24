<footer class="gr-footer print:hidden mt-auto">
    <div class="gr-footer-inner">

        <div class="gr-footer-grid">

            {{-- Colonne 1 : À propos --}}
            <div>
                @if (setting('app_logo_text'))
                    <a href="/"><img src="{{ setting('app_logo_text') }}" class="h-10 w-auto mb-4" alt="{{ setting('app_name') }}" height="40" loading="lazy"></a>
                @else
                    <a href="/" class="text-xl font-black text-white mb-4 inline-block" style="font-family:'Outfit',sans-serif;">
                        {{ setting('app_name', 'GameRack') }}
                    </a>
                @endif
                <p class="gr-footer-desc">
                    Votre partenaire de confiance pour l'hébergement de serveurs de jeux haute performance depuis 2025. Ryzen 7 9700X, Anti-DDoS, hébergé en France.
                </p>
                <div class="gr-footer-socials mt-5">
                    <a href="https://discord.gg/gamerack" target="_blank" rel="noopener" aria-label="Discord">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028 14.09 14.09 0 0 0 1.226-1.994.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03z"/></svg>
                    </a>
                    <a href="https://twitter.com/gamerackfr" target="_blank" rel="noopener" aria-label="X / Twitter">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.747l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Colonne 2 : Jeux --}}
            <div>
                <p class="gr-footer-col-heading">Jeux hébergés</p>
                <ul>
                    <li><a href="/store/games/minecraft">⛏️ Minecraft</a></li>
                    <li><a href="/store/games/gta-rp">🚗 GTA-RP</a></li>
                    <li><a href="/store/games/rust">🔧 Rust</a></li>
                    <li><a href="/store/games/palworld">🐾 Palworld</a></li>
                    <li><a href="/store/games/ark">🦕 ARK</a></li>
                    <li><a href="/store/games/hytale">⚔️ Hytale</a></li>
                    <li><a href="/store/games/the-isle">🦖 The Isle</a></li>
                </ul>
            </div>

            {{-- Colonne 3 : Liens utiles --}}
            <div>
                <p class="gr-footer-col-heading">Liens utiles</p>
                <ul>
                    @foreach (app('theme')->getBottomLinks() as $link)
                        <li>
                            <a href="{{ $link->trans('url') }}" {{ $link->link_type == 'new_tab' ? 'target="_blank" rel="noopener"' : '' }}>
                                {{ $link->trans('name') }}
                            </a>
                        </li>
                    @endforeach
                    @if (app('theme')->getBottomLinks()->isEmpty())
                        <li><a href="/about">À propos</a></li>
                        <li><a href="/cgv">CGV</a></li>
                        <li><a href="/privacy">Confidentialité</a></li>
                        <li><a href="/legal">Mentions légales</a></li>
                    @endif
                </ul>
            </div>

            {{-- Colonne 4 : Support --}}
            <div>
                <p class="gr-footer-col-heading">Support</p>
                <ul>
                    <li><a href="/client/support">Ouvrir un ticket</a></li>
                    <li><a href="/contact">Contact</a></li>
                    <li><a href="/faqs">FAQ</a></li>
                    <li><a href="https://discord.gg/gamerack" target="_blank" rel="noopener">Discord GameRack</a></li>
                    <li><a href="/status">Status</a></li>
                       @guest('web')
			 <li><a href="{{ route('login') }}">Connexion</a></li>
                        @if (Route::has('register'))
                            <li><a href="{{ route('register') }}">Créer un compte</a></li>
                        @endif
                    @endguest
                </ul>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="gr-footer-bottom">
            <p class="gr-footer-copy">
                &copy; {{ date('Y') }} {{ setting('app_name', 'GameRack') }}. Tous droits réservés.
                &nbsp;·&nbsp; SIRET : 99038765600012
            </p>
            <p class="gr-footer-copy" style="opacity:.45;">
                Propulsé par <a href="https://clientxcms.com" target="_blank" rel="noopener" style="color:var(--gr-accent-light);">ClientXCMS</a>
            </p>
        </div>

    </div>
</footer>

@if (!is_gdpr_compliment() && setting('gdrp_cookies_privacy_link') != null)
    @include('shared/gdpr')
@endif
