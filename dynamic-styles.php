<?php
// dynamic-styles.php - CSS dinâmico baseado nas configurações
header('Content-Type: text/css; charset=utf-8');
header('Cache-Control: public, max-age=3600'); // Cache por 1 hora

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/utils.php';

// Carregar cores das configurações
$hero_bg_color = setting_get('hero_bg_color', '#dc2626');
$hero_text_color = setting_get('hero_text_color', '#ffffff');
$button_bg_color = setting_get('button_bg_color', '#dc2626');
$button_hover_color = setting_get('button_hover_color', '#b91c1c');
$button_text_color = setting_get('button_text_color', '#ffffff');
$accent_color = setting_get('accent_color', '#f59e0b');

// Função para escurecer cor (hover effect)
function adjustBrightness($hex, $steps) {
    $hex = str_replace('#', '', $hex);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    $r = max(0, min(255, $r + $steps));
    $g = max(0, min(255, $g + $steps));
    $b = max(0, min(255, $b + $steps));
    
    return '#' . sprintf('%02x%02x%02x', $r, $g, $b);
}

$button_hover_auto = adjustBrightness($button_bg_color, -30);
?>

/* ===================================
   CSS DINÂMICO - CORES PERSONALIZÁVEIS
   =================================== */

:root {
    --hero-bg-color: <?= $hero_bg_color ?>;
    --hero-text-color: <?= $hero_text_color ?>;
    --button-bg-color: <?= $button_bg_color ?>;
    --button-hover-color: <?= $button_hover_color ?>;
    --button-text-color: <?= $button_text_color ?>;
    --accent-color: <?= $accent_color ?>;
    --button-hover-auto: <?= $button_hover_auto ?>;
}

/* === SEÇÃO HERO === */
.hero-section,
.hero {
    background: linear-gradient(135deg, var(--hero-bg-color) 0%, <?= adjustBrightness($hero_bg_color, -20) ?> 100%) !important;
    color: var(--hero-text-color) !important;
}

.hero h1,
.hero h2,
.hero .hero-title {
    color: var(--hero-text-color) !important;
}

.hero p,
.hero .hero-subtitle {
    color: <?= adjustBrightness($hero_text_color, -30) ?> !important;
}

/* === BOTÕES PRINCIPAIS === */
.btn-primary,
.btn-add-cart,
.btn-checkout,
.btn-action,
button[type="submit"]:not(.btn-outline):not(.btn-secondary):not(.btn-danger) {
    background-color: var(--button-bg-color) !important;
    border-color: var(--button-bg-color) !important;
    color: var(--button-text-color) !important;
}

.btn-primary:hover,
.btn-add-cart:hover,
.btn-checkout:hover,
.btn-action:hover,
button[type="submit"]:hover:not(.btn-outline):not(.btn-secondary):not(.btn-danger) {
    background-color: var(--button-hover-color) !important;
    border-color: var(--button-hover-color) !important;
    color: var(--button-text-color) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* === BOTÕES DE CATEGORIA (CHIPS) === */
.category-chip.active,
.filter-chip.active {
    background-color: var(--button-bg-color) !important;
    color: var(--button-text-color) !important;
    border-color: var(--button-bg-color) !important;
}

/* === ELEMENTOS DE DESTAQUE === */
.badge-featured,
.product-price,
.accent-text {
    color: var(--accent-color) !important;
}

.accent-bg {
    background-color: var(--accent-color) !important;
    color: #ffffff !important;
}

/* === LINKS E HOVER === */
a.btn-link,
.link-primary {
    color: var(--button-bg-color) !important;
}

a.btn-link:hover,
.link-primary:hover {
    color: var(--button-hover-color) !important;
}

/* === TOPBAR/NAVBAR === */
.topbar {
    background: linear-gradient(90deg, var(--hero-bg-color) 0%, <?= adjustBrightness($hero_bg_color, 10) ?> 100%) !important;
}

.topbar,
.topbar a,
.topbar .navbar-brand {
    color: var(--hero-text-color) !important;
}

/* === CART BADGE === */
.cart-badge {
    background-color: var(--accent-color) !important;
    color: #ffffff !important;
}

/* === FORMULÁRIOS === */
.form-check-input:checked {
    background-color: var(--button-bg-color) !important;
    border-color: var(--button-bg-color) !important;
}

/* === ADMIN PANEL === */
.admin-hero {
    background: linear-gradient(135deg, var(--hero-bg-color) 0%, <?= adjustBrightness($hero_bg_color, -20) ?> 100%) !important;
    color: var(--hero-text-color) !important;
}

.admin-hero h1,
.admin-hero h2 {
    color: var(--hero-text-color) !important;
}

/* === RESPONSIVIDADE === */
@media (max-width: 768px) {
    .hero {
        padding: 2rem 1rem !important;
    }
    
    .btn-primary,
    .btn-add-cart {
        padding: 0.75rem 1.5rem !important;
        font-size: 0.95rem !important;
    }
}

/* === ANIMAÇÕES === */
.btn-primary,
.btn-add-cart,
.btn-checkout {
    transition: all 0.3s ease !important;
}

.hero {
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 30% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
    pointer-events: none;
}