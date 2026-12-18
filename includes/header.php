<?php
/** Shared site header + mobile menu. Set $page ('home', 'recipes', 'about', 'contact' or '') before including. */
$page = $page ?? '';
?>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header" id="site-header">
    <div class="container header-inner">
      <?= logo() ?>
      <nav class="nav-desktop" aria-label="Main">
        <ul><?= nav_links($page) ?></ul>
      </nav>
      <div class="header-actions">
        <a class="btn btn-primary btn-sm header-cta" href="<?= url('recipes/') ?>"><?= icon('search') ?> Find a recipe</a>
        <button class="menu-toggle" type="button" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu"><?= icon('menu') ?></button>
      </div>
    </div>
  </header>

  <div class="mobile-overlay" id="mobile-overlay"></div>
  <nav class="mobile-menu" id="mobile-menu" aria-label="Mobile" inert>
    <div class="mobile-menu-head">
      <?= logo() ?>
      <button class="menu-close" type="button" aria-label="Close menu"><?= icon('close') ?></button>
    </div>
    <ul class="mobile-links"><?= nav_links($page) ?></ul>
    <div class="mobile-menu-foot">
      <a class="btn btn-primary btn-block" href="<?= url('recipes/') ?>"><?= icon('search') ?> Find a recipe</a>
      <p>Simple, everyday recipes for home cooks.</p>
    </div>
  </nav>
