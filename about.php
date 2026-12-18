<?php
require __DIR__ . '/includes/init.php';
$page = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Maria's Kitchen: Simple Family Recipes | Maria's Kitchen</title>
  <meta name="description" content="About Maria's Kitchen: a free collection of simple, everyday family recipes with clear steps, scalable ingredients and practical tips.">
  <link rel="canonical" href="<?= abs_url('about/') ?>">
  <meta property="og:url" content="<?= abs_url('about/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="About Maria's Kitchen: Simple Family Recipes | Maria's Kitchen">
  <meta property="og:description" content="About Maria's Kitchen: a free collection of simple, everyday family recipes with clear steps, scalable ingredients and practical tips.">
  <meta property="og:type" content="website">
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
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "<?= abs_url('') ?>"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "About Maria"
      }
    ]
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
<body class="page-about">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <section class="page-head">
      <div class="container">
        <?= breadcrumb([['About Maria']]) ?>
        <p class="eyebrow">About this site</p>
        <h1>A kitchen full of family, flavour and love</h1>
        <p class="lead">What Maria’s Kitchen is, who it is for and how the recipes are written.</p>
      </div>
    </section>
    <section class="section section-first">
      <div class="container story">
        <div class="story-media">
          <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&h=960&q=70" alt="Hands preparing fresh vegetables on a wooden chopping board" width="800" height="960" fetchpriority="high">
        </div>
        <div class="story-copy prose">
          <h2>Good food for everyday cooks</h2>
          <p>Maria's Kitchen is a free recipe website for people who want to cook good, comforting food at home without fuss. You will find breakfasts, soups, pasta, salads, family dinners and desserts, all written for ordinary pans and everyday ingredients.</p>
          <p>Every recipe follows the same clear format: the times and servings up front, an ingredients list you can scale and tick off, short numbered steps, and practical tips for the parts that can go wrong.</p>
          <p>The site is free to read. To help cover the cost of running it, some pages show advertising. Ads never change which recipes appear here or what they say.</p>
          <blockquote>
            <p>“Good food does not need to be complicated. It needs to be made with care, and shared.”</p>
            <cite>Maria</cite>
          </blockquote>
        </div>
      </div>
    </section>

    <section class="section section-alt" aria-labelledby="values-title">
      <div class="container">
        <div class="section-head section-head-center">
          <div>
            <p class="eyebrow">What I believe</p>
            <h2 id="values-title">Three kitchen rules I live by</h2>
          </div>
        </div>
        <ul class="feature-grid">
          <li class="feature">
            <span class="feature-icon"><?= icon('heart') ?></span>
            <h3>Cook for people</h3>
            <p>Food tastes better shared. My recipes are sized for real families and easy to scale up or down.</p>
          </li>
          <li class="feature">
            <span class="feature-icon"><?= icon('leaf') ?></span>
            <h3>Respect the season</h3>
            <p>Ripe summer tomatoes and winter root vegetables need very little help. I let good produce shine.</p>
          </li>
          <li class="feature">
            <span class="feature-icon"><?= icon('bulb') ?></span>
            <h3>Explain the why</h3>
            <p>Knowing why a step matters makes you a more confident cook, so every recipe comes with tips.</p>
          </li>
        </ul>
      </div>
    </section>

    <section class="section" aria-labelledby="numbers-title">
      <div class="container">
        <h2 id="numbers-title" class="sr-only">Maria's Kitchen in numbers</h2>
        <ul class="numbers">
          <li><strong><?= count($RECIPES) ?></strong><span>Recipes to cook</span></li>
          <li><strong><?= count($CATEGORIES) ?></strong><span>Recipe categories</span></li>
          <li><strong><?= count(array_filter($RECIPES, fn($r) => $r['total'] <= 30)) ?></strong><span>Ready in 30 minutes or less</span></li>
          <li><strong>Free</strong><span>No sign up needed</span></li>
        </ul>
      </div>
    </section>

    <section class="section section-tight">
      <div class="container cta-card">
        <div>
          <h2>Ready to start cooking?</h2>
          <p>Pick a recipe, put on some music and let's make something delicious together.</p>
        </div>
        <div class="cta-actions">
          <a class="btn btn-light" href="<?= url('recipes/') ?>">Browse recipes <?= icon('arrow') ?></a>
          <a class="btn btn-outline-light" href="<?= url('contact/') ?>">Say hello</a>
        </div>
      </div>
    </section>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
