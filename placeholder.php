<?php
// ============================================================
// SVG Placeholder Image Generator
// Generates colored gradient placeholder images on-the-fly
// Usage: /placeholder.php?text=Product+Name&color=667eea&w=400&h=400
// ============================================================

$text   = isset($_GET['text'])  ? urldecode(substr($_GET['text'], 0, 25)) : 'Product';
$color  = isset($_GET['color']) ? preg_replace('/[^a-fA-F0-9]/', '', $_GET['color']) : '667eea';
$width  = isset($_GET['w'])     ? max(50, min(1200, (int)$_GET['w'])) : 400;
$height = isset($_GET['h'])     ? max(50, min(1200, (int)$_GET['h'])) : 400;

// Derive a slightly different shade for gradient end
$r = hexdec(substr($color, 0, 2));
$g = hexdec(substr($color, 2, 2));
$b = hexdec(substr($color, 4, 2));
$r2 = max(0, $r - 50);
$g2 = max(0, $g - 50);
$b2 = max(0, $b - 50);
$color2 = sprintf('%02x%02x%02x', $r2, $g2, $b2);

$fontSize  = max(12, min(24, (int)($width / 16)));
$iconSize  = max(24, min(64, (int)($width / 7)));
$cx        = $width / 2;
$cyIcon    = $height * 0.42;
$cyText    = $height * 0.62;

header('Content-Type: image/svg+xml');
header('Cache-Control: public, max-age=86400');
header('X-Content-Type-Options: nosniff');

// Output SVG (avoids PHP short-tag issues with XML declaration)
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<svg xmlns="http://www.w3.org/2000/svg" width="<?= $width ?>" height="<?= $height ?>" viewBox="0 0 <?= $width ?> <?= $height ?>" role="img" aria-label="<?= htmlspecialchars($text) ?>">
  <title><?= htmlspecialchars($text) ?></title>
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%"   stop-color="#<?= $color ?>"  stop-opacity="1"/>
      <stop offset="100%" stop-color="#<?= $color2 ?>" stop-opacity="1"/>
    </linearGradient>
    <filter id="s">
      <feDropShadow dx="0" dy="2" stdDeviation="3" flood-opacity="0.15"/>
    </filter>
  </defs>
  <!-- Background -->
  <rect width="<?= $width ?>" height="<?= $height ?>" fill="url(#g)" rx="0"/>
  <!-- Subtle pattern overlay -->
  <rect width="<?= $width ?>" height="<?= $height ?>" fill="white" opacity="0.05"/>
  <!-- Shopping bag icon (path) -->
  <g transform="translate(<?= $cx - $iconSize/2 ?>, <?= $cyIcon - $iconSize/2 ?>)" opacity="0.75">
    <svg width="<?= $iconSize ?>" height="<?= $iconSize ?>" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
      <line x1="3" y1="6" x2="21" y2="6"/>
      <path d="M16 10a4 4 0 0 1-8 0"/>
    </svg>
  </g>
  <!-- Product name text -->
  <text
    x="<?= $cx ?>"
    y="<?= $cyText ?>"
    font-family="'Segoe UI', Arial, sans-serif"
    font-size="<?= $fontSize ?>"
    font-weight="500"
    fill="white"
    text-anchor="middle"
    dominant-baseline="middle"
    opacity="0.9"
  ><?= htmlspecialchars($text) ?></text>
</svg>
