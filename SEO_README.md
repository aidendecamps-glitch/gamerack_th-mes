# SEO GameRack — Documentation technique

> Référence pour les développeurs et le responsable SEO de **gamerack.fr**.  
> Cible : Top Google FR sur les requêtes *hébergeur serveur Minecraft*, *serveur de jeu pas cher*, *hébergement game server France*.

---

## Table des matières

1. [Ce qui a été fait](#1-ce-qui-a-été-fait)
2. [Architecture SEO du projet](#2-architecture-seo-du-projet)
3. [Comment maintenir le SEO au quotidien](#3-comment-maintenir-le-seo-au-quotidien)
4. [Checklist post-déploiement](#4-checklist-post-déploiement)
5. [Actions manuelles restantes](#5-actions-manuelles-restantes)

---

## 1. Ce qui a été fait

### Étape 2 — robots.txt (`routes/web.php`)

**Problème :** Crawl budget gaspillé — aucun `Disallow`, pas de lien Sitemap.

**Solution :** Zones privées bloquées, query strings bloqués, lien Sitemap ajouté.

```
User-agent: *
Disallow: /admin/
Disallow: /client/
Disallow: /store/basket/
Disallow: /gateways/
Disallow: /locale/
Disallow: /darkmode
Disallow: /licensing/
Disallow: /docs/
Disallow: /*?*

Sitemap: https://gamerack.fr/sitemap.xml
```

---

### Étape 3 — `<title>` et `<h1>` (`front.blade.php`, vues store, FAQ, contact)

**Problèmes :**
- Format du titre : `"Minecraft {{ seo_site_title }}"` → pas de séparateur
- Balises `<h2>` utilisées comme titre principal de page (`/store`, `/store/{group}`, `/faqs`, `/contact`)

**Solutions :**
- Séparateur ` | ` dans le layout : `"Minecraft | GameRack"`
- `<h2>` → `<h1>` sur toutes les pages publiques
- Widget FAQ : variable `$headingTag` pour distinguer page standalone (`h1`) vs widget embedded dans une autre page (`h2`)

---

### Étape 4 — Meta description, Open Graph, Twitter Cards, hreflang (`SeoService`, contrôleurs)

**Problèmes :**
- `og:title`, `og:description`, `og:image` statiques (identiques sur toutes les pages)
- `meta description` globale uniquement
- Pas de `twitter:title` ni `twitter:description`
- Pas de `hreflang`

**Solution — `SeoService::setPageMeta()`** :

```php
// Dans n'importe quel contrôleur, avant return view() :
app('seo')->setPageMeta(
    title: 'Serveur Minecraft France',
    description: 'Hébergez votre serveur Minecraft dès 3,99 €/mois. Anti-DDoS, panel Pterodactyl, déploiement en 1 min.',
    image: '/storage/images/minecraft-og.jpg',  // optionnel
);
```

**Contrôleurs déjà configurés :**

| Contrôleur | Pages couvertes |
|-----------|----------------|
| `StoreController::index()` | `/store` |
| `StoreController::group()` | `/store/{group}` |
| `StoreController::subgroup()` | `/store/{group}/{subgroup}` |
| `FaqController::index/group/product()` | `/faqs`, `/faqs/group/*` |
| `CustomerContactController::index()` | `/contact` |
| `PageController::show()` | `/{slug}` |

**hreflang** : injecté automatiquement sur toutes les pages par `SeoService::generateHreflang()` (fr + x-default).

---

### Étape 5 — Sitemap XML (`addons/sitemap/src/SitemapService.php`)

**Couverture du sitemap :**

| URL | Priority | Changefreq |
|-----|----------|-----------|
| `/` | 1.0 | weekly |
| `/store` | 0.9 | weekly |
| `/store/{group}` (racine) | 0.8 | weekly |
| `/store/{group}/{subgroup}` | 0.7 | monthly |
| `/faqs` | 0.6 | monthly |
| `/reviews`, `/contact` | 0.5 | monthly/yearly |
| `/faqs/group/{slug}` | 0.5 | monthly |
| `/{page:slug}` | 0.4 | monthly |

**Pour ajouter une nouvelle section au sitemap**, modifier `SitemapService::getStaticPages()` ou ajouter une méthode privée `getXxx()` et l'inclure dans `getItems()`.

---

### Étape 6 — Données structurées JSON-LD

**Schemas injectés automatiquement :**

| Schema | Pages | Classe |
|--------|-------|--------|
| `Organization` | Toutes les pages front | `front.blade.php` (layout) |
| `WebSite` + `SearchAction` | Toutes les pages front | `front.blade.php` (layout) |
| `BreadcrumbList` | `/store`, `/store/{g}`, `/store/{g}/{s}` | `StoreController` |
| `Product` + `AggregateOffer` | `/store/{group}/{subgroup}` | `StoreController::subgroup()` |
| `FAQPage` | `/faqs` | `FaqController::index()` |

**Pour ajouter un schema JSON-LD sur une nouvelle page :**

```php
// Dans le contrôleur, avant return view() :
app('seo')->addJsonLd([
    '@context' => 'https://schema.org',
    '@type'    => 'FAQPage',
    'mainEntity' => [...],
]);
```

**Pour tester les schemas :** [Google Rich Results Test](https://search.google.com/test/rich-results)

---

### Étape 7 — Performance & Core Web Vitals

**LCP (Largest Contentful Paint) :**
- Logo navbar : `fetchpriority="high"` + `height="36"` (réserve l'espace avant le chargement)
- `<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>` en `<head>`

**CLS (Cumulative Layout Shift) :**
- Images groupes store : `width="128" height="128"` + `loading="lazy"`
- Images produits : `width="64" height="64"` + `loading="lazy"`
- Logos footer/auth/client/mobile : `height` explicite

**INP / Parsing :**
- SweetAlert2 CDN : `async` + fallback natif si non chargé au moment du submit

---

## 2. Architecture SEO du projet

### Fichiers clés

```
app/Services/Core/SeoService.php        ← Moteur SEO central (meta, OG, canonical, hreflang, JSON-LD)
routes/web.php                          ← robots.txt dynamique
addons/sitemap/src/SitemapService.php   ← Génération sitemap XML
resources/themes/gamerack/views/
  layouts/front.blade.php               ← Layout principal (Organization, WebSite JSON-LD, preconnects)
  layouts/footer.blade.php              ← Footer + liens sociaux
```

### Flux d'injection SEO

```
Requête HTTP
    │
    ├─ Contrôleur
    │       └─ app('seo')->setPageMeta(title, description, image)
    │       └─ app('seo')->addJsonLd([...])
    │
    └─ Vue (layout front.blade.php)
            ├─ @php : Organization + WebSite JSON-LD
            ├─ {!! app('seo')->renderJsonLd() !!}     ← schemas page
            └─ {!! app('seo')->head('front') !!}      ← title, description, OG, canonical, hreflang
```

### Paramètres configurables en admin

| Setting | Effet |
|---------|-------|
| `seo_site_title` | Partie droite du `<title>` (ex: "GameRack") |
| `seo_description` | Meta description globale (fallback si pas de meta page) |
| `seo_keywords` | Meta keywords (impact faible mais présent) |
| `seo_og_title` / `seo_og_description` / `seo_og_image` | OG globaux (fallback) |
| `seo_twitter_handle` | Handle Twitter (ex: `@gamerackfr`) → OG Twitter + Organization sameAs |
| `seo_theme_color` | `<meta name="theme-color">` |
| `seo_disablereferencement` | Bascule `noindex, nofollow` sur tout le site |
| `app_name` | Nom dans Organization, WebSite, og:site_name |
| `app_logo` | Logo dans Organization schema |
| `sitemap_content` | Sitemap XML statique (remplace le dynamique si renseigné) |

---

## 3. Comment maintenir le SEO au quotidien

### Ajouter une nouvelle page (addon ou route)

1. **Créer le contrôleur** et appeler `setPageMeta()` :
   ```php
   app('seo')->setPageMeta(
       title: 'Titre de la page (50–60 car.)',
       description: 'Description unique (140–160 car.) avec mots-clés.',
   );
   ```

2. **Ajouter l'URL au sitemap** dans `SitemapService::getStaticPages()` :
   ```php
   $items[] = (new UrlSEO)->setUrl(route('ma.route'))
       ->setFrequency(UrlSEO::MONTHLY)
       ->setLastEdit(date('Y-m-d'))
       ->setPriority(0.6);
   ```

3. **Vérifier le `<h1>`** : une seule balise `<h1>` par page, contenant le mot-clé principal.

4. **Ajouter le JSON-LD** si la page est un produit, une FAQ ou une liste :
   ```php
   app('seo')->addJsonLd([...]);
   ```

### Ajouter un nouveau groupe/sous-groupe de produits

- Le sitemap se met à jour automatiquement (il lit `Group::getAvailable()`).
- Remplir la **description** du groupe dans l'admin — c'est cette description qui devient la `meta description` et `og:description` de la page.
- Ajouter une **image** au groupe — elle sera utilisée comme `og:image` si configurée dans `setPageMeta()`.

### Ajouter des FAQs

- Les nouvelles FAQs créées en admin sans `group_id` ni `product_id` sont automatiquement incluses dans le schema `FAQPage` de `/faqs`.
- Les FAQs liées à un groupe store apparaissent sur la page du groupe (widget FAQ).

### Modifier la description globale (fallback)

Admin → Paramètres → SEO → `seo_description` (140–160 car., orienté mots-clés hébergement serveur de jeux).

---

## 4. Checklist post-déploiement

### Immédiat (J+0)

- [ ] **Vérifier robots.txt** en prod : `https://gamerack.fr/robots.txt` — vérifier que `/admin/` est bien bloqué et que le lien Sitemap pointe vers la bonne URL
- [ ] **Vérifier sitemap** : `https://gamerack.fr/sitemap.xml` — toutes les URLs s'affichent sans erreur XML
- [ ] **Google Search Console (GSC)** : créer la propriété `gamerack.fr` sur [search.google.com/search-console](https://search.google.com/search-console)
  - Choisir la méthode de vérification **DNS** (préférable) ou HTML meta tag
  - Soumettre le sitemap : GSC → Sitemaps → `https://gamerack.fr/sitemap.xml`
- [ ] **Bing Webmaster Tools** : [bing.com/webmasters](https://www.bing.com/webmasters) — importer depuis GSC
- [ ] **Tester le Rich Results** sur les pages clés :
  - [Rich Results Test](https://search.google.com/test/rich-results) sur `/store/games/minecraft`
  - Vérifier : BreadcrumbList, Product+Offer, FAQPage sur `/faqs`
- [ ] **Tester les balises meta** : [Facebook Sharing Debugger](https://developers.facebook.com/tools/debug/) + [Twitter Card Validator](https://cards-dev.twitter.com/validator)

### Première semaine (J+1 à J+7)

- [ ] **Google PageSpeed Insights** : [pagespeed.web.dev](https://pagespeed.web.dev) sur la home et une page produit — viser Score > 80 mobile
- [ ] **Test mobile** : [search.google.com/test/mobile-friendly](https://search.google.com/test/mobile-friendly)
- [ ] **Vérifier le crawl** dans GSC → Couverture après 48h : aucune erreur 4xx/5xx inattendue
- [ ] **Configurer les alertes GSC** : e-mail en cas de baisse de couverture ou d'erreurs
- [ ] **Paramétrer `seo_twitter_handle`** dans l'admin si ce n'est pas fait (`@gamerackfr`)

### Premier mois (J+7 à J+30)

- [ ] **Suivre les impressions/clics** dans GSC → Performance → filtrer par requêtes "serveur minecraft", "hébergeur jeux"
- [ ] **Soumettre les pages importantes** via GSC → Inspection d'URL → Demander l'indexation pour :
  - `/`
  - `/store/games/minecraft`
  - `/store/games/gta-rp`
  - `/store/games/rust`
  - `/faqs`
- [ ] **Vérifier les Core Web Vitals** dans GSC → Expérience → Web Vitals
- [ ] **Vérifier l'index** : `site:gamerack.fr` dans Google — toutes les pages publiques doivent apparaître

---

## 5. Actions manuelles restantes

Ces actions ne peuvent pas être automatisées par le code — elles requièrent une intervention humaine ou éditoriale.

### Priorité haute

| Action | Pourquoi | Comment |
|--------|---------|---------|
| **Créer Google Search Console** | Nécessaire pour voir les impressions, indexer rapidement, détecter les erreurs | [search.google.com/search-console](https://search.google.com/search-console) |
| **Enrichir les descriptions des groupes store** | Ces descriptions deviennent `meta description` + `og:description` — actuellement probablement génériques | Admin → Store → Groupes → modifier chaque groupe |
| **Ajouter une image à chaque groupe store** | Utilisée pour les aperçus réseaux sociaux (og:image) | Admin → Store → Groupes → champ Image |
| **Configurer `seo_description` globale** | Fallback utilisé sur les pages sans description spécifique | Admin → Paramètres → SEO |
| **Renseigner `seo_twitter_handle`** | Ajoute Twitter handle dans Organization schema et Twitter Cards | Admin → Paramètres → SEO → `@gamerackfr` |

### Priorité moyenne — Contenu & backlinks

| Action | Impact SEO | Estimation |
|--------|-----------|------------|
| **Créer un blog** (guides par jeu) | Fort — les articles de type "comment configurer son serveur Minecraft" captent du trafic long-tail | Addon page ou module blog dédié |
| **Pages dédiées par jeu** avec contenu riche | Fort — `/store/games/minecraft` doit avoir 300+ mots de contenu optimisé | Éditer la description des groupes store |
| **Obtenir des backlinks** depuis des wikis, forums gaming, YouTubeurs | Très fort — principal facteur de ranking hors technique | Partenariats, guides gratuits, affiliation |
| **Ajouter les réseaux sociaux dans `Organization.sameAs`** | Moyen — renforce la cohérence de la marque | Ajouter setting `seo_discord_url` et l'intégrer dans `front.blade.php` |
| **Google Business Profile** | Moyen — apparition dans Google Maps et knowledge panel | [business.google.com](https://business.google.com) (si SIRET disponible) |

### Priorité basse — Améliorations techniques futures

| Action | Description |
|--------|-------------|
| **Ajouter `og:image` par page produit** | Passer une image spécifique à `setPageMeta(image: ...)` dans chaque contrôleur quand les images sont configurées |
| **Canonical avec query string** | Déjà géré (`url()->current()` ne contient pas les query strings) — vérifier en prod |
| **Multilangue** | Si le site évolue vers EN/ES : adapter les `hreflang` dans `SeoService::generateHreflang()` |
| **Sitemap image** | Ajouter l'extension `<image:image>` dans `UrlSEO::asXML()` pour les images de groupes |
| **Auto-bundle SweetAlert2 via Vite** | Remplacer le CDN jsdelivr par `npm install sweetalert2` + import dans `app.js` |

---

*Document généré le 2026-06-23 — Mission SEO technique GameRack (ClientXCMS / Laravel).*
