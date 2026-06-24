#!/usr/bin/env bash
# ============================================================
# deploy.sh — Déploiement du thème GameRack vers la prod
# Usage : bash resources/themes/gamerack/deploy.sh
# À exécuter depuis la RACINE du projet ClientXCMS
# ============================================================

set -euo pipefail

THEME_NAME="gamerack"
THEME_SRC="resources/themes/${THEME_NAME}"
PROD_DIR="${PWD}"

# --- Couleurs ---
RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; NC='\033[0m'
info()  { echo -e "${GREEN}[INFO]${NC} $1"; }
warn()  { echo -e "${YELLOW}[WARN]${NC} $1"; }
error() { echo -e "${RED}[ERROR]${NC} $1"; exit 1; }

# --- Vérifications préalables ---
[[ ! -d "${THEME_SRC}" ]] && error "Thème source introuvable : ${THEME_SRC}"
[[ ! -f "artisan" ]] && error "Exécuter depuis la racine du projet Laravel"

info "Déploiement du thème '${THEME_NAME}' depuis ${THEME_SRC}"

# --- 1. Compilation des assets ---
info "Compilation des assets (npm run build)..."
if ! npm run build; then
    error "Échec de la compilation npm"
fi

# --- 2. Vider les caches Laravel ---
info "Vidage des caches Laravel..."
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear

# --- 3. Recacher la config (prod) ---
if [[ "${APP_ENV:-production}" == "production" ]]; then
    info "Mise en cache de la configuration pour la production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

# --- 4. Symlink des assets publics (si le thème a un dossier assets/) ---
ASSETS_DIR="${THEME_SRC}/assets"
PUBLIC_THEME_DIR="public/themes/${THEME_NAME}"
if [[ -d "${ASSETS_DIR}" ]] && [[ ! -L "${PUBLIC_THEME_DIR}" ]]; then
    info "Création du symlink d'assets : ${PUBLIC_THEME_DIR} → ${ASSETS_DIR}"
    ln -rs "${ASSETS_DIR}" "${PUBLIC_THEME_DIR}"
fi

# --- 5. Activer le thème ---
info "Activation du thème '${THEME_NAME}' dans la base de données..."
php artisan tinker --execute="\\App\\Models\\Admin\\Setting::updateSettings(['theme' => '${THEME_NAME}']); echo 'Thème activé';"

# --- 6. Vérification ---
echo ""
info "Déploiement terminé !"
echo -e "  Thème actif   : ${GREEN}${THEME_NAME}${NC}"
echo -e "  URL de test   : ${PROD_DIR}/.env → APP_URL"
echo ""
warn "Penser à vérifier visuellement https://gamerack.fr après le déploiement."
warn "Si le thème n'apparaît pas, vider le cache du navigateur (Ctrl+Shift+R)."
