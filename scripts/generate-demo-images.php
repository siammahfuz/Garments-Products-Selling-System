<?php
/**
 * Original demo SVG artwork generator for Aurelia Atelier.
 * Generates clean, copyright-free garment illustrations and hero banners.
 * Run: php scripts/generate-demo-images.php
 */

$root = dirname(__DIR__);
$dirs = [
    $root . '/public/images/products',
    $root . '/public/images/banners',
    $root . '/public/images/placeholders',
    $root . '/public/images/blog',
];
foreach ($dirs as $d) { @mkdir($d, 0775, true); }

function garmentPaths(string $type): string
{
    return match ($type) {
        'tshirt' => '<path d="M210 195 L255 165 Q300 190 345 165 L390 195 L455 245 L410 305 L375 280 L375 575 Q300 595 225 575 L225 280 L190 305 L145 245 Z"/>',
        'polo' => '<path d="M210 195 L255 165 Q300 190 345 165 L390 195 L455 245 L410 305 L375 280 L375 575 Q300 595 225 575 L225 280 L190 305 L145 245 Z"/><path d="M255 165 L278 235 L300 205 L322 235 L345 165 L300 190 Z" fill="#ffffff" fill-opacity=".22"/><circle cx="300" cy="222" r="4" fill="#1b1a18" fill-opacity=".25"/><circle cx="300" cy="245" r="4" fill="#1b1a18" fill-opacity=".25"/>',
        'shirt' => '<path d="M215 190 L260 165 Q300 185 340 165 L385 190 L455 240 L418 300 L375 275 L375 585 Q300 600 225 585 L225 275 L182 300 L145 240 Z"/><path d="M260 165 L300 285 L340 165 Z" fill="#ffffff" fill-opacity=".34"/><path d="M300 285 L300 585" stroke="#1b1a18" stroke-opacity=".12" stroke-width="3"/><circle cx="300" cy="325" r="3.5" fill="#1b1a18" fill-opacity=".2"/><circle cx="300" cy="385" r="3.5" fill="#1b1a18" fill-opacity=".2"/><circle cx="300" cy="445" r="3.5" fill="#1b1a18" fill-opacity=".2"/><circle cx="300" cy="505" r="3.5" fill="#1b1a18" fill-opacity=".2"/>',
        'pants' => '<path d="M215 165 L385 165 L405 620 L335 620 L300 345 L265 620 L195 620 Z"/><path d="M215 165 L385 165 L385 195 L215 195 Z" fill="#1b1a18" fill-opacity=".12"/><path d="M300 195 L300 345" stroke="#1b1a18" stroke-opacity=".15" stroke-width="3"/>',
        'jeans' => '<path d="M215 165 L385 165 L405 620 L335 620 L300 345 L265 620 L195 620 Z"/><path d="M215 165 Q230 225 255 225 M385 165 Q370 225 345 225" stroke="#f4e7c8" stroke-opacity=".55" stroke-width="3" fill="none"/><path d="M300 195 L300 345" stroke="#f4e7c8" stroke-opacity=".45" stroke-width="2"/><rect x="220" y="235" width="48" height="42" rx="4" fill="#1b1a18" fill-opacity=".08"/><rect x="332" y="235" width="48" height="42" rx="4" fill="#1b1a18" fill-opacity=".08"/>',
        'jacket' => '<path d="M210 190 L260 160 L300 195 L340 160 L390 190 L455 240 L415 305 L378 278 L378 580 L222 580 L222 278 L185 305 L145 240 Z"/><path d="M300 195 L300 580" stroke="#1b1a18" stroke-opacity=".2" stroke-width="4"/><path d="M240 370 L285 370 M315 370 L360 370" stroke="#1b1a18" stroke-opacity=".25" stroke-width="4" stroke-linecap="round"/><path d="M222 480 L378 480" stroke="#1b1a18" stroke-opacity=".14" stroke-width="3"/>',
        'hoodie' => '<path d="M245 175 Q300 120 355 175 L390 195 L455 245 L415 310 L378 282 L378 580 Q300 598 222 580 L222 282 L185 310 L145 245 L210 195 Z"/><path d="M250 180 Q300 245 350 180 Q300 150 250 180 Z" fill="#1b1a18" fill-opacity=".14"/><path d="M278 235 L278 320 M322 235 L322 320" stroke="#f5f1ea" stroke-opacity=".7" stroke-width="4" stroke-linecap="round"/><path d="M250 505 Q300 530 350 505 L355 555 Q300 570 245 555 Z" fill="#1b1a18" fill-opacity=".09"/>',
        'sweater' => '<path d="M210 195 L255 165 Q300 192 345 165 L390 195 L455 245 L410 305 L375 280 L375 570 Q300 590 225 570 L225 280 L190 305 L145 245 Z"/><path d="M255 165 Q300 195 345 165" stroke="#1b1a18" stroke-opacity=".18" stroke-width="8" fill="none"/><path d="M225 555 Q300 575 375 555" stroke="#1b1a18" stroke-opacity=".13" stroke-width="14" fill="none"/><path d="M225 280 Q300 310 375 280" stroke="#1b1a18" stroke-opacity=".08" stroke-width="3" fill="none"/>',
        'sportswear' => '<path d="M220 195 L262 170 Q300 192 338 170 L380 195 L440 245 L405 300 L375 278 L375 545 Q300 565 225 545 L225 278 L195 300 L160 245 Z"/><path d="M225 505 L375 505" stroke="#ffffff" stroke-opacity=".55" stroke-width="8"/><path d="M262 170 L265 220 M338 170 L335 220" stroke="#ffffff" stroke-opacity=".5" stroke-width="5"/>',
        'accessory' => '<path d="M190 360 Q190 210 300 210 Q410 210 410 360 Q410 430 365 445 L365 370 Q365 275 300 275 Q235 275 235 370 L235 445 Q190 430 190 360 Z"/><rect x="255" y="430" width="90" height="16" rx="6" fill="#1b1a18" fill-opacity=".25"/>',
        'kids' => '<path d="M225 215 L265 190 Q300 212 335 190 L375 215 L430 260 L398 312 L368 292 L368 510 Q300 528 232 510 L232 292 L202 312 L170 260 Z"/><circle cx="278" cy="350" r="10" fill="#ffffff" fill-opacity=".35"/><circle cx="322" cy="350" r="10" fill="#ffffff" fill-opacity=".35"/><path d="M270 400 Q300 430 330 400" stroke="#ffffff" stroke-opacity=".45" stroke-width="5" fill="none" stroke-linecap="round"/>',
        'dress' => '<path d="M240 190 L270 168 Q300 195 330 168 L360 190 L405 235 L375 280 L350 262 L385 590 Q300 620 215 590 L250 262 L225 280 L195 235 Z"/><path d="M250 350 Q300 370 350 350" stroke="#1b1a18" stroke-opacity=".12" stroke-width="4" fill="none"/>',
        default => '<rect x="200" y="200" width="200" height="380" rx="16"/>',
    };
}

