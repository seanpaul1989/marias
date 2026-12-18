<?php
require __DIR__ . '/includes/init.php';
$page = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Disclaimer: Nutrition, Allergies and Advertising | Maria's Kitchen</title>
  <meta name="description" content="Maria's Kitchen disclaimer covering nutrition estimates, allergens, food safety and our advertising disclosure.">
  <link rel="canonical" href="<?= abs_url('disclaimer/') ?>">
  <meta property="og:url" content="<?= abs_url('disclaimer/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Disclaimer: Nutrition, Allergies and Advertising | Maria's Kitchen">
  <meta property="og:description" content="Maria's Kitchen disclaimer covering nutrition estimates, allergens, food safety and our advertising disclosure.">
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
        "name": "Disclaimer"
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
<body class="page-legal">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <section class="page-head">
      <div class="container">
        <?= breadcrumb([['Disclaimer']]) ?>
        <p class="eyebrow">Legal</p>
        <h1>Disclaimer</h1>
        <p class="lead">Important notes on nutrition, allergies, food safety and advertising.</p>
      </div>
    </section>
    <section class="section section-first">
      <div class="container legal">
        <aside class="legal-toc" aria-label="On this page">
          <p class="legal-toc-title">On this page</p>
          <ol><li><a href="#s1">General information only</a></li><li><a href="#s2">Nutrition information</a></li><li><a href="#s3">Allergies</a></li><li><a href="#s4">Food safety</a></li><li><a href="#s5">Photos</a></li><li><a href="#s6">Advertising disclosure</a></li><li><a href="#s7">Contact</a></li></ol>
        </aside>
        <div class="legal-body prose">
          <p class="legal-updated">Last updated: 18 December 2026</p>
          <section id="s1" aria-labelledby="s1-h"><h2 id="s1-h">General information only</h2><p>The recipes and information on Maria's Kitchen are for general home cooking purposes. They are not medical, dietary or nutritional advice. If you have a medical condition or special dietary needs, please talk to a qualified professional.</p></section>
          <section id="s2" aria-labelledby="s2-h"><h2 id="s2-h">Nutrition information</h2><p>Nutrition values shown on recipe pages are estimates per serving, provided for general guidance only. Actual values vary with the brands, ingredient sizes and portion sizes you use, and with any changes you make to the recipe.</p></section>
          <section id="s3" aria-labelledby="s3-h"><h2 id="s3-h">Allergies</h2><p>Our recipes may contain common allergens such as eggs, milk, wheat (gluten), nuts, sesame and soy, and ingredients can be processed in facilities that handle allergens. Always read ingredient labels and make sure a recipe is safe for everyone you are cooking for.</p></section>
          <section id="s4" aria-labelledby="s4-h"><h2 id="s4-h">Food safety</h2><ul>
      <li>Cook poultry until it reaches 74°C (165°F) in the thickest part.</li>
      <li>Some recipes, such as carbonara, use eggs that are only lightly cooked. These are not recommended for pregnant women, young children, older adults or anyone with a weakened immune system.</li>
      <li>Store leftovers in the fridge within two hours of cooking and reheat them until piping hot.</li>
    </ul></section>
          <section id="s5" aria-labelledby="s5-h"><h2 id="s5-h">Photos</h2><p>Recipe photos are illustrative stock photography from <a href="https://unsplash.com" rel="noopener" target="_blank">Unsplash</a>. Your finished dish may look different.</p></section>
          <section id="s6" aria-labelledby="s6-h"><h2 id="s6-h">Advertising disclosure</h2><p>Maria's Kitchen is free to read and is supported by advertising, including ads served by Google. Advertisers do not pay for recipes, reviews or mentions, and ads do not influence what we publish. We do not currently use affiliate links. If that changes, affiliate links will be clearly disclosed on the page where they appear.</p></section>
          <section id="s7" aria-labelledby="s7-h"><h2 id="s7-h">Contact</h2><p>If you spot a mistake in a recipe, please let us know at <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a> so we can fix it.</p></section>
        </div>
      </div>
    </section>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
