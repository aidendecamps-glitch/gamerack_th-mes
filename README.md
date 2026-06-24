# Thème GameRack

Thème enfant du thème par défaut ClientXCMS, conçu pour GameRack.

---

## Structure

```
resources/themes/gamerack/
├── theme.json                      # Métadonnées + déclaration parent_theme: "default"
├── css/
│   └── app.scss                    # CSS complet (base Tailwind + styles GameRack)
├── views/
│   ├── home.blade.php              # Page d'accueil GameRack (hero, stats, jeux)
│   └── layouts/
│       ├── front.blade.php         # Layout front : navbar gaming, mobile sidebar
│       ├── footer.blade.php        # Footer dark 4 colonnes
│       ├── auth.blade.php          # Pages login/register dark glassmorphism
│       └── client.blade.php        # Espace client (navbar secondaire)
└── deploy.sh                       # Script de déploiement vers la prod
```

---

## Comment installer

### 1. Copier le thème sur le serveur

```bash
# Depuis la racine du projet ClientXCMS
cp -r resources/themes/gamerack resources/themes/gamerack_backup  # sauvegarde optionnelle
# Ou directement déployer via deploy.sh (voir section deploy)
bash resources/themes/gamerack/deploy.sh
```

### 2. Ajouter le thème dans vite.config.js

Vérifier que `vite.config.js` scanne bien les thèmes custom (il est déjà configuré pour ça) :

```js
// vite.config.js — déjà présent :
...glob.sync('resources/themes/*/css/*.scss'),
```

Le thème `gamerack` est donc automatiquement compilé.

### 3. Recompiler les assets

```bash
npm run build
```

### 4. Activer le thème

**Via l'interface admin :**
Admin → Personnalisation → Thèmes → Activer "GameRack"

**Ou via la base de données / settings :**
```php
php artisan tinker
\App\Models\Admin\Setting::updateSettings(['theme' => 'gamerack']);
```

**Ou via artisan :**
```bash
php artisan theme:switch gamerack  # si la commande existe
```

### 5. Vider le cache

```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

---

## Comment activer

Une fois installé et compilé, allez dans :
**Admin → Personnalisation → Thèmes → GameRack → Activer**

---

## Fichiers overridés et pourquoi

| Fichier | Raison de l'override |
|---------|---------------------|
| `views/layouts/front.blade.php` | Navbar gaming glassmorphism, méga-menu, mobile sidebar custom, curseur glow, scroll reveal |
| `views/layouts/footer.blade.php` | Footer dark 4 colonnes avec jeux, liens sociaux Discord/Twitter |
| `views/layouts/auth.blade.php` | Pages auth dark theme gaming (glassmorphism card, background glow) |
| `views/layouts/client.blade.php` | Espace client avec branding GameRack |
| `views/home.blade.php` | Page d'accueil complète : hero, stats, catalogue jeux, CTA banner |
| `css/app.scss` | CSS complet incluant tout le design system GameRack (CSS custom props, navbar, footer, héro, composants) |

---

## Héritage du thème parent

Ce thème déclare `"parent_theme": "default"` dans `theme.json`.

Conséquence : **tous les fichiers non présents dans `gamerack/`** sont automatiquement servis depuis `default/`. Ex :
- Les vues store (`front/store/group.blade.php`, `front/store/index.blade.php`, etc.)
- Les vues client area (`front/client/`, `front/billing/`, etc.)
- Les composants partagés (`shared/`)
- Les erreurs (`errors/404.blade.php`, etc.)

Vous n'avez **rien à copier** pour ces fichiers — ils héritent automatiquement.

---

## Comment ajouter de nouveaux overrides

1. Identifier le fichier à modifier dans `resources/themes/default/views/`
2. Copier ce fichier dans la même arborescence sous `resources/themes/gamerack/views/`
3. Modifier la copie
4. Recompiler si besoin (`npm run build`)

Exemple — overrider la vue panier :
```bash
mkdir -p resources/themes/gamerack/views/front/store/basket
cp resources/themes/default/views/front/store/basket/show.blade.php \
   resources/themes/gamerack/views/front/store/basket/show.blade.php
# → modifier la copie
```

---

## Restaurer le thème default à l'état stock

Si vous avez modifié `resources/themes/default/` directement, vous devez le restaurer pour que le thème par défaut soit propre. Deux options :

**Option A — Via git (si le projet est versionné) :**
```bash
git checkout HEAD -- resources/themes/default/
```

**Option B — Réinstallation des assets ClientXCMS** (se référer à la doc officielle ClientXCMS).

**Option C — Manuellement :**
- Supprimer les styles GameRack de `default/css/app.scss` (tout ce qui est après le commentaire `/* GAMERACK PREMIUM DARK THEME */`)
- Restaurer `default/views/layouts/front.blade.php` à la version stock ClientXCMS
- Restaurer `default/views/layouts/footer.blade.php`, `auth.blade.php`, `home.blade.php`

---

## Maintien lors des mises à jour ClientXCMS

Lors d'une mise à jour :

1. **Si ClientXCMS modifie `default/`** → Votre thème `gamerack` n'est pas touché ✅
2. **Si ClientXCMS ajoute de nouvelles vues** → Elles sont automatiquement héritées ✅
3. **Si une vue overridée change d'API (variables Blade)** → Vous devrez mettre à jour votre override ⚠️

**Bonne pratique :** après chaque mise à jour de ClientXCMS, comparer vos overrides avec les nouvelles versions du thème default pour détecter les incompatibilités.

---

## Variables CSS GameRack

Les couleurs et paramètres de design sont dans `css/app.scss` sous `:root` :

```css
--gr-accent:        #8b5cf6;   /* Violet principal */
--gr-accent-light:  #a78bfa;
--gr-bg-primary:    #0a0a14;   /* Fond très sombre */
--gr-bg-secondary:  #0d0f1a;
```

Pour changer la couleur d'accent, modifier `--gr-accent` et recompiler.