function productSvg(string $name, string $type, string $color, string $bg, string $accent): string
{
    $paths = garmentPaths($type);
    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 800" width="600" height="800">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$bg}"/>
      <stop offset="1" stop-color="#e9e2d8"/>
    </linearGradient>
    <linearGradient id="cloth" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$color}"/>
      <stop offset="1" stop-color="{$accent}"/>
    </linearGradient>
    <filter id="sh" x="-20%" y="-20%" width="140%" height="140%">
      <feDropShadow dx="0" dy="18" stdDeviation="20" flood-color="#1b1a18" flood-opacity=".14"/>
    </filter>
  </defs>
  <rect width="600" height="800" fill="url(#bg)"/>
  <circle cx="300" cy="390" r="235" fill="#ffffff" fill-opacity=".22"/>
  <g filter="url(#sh)" fill="url(#cloth)" stroke="#1b1a18" stroke-opacity=".08" stroke-width="2">
    {$paths}
  </g>
  <text x="300" y="745" text-anchor="middle" font-family="Georgia,serif" font-size="15" letter-spacing="5" fill="#1b1a18" fill-opacity=".38">AURELIA ATELIER</text>
</svg>
SVG;
}

function bannerSvg(string $title, string $subtitle, string $bg1, string $bg2, string $garmentType, string $color): string
{
    $paths = garmentPaths($garmentType);
    $safeTitle = htmlspecialchars($title, ENT_XML1);
    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1400 700" width="1400" height="700">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$bg1}"/>
      <stop offset="1" stop-color="{$bg2}"/>
    </linearGradient>
    <linearGradient id="cloth" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$color}"/>
      <stop offset="1" stop-color="#7c6d5f"/>
    </linearGradient>
  </defs>
  <rect width="1400" height="700" fill="url(#bg)"/>
  <circle cx="1080" cy="350" r="310" fill="#ffffff" fill-opacity=".2"/>
  <g transform="translate(790 20) scale(0.86)" fill="url(#cloth)" opacity=".92">
    {$paths}
  </g>
  <text x="90" y="240" font-family="Georgia,serif" font-size="68" fill="#1b1a18">{$safeTitle}</text>
  <line x1="90" y1="285" x2="160" y2="285" stroke="#9b5d42" stroke-width="3"/>
  <text x="90" y="340" font-family="Arial,sans-serif" font-size="20" letter-spacing="3" fill="#4a4844">DEMO EDITORIAL ARTWORK</text>
  <text x="90" y="625" font-family="Arial,sans-serif" font-size="12" letter-spacing="6" fill="#8a857e">AURELIA ATELIER · ORIGINAL SAMPLE VISUAL</text>
