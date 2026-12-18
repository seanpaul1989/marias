<?php /** Shared site footer, back to top button and scripts. */ ?>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <?= logo() ?>
        <p>Simple home cooking for everyday cooks. Everyday ingredients, clear steps and food made with love.</p>
      </div>
      <div class="footer-col">
        <h2 class="footer-title">Recipes</h2>
        <ul>
          <?php foreach ($CATEGORIES as $c): ?>
          <li><a href="<?= url('recipes/?category=' . $c['slug']) ?>"><?= e($c['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-col">
        <h2 class="footer-title">Explore</h2>
        <ul>
          <li><a href="<?= url() ?>">Home</a></li>
          <li><a href="<?= url('recipes/') ?>">All recipes</a></li>
          <li><a href="<?= url('about/') ?>">About Maria</a></li>
          <li><a href="<?= url('contact/') ?>">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col footer-cta">
        <h2 class="footer-title">Cook with Maria</h2>
        <p>Have a question about a recipe or a dish you would love to see here?</p>
        <a class="btn btn-outline-light btn-sm" href="<?= url('contact/') ?>"><?= icon('chat') ?> Send a message</a>
        <a class="footer-phone" href="tel:<?= CONTACT_PHONE ?>"><?= icon('phone', 'icon-sm') ?> <?= PHONE_DISPLAY ?></a>
      </div>
    </div>
    <div class="container footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved. Food photos from <a href="https://unsplash.com" rel="noopener">Unsplash</a>.</p>
      <ul class="legal-links" aria-label="Legal">
        <li><a href="<?= url('privacy-policy/') ?>">Privacy Policy</a></li>
        <li><a href="<?= url('terms/') ?>">Terms of Use</a></li>
        <li><a href="<?= url('disclaimer/') ?>">Disclaimer</a></li>
      </ul>
    </div>
  </footer>

  <button class="to-top" type="button" aria-label="Back to top"><?= icon('up') ?></button>
  <script src="<?= asset('assets/js/main.js') ?>" defer></script>
