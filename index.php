<?php
require __DIR__ . '/includes/init.php';
$page = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Maria's Kitchen | Easy Family Recipes and Home Cooking</title>
  <meta name="description" content="Simple family recipes from Maria's Kitchen. Breakfasts, pasta, soups, salads, dinners and desserts with clear steps anyone can follow.">
  <link rel="canonical" href="<?= abs_url('') ?>">
  <meta property="og:url" content="<?= abs_url('') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Maria's Kitchen | Easy Family Recipes and Home Cooking">
  <meta property="og:description" content="Simple family recipes from Maria's Kitchen. Breakfasts, pasta, soups, salads, dinners and desserts with clear steps anyone can follow.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="<?= asset('assets/img/favicon.svg') ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://images.unsplash.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Maria's Kitchen",
    "url": "<?= abs_url('') ?>",
    "email": "<?= CONTACT_EMAIL ?>",
    "telephone": "<?= CONTACT_PHONE ?>",
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "<?= CONTACT_PHONE ?>",
      "email": "<?= CONTACT_EMAIL ?>",
      "contactType": "customer support"
    }
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "Maria's Kitchen",
    "url": "<?= abs_url('') ?>",
    "potentialAction": {
      "@type": "SearchAction",
      "target": "<?= abs_url('recipes/?q={search_term_string}') ?>",
      "query-input": "required name=search_term_string"
    }
  }
  </script>
  <!-- Microsoft Clarity -->
  <script type="text/javascript">
      (function(c,l,a,r,i,t,y){
          c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
          t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
          y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
      })(window, document, "clarity", "script", "zux1bil6rg");
  </script>
</head>
<body class="page-home">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-copy">
          <p class="eyebrow"><?= icon('leaf') ?> Family style home cooking</p>
          <h1>Home cooking that brings everyone to the table.</h1>
          <p class="lead">Simple recipes from Maria's kitchen, written so anyone can cook them. From lazy Sunday pancakes to weeknight pasta in 30 minutes.</p>
          <form class="hero-search" action="<?= url('recipes/') ?>" method="get" role="search">
            <label for="hero-q" class="sr-only">Search recipes</label>
            <?= icon('search', 'hero-search-icon') ?>
            <input id="hero-q" type="search" name="q" placeholder="Search pasta, chicken, cake..." autocomplete="off">
            <button type="submit" class="btn btn-primary">Search</button>
          </form>
          <ul class="hero-stats" aria-label="Site highlights">
            <li><strong><?= count($RECIPES) ?></strong><span>Recipes</span></li>
            <li><strong><?= count($CATEGORIES) ?></strong><span>Categories</span></li>
            <li><strong>Free</strong><span>To read and cook</span></li>
          </ul>
        </div>
        <div class="hero-media">
          <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&h=1080&q=70" alt="A beautifully plated home cooked dinner on a rustic table" width="900" height="1080" fetchpriority="high">
          <a class="hero-float" href="<?= url('recipes/farfalle-al-pomodoro/') ?>">
            <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=120&h=120&q=70" alt="" width="56" height="56">
            <span>
              <small>Maria's favourite</small>
              <strong>Farfalle with Blistered Cherry Tomatoes</strong>
              <span class="hero-float-meta"><?= icon('clock', 'icon-sm') ?> 25 min</span>
            </span>
          </a>
        </div>
      </div>
    </section>

    <section class="section section-tight" aria-labelledby="cats-title">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow">Browse by category</p>
            <h2 id="cats-title">What are you in the mood for?</h2>
          </div>
        </div>
        <?php render_category_grid(); ?>
      </div>
    </section>

    <section class="section section-alt" aria-labelledby="featured-title">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow">Most loved</p>
            <h2 id="featured-title">Featured recipes</h2>
          </div>
          <a class="link-arrow" href="<?= url('recipes/') ?>">View all recipes <?= icon('arrow') ?></a>
        </div>
        <?php render_recipe_grid(featured_recipes(6)); ?>
      </div>
    </section>

    <section class="section" aria-labelledby="spot-title">
      <div class="container spotlight">
        <div class="spotlight-media">
          <img src="https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&fit=crop&w=960&h=760&q=70" alt="Sliced seared steak served with crispy fries and herbs" width="960" height="760" loading="lazy" decoding="async">
        </div>
        <div class="spotlight-copy">
          <p class="eyebrow">Recipe of the week</p>
          <h2 id="spot-title">Pan Seared Garlic Butter Steak</h2>
          <p>The keys to a great steak are a properly hot pan, a dry surface and patience. Once the crust forms, a generous knob of butter with garlic and thyme turns it into something truly special.</p>
          <ul class="spot-facts">
            <li><?= icon('clock') ?><span><strong>20 min</strong>Total time</span></li>
            <li><?= icon('level') ?><span><strong>Medium</strong>Difficulty</span></li>
            <li><?= icon('leaf') ?><span><strong>6</strong>Ingredients</span></li>
          </ul>
          <a class="btn btn-primary" href="<?= url('recipes/garlic-butter-steak/') ?>">Cook this recipe <?= icon('arrow') ?></a>
        </div>
      </div>
    </section>

    <section class="section section-alt" aria-labelledby="promise-title">
      <div class="container">
        <div class="section-head section-head-center">
          <div>
            <p class="eyebrow">How the recipes work</p>
            <h2 id="promise-title">Written for real home kitchens</h2>
          </div>
        </div>
        <ul class="feature-grid">
          <li class="feature">
            <span class="feature-icon"><?= icon('check') ?></span>
            <h3>Clear, numbered steps</h3>
            <p>Every recipe is broken into short steps you can tick off as you cook, with tips for the tricky parts.</p>
          </li>
          <li class="feature">
            <span class="feature-icon"><?= icon('leaf') ?></span>
            <h3>Everyday ingredients</h3>
            <p>No hunting for rare items. Everything can be found at a regular supermarket.</p>
          </li>
          <li class="feature">
            <span class="feature-icon"><?= icon('timer') ?></span>
            <h3>Timings up front</h3>
            <p>Prep, cook and total times are shown at the top of every recipe, so you can plan dinner before you start.</p>
          </li>
        </ul>
      </div>
    </section>

    <section class="section" aria-labelledby="meet-title">
      <div class="container meet">
        <div class="meet-media">
          <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&h=900&q=70" alt="Hands preparing fresh vegetables on a wooden chopping board" width="800" height="900" loading="lazy" decoding="async">
        </div>
        <div class="meet-copy">
          <p class="eyebrow">Meet the cook</p>
          <h2 id="meet-title">Hello, I'm Maria.</h2>
          <p>I love cooking the kind of food that brings people to the table: generous pasta, warming soups, easy breakfasts and desserts worth sharing. This is where I share those recipes, written as clearly as I can.</p>
          <p>My hope is simple: that you find something here that makes your table a little warmer tonight.</p>
          <a class="btn btn-outline" href="<?= url('about/') ?>">Read my story <?= icon('arrow') ?></a>
        </div>
      </div>
    </section>

    <?php render_newsletter(); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