</svg>
SVG;
}

// Product artwork: name => [type, primary color, highlight/accent]
$art = [
    'classic-cotton-tee' => ['tshirt', '#e8e2d8', '#d6ccbe'],
    'essential-polo' => ['polo', '#2f3b4c', '#1e2938'],
    'oxford-button-shirt' => ['shirt', '#dce6ef', '#bfd0e0'],
    'slim-fit-chinos' => ['pants', '#b8a68d', '#9e8b70'],
    'raw-selvedge-jeans' => ['jeans', '#3b5573', '#283e59'],
    'tailored-blazer' => ['jacket', '#3c3631', '#26211d'],
    'heavyweight-hoodie' => ['hoodie', '#8f9b8b', '#6f7d6b'],
    'merino-crew-sweater' => ['sweater', '#c38b70', '#a56e54'],
    'performance-training-tee' => ['sportswear', '#4b6570', '#344c56'],
    'linen-beret-cap' => ['accessory', '#a98b6d', '#8b6e51'],
    'kids-play-set' => ['kids', '#d9b56f', '#c19a52'],
    'wrap-summer-dress' => ['dress', '#b7736b', '#96584f'],
    'linen-relaxed-shirt' => ['shirt', '#e2d7c5', '#cbbca5'],
    'cropped-denim-jacket' => ['jacket', '#5c7896', '#435d79'],
    'knit-cardigan' => ['sweater', '#d8c8b4', '#bda990'],
    'pleated-wide-trousers' => ['pants', '#4a4844', '#32302d'],
    'striped-graphic-tee' => ['tshirt', '#efe9df', '#d8cfc0'],
    'utility-overshirt' => ['jacket', '#7a8471', '#5e6856'],
    'athletic-joggers' => ['pants', '#2f3336', '#1e2123'],
    'kids-cotton-hoodie' => ['hoodie', '#8ea9a0', '#6e8a80'],
];
foreach ($art as $slug => [$type, $color, $accent]) {
    $bg = ($slug === 'raw-selvedge-jeans' || $slug === 'tailored-blazer' || $slug === 'utility-overshirt') ? '#ede8e0' : '#f5f1ea';
    file_put_contents($dirs[0] . '/' . $slug . '.svg', productSvg($slug, $type, $color, $bg, $accent));
    // Alternate gallery view: slightly tinted background
    file_put_contents($dirs[0] . '/' . $slug . '-alt.svg', productSvg($slug, $type, $accent, '#eae3d8', $color));
}

$banners = [
    'hero-1' => ['The New Season', 'Considered essentials, tailored for every day.', '#f4efe8', '#e4d9c9', 'tshirt', '#c9b8a3'],
    'hero-2' => ['Modern Tailoring', 'Refined silhouettes with effortless comfort.', '#eeeae4', '#dcd6cb', 'jacket', '#4b4742'],
    'hero-3' => ['Weekend Edit', 'Soft layers and relaxed staples.', '#f5ede8', '#e8d8cf', 'sweater', '#b07e66'],
    'promo-1' => ['Essential Layers', 'Build your core wardrobe.', '#f2eee8', '#e4ddd2', 'hoodie', '#8a9484'],
    'promo-2' => ['Everyday Denim', 'Crafted for movement.', '#ece9e4', '#d8d2c8', 'jeans', '#3d5775'],
];
foreach ($banners as $slug => [$t, $s, $b1, $b2, $type, $color]) {
    file_put_contents($dirs[1] . '/' . $slug . '.svg', bannerSvg($t, $s, $b1, $b2, $type, $color));
}

file_put_contents($dirs[2] . '/product-default.svg', productSvg('Default', 'tshirt', '#ded7cc', '#f5f1ea', '#c8bfb2'));
foreach (['fabric', 'atelier', 'care'] as $i => $blog) {
    file_put_contents($dirs[3] . '/' . $blog . '.svg', bannerSvg(ucfirst($blog), 'Aurelia Journal', '#f2eee8', '#e2d9cc', $i === 0 ? 'shirt' : ($i === 1 ? 'jacket' : 'sweater'), '#b7a893'));
}

echo "Generated " . (count($art) * 2 + count($banners) + 4) . " original demo SVG assets.\n";
