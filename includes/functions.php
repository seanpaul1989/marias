<?php
/* ------------------------------------------------------------------ URLs */

/** Web path of the site folder, e.g. "/websites/marias%20kitchen-%20recipe%20website" or "" at a domain root. */
function base_path(): string
{
    static $base = null;
    if ($base !== null) return $base;
    $doc  = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $root = realpath(ROOT) ?: ROOT;
    $rel  = '';
    if ($doc !== '' && stripos($root, $doc) === 0) {
        $rel = trim(str_replace('\\', '/', substr($root, strlen($doc))), '/');
    }
    return $base = $rel === '' ? '' : '/' . implode('/', array_map('rawurlencode', explode('/', $rel)));
}

/** Clean, root relative link to a page: url('recipes/') -> /.../recipes/ */
function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

/** Full absolute URL, for canonical links, Open Graph and schema markup. */
function abs_url(string $path = ''): string
{
    if (SITE_URL !== '') return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
    // Hosts like DigitalOcean handle HTTPS in front of the app and pass the
    // original protocol in X-Forwarded-Proto.
    $https  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
           || strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')[0])) === 'https';
    $host   = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host . url($path);
}

/** Link to a CSS/JS/image file with a version stamp so browsers pick up changes. */
function asset(string $path): string
{
    $file = ROOT . '/' . $path;
    return url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/* ------------------------------------------------------------------ formatting */

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function icon(string $name, string $class = ''): string
{
    global $ICONS;
    return '<svg class="icon ' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . ($ICONS[$name] ?? '') . '</svg>';
}

function fmt_time(int $min): string
{
    if ($min < 60) return $min . ' min';
    $h = intdiv($min, 60);
    $m = $min % 60;
    return $m ? "$h hr $m min" : "$h hr";
}

function img_url(string $url, int $w, ?int $h = null): string
{
    $h ??= (int)round($w * 0.75);
    return $url . "?auto=format&fit=crop&w=$w&h=$h&q=70";
}

/* ------------------------------------------------------------------ recipe data helpers */

function recipe(string $slug): ?array
{
    global $RECIPES;
    return $RECIPES[$slug] ?? null;
}

function category(string $slug): ?array
{
    global $CATEGORIES;
    return $CATEGORIES[$slug] ?? null;
}

function recipes_in(string $cat): array
{
    global $RECIPES;
    return array_filter($RECIPES, fn($r) => $r['category'] === $cat);
}

function featured_recipes(int $limit = 6): array
{
    global $RECIPES;
    return array_slice(array_filter($RECIPES, fn($r) => $r['featured']), 0, $limit);
}

/** Same category first, then the rest, skipping the current recipe. */
function related_recipes(string $slug, int $limit = 3): array
{
    global $RECIPES;
    $current = $RECIPES[$slug] ?? null;
    $list = array_filter($RECIPES, fn($r) => $r['slug'] !== $slug);
    if ($current) {
        uasort($list, fn($a, $b) => ($b['category'] === $current['category']) <=> ($a['category'] === $current['category']));
    }
    return array_slice($list, 0, $limit);
}

/* ------------------------------------------------------------------ components */

function nav_items(): array
{
    return [
        'home'    => ['Home', ''],
        'recipes' => ['Recipes', 'recipes/'],
        'about'   => ['About Maria', 'about/'],
        'contact' => ['Contact', 'contact/'],
    ];
}

function nav_links(string $active): string
{
    $out = '';
    foreach (nav_items() as $key => [$label, $href]) {
        $cur = $key === $active ? ' class="active" aria-current="page"' : '';
        $out .= '<li><a href="' . url($href) . '"' . $cur . '>' . $label . '</a></li>';
    }
    return $out;
}

function logo(): string
{
    return '<a class="logo" href="' . url() . '" aria-label="' . e(SITE_NAME) . ' home">
      <span class="logo-mark">' . icon('hat') . '</span>
      <span class="logo-text">Maria\'s <em>Kitchen</em></span>
    </a>';
}

/** Visible breadcrumb. $trail = [['Recipes', 'recipes/'], ['Current page']]; Home is added automatically. */
function breadcrumb(array $trail): string
{
    $items = array_merge([['Home', '']], $trail);
    $last = count($items) - 1;
    $html = '';
    foreach ($items as $i => $it) {
        $label = $i === 0 ? icon('home', 'icon-sm') . '<span>Home</span>' : e($it[0]);
        $html .= $i === $last
            ? '<li aria-current="page"><span>' . $label . '</span></li>'
            : '<li><a href="' . url($it[1]) . '">' . $label . '</a>' . icon('chevron', 'crumb-sep') . '</li>';
    }
    return '<nav class="breadcrumb" aria-label="Breadcrumb"><ol>' . $html . '</ol></nav>';
}

function recipe_card(array $r, string $tag = 'h3', bool $eager = false): string
{
    $cat = category($r['category']);
    return '<article class="recipe-card" data-category="' . e($r['category']) . '" data-title="' . e(mb_strtolower($r['title'])) . '" data-search="' . e($r['search']) . '" data-time="' . $r['total'] . '" data-featured="' . ($r['featured'] ? 1 : 0) . '">
        <a class="recipe-card-link" href="' . url('recipes/' . $r['slug'] . '/') . '">
          <div class="recipe-card-media">
            <img src="' . e(img_url($r['image'], 640, 480)) . '" alt="' . e($r['imageAlt']) . '" width="640" height="480" ' . ($eager ? '' : 'loading="lazy" ') . 'decoding="async">
            <span class="pill pill-on-image">' . e($cat['name']) . '</span>
          </div>
          <div class="recipe-card-body">
            <' . $tag . ' class="recipe-card-title">' . e($r['title']) . '</' . $tag . '>
            <p class="recipe-card-text">' . e($r['excerpt']) . '</p>
            <ul class="meta-row" aria-label="Recipe details">
              <li>' . icon('clock') . '<span>' . fmt_time($r['total']) . '</span></li>
              <li>' . icon('level') . '<span>' . e($r['difficulty']) . '</span></li>
              <li>' . icon('users') . '<span>Serves ' . (int)$r['servings'] . '</span></li>
            </ul>
          </div>
        </a>
      </article>';
}

function render_recipe_grid(array $list, string $tag = 'h3', string $id = '', int $eagerCount = 0): void
{
    echo '<div class="recipe-grid"' . ($id ? ' id="' . e($id) . '"' : '') . '>';
    $i = 0;
    foreach ($list as $r) echo "\n          " . recipe_card($r, $tag, $i++ < $eagerCount);
    echo "\n        </div>";
}

function render_category_grid(): void
{
    global $CATEGORIES;
    echo '<ul class="cat-grid">';
    foreach ($CATEGORIES as $c) {
        $list = recipes_in($c['slug']);
        $sample = reset($list);
        $n = count($list);
        echo '<li>
          <a class="cat-card" href="' . url('recipes/?category=' . $c['slug']) . '">
            <img src="' . e(img_url($sample['image'], 240, 240)) . '" alt="" width="120" height="120" loading="lazy" decoding="async">
            <span class="cat-name">' . e($c['name']) . '</span>
            <span class="cat-count">' . $n . ' ' . ($n === 1 ? 'recipe' : 'recipes') . '</span>
          </a>
        </li>';
    }
    echo '</ul>';
}

function render_category_chips(): void
{
    global $CATEGORIES, $RECIPES;
    echo '<div class="chip-row" role="group" aria-label="Filter by category">';
    echo '<button type="button" class="chip" data-filter="all" aria-pressed="true">All <span>' . count($RECIPES) . '</span></button>';
    foreach ($CATEGORIES as $c) {
        echo '<button type="button" class="chip" data-filter="' . e($c['slug']) . '" aria-pressed="false">' . e($c['name']) . ' <span>' . count(recipes_in($c['slug'])) . '</span></button>';
    }
    echo '</div>';
}

function render_newsletter(): void
{
    echo '<section class="newsletter newsletter-band" id="newsletter" aria-labelledby="newsletter-title">
    <div class="container">
      <div class="newsletter-card">
        <div class="newsletter-copy">
          <p class="eyebrow eyebrow-light">Recipe newsletter</p>
          <h2 id="newsletter-title">Get new recipes by email</h2>
          <p>Join the mailing list for new recipes and seasonal cooking tips. Your email is only used for this newsletter, and you can unsubscribe at any time.</p>
        </div>
        <form class="newsletter-form js-ajax-form" action="' . url('api/subscribe') . '" method="post" novalidate>
          <div class="hp-field" aria-hidden="true"><label for="nl-website">Leave this field empty</label><input id="nl-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
          <div class="field">
            <label for="nl-email" class="sr-only">Email address</label>
            <input id="nl-email" type="email" name="email" placeholder="Your email address" autocomplete="email" required>
            <p class="field-error" role="alert"></p>
          </div>
          <button type="submit" class="btn btn-light">Subscribe ' . icon('arrow') . '</button>
          <p class="form-consent">By subscribing you agree to our <a href="' . url('privacy-policy/') . '">Privacy Policy</a>.</p>
          <p class="form-success" role="status" hidden>' . icon('check') . ' Thank you! You are now on the mailing list.</p>
          <p class="form-fail" role="alert" hidden>Sorry, that did not work. Please try again, or email <a href="mailto:' . CONTACT_EMAIL . '">' . CONTACT_EMAIL . '</a>.</p>
        </form>
      </div>
    </div>
  </section>';
}

/** "You might also like" block at the bottom of a recipe page. */
function render_related(string $slug): void
{
    echo '<section class="section section-alt related" aria-labelledby="related-title">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow">Keep cooking</p>
            <h2 id="related-title">You might also like</h2>
          </div>
          <a class="link-arrow" href="' . url('recipes/') . '">All recipes ' . icon('arrow') . '</a>
        </div>
        ';
    render_recipe_grid(related_recipes($slug));
    echo '
      </div>
    </section>';
}
