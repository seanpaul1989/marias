<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Classic Spaghetti Carbonara Recipe | Maria's Kitchen</title>
  <meta name="description" content="Silky egg and Pecorino sauce, crispy guanciale and lots of black pepper. No cream needed. Ready in 25 min, serves 4.">
  <link rel="canonical" href="<?= abs_url('recipes/classic-spaghetti-carbonara/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/classic-spaghetti-carbonara/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Classic Spaghetti Carbonara Recipe | Maria's Kitchen">
  <meta property="og:description" content="Silky egg and Pecorino sauce, crispy guanciale and lots of black pepper. No cream needed. Ready in 25 min, serves 4.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1612874742237-6526221588e3?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Recipes",
        "item": "<?= abs_url('recipes/') ?>"
      },
      {
        "@type": "ListItem",
        "position": 3,
        "name": "Pasta",
        "item": "<?= abs_url('recipes/?category=pasta') ?>"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "name": "Classic Spaghetti Carbonara"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Classic Spaghetti Carbonara",
    "image": [
      "https://images.unsplash.com/photo-1612874742237-6526221588e3?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1612874742237-6526221588e3?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Silky egg and Pecorino sauce, crispy guanciale and lots of black pepper. No cream needed.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT10M",
    "cookTime": "PT15M",
    "totalTime": "PT25M",
    "recipeYield": "4 servings",
    "recipeCategory": "Pasta",
    "keywords": "italian, quick, classic",
    "recipeIngredient": [
      "400 g spaghetti",
      "150 g guanciale or pancetta, cut into small strips",
      "3 large egg yolks",
      "1 whole egg",
      "60 g Pecorino Romano, finely grated, plus extra to serve",
      "1 tsp freshly cracked black pepper",
      "Salt"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Bring a large pot of water to the boil and salt it lightly. Pecorino is salty, so go easy."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "In a bowl, whisk the egg yolks, whole egg, Pecorino and black pepper into a thick paste."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Cook the guanciale in a large cold pan over medium heat for 6 to 8 minutes, until crisp and the fat has melted. Turn off the heat."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Cook the spaghetti until al dente. Save a cup of the pasta water, then drain."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Add the spaghetti to the pan with the guanciale and toss to coat in the fat. Let it cool for 30 seconds."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Pour in the egg mixture with a splash of pasta water and toss quickly and constantly until a glossy, creamy sauce forms. Add more water if needed and serve at once with extra Pecorino and pepper."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "610 calories",
      "proteinContent": "26 g",
      "carbohydrateContent": "75 g",
      "fatContent": "22 g",
      "fiberContent": "3 g"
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
<body class="page-recipe">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <article class="recipe" itemscope>
      <header class="recipe-hero">
        <div class="container">
          <?= breadcrumb([['Recipes', 'recipes/'], ['Pasta', 'recipes/?category=pasta'], ['Classic Spaghetti Carbonara']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=pasta') ?>">Pasta</a>
              <h1>Classic Spaghetti Carbonara</h1>
              <p class="lead">Silky egg and Pecorino sauce, crispy guanciale and lots of black pepper. No cream needed.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">10 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">15 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">25 min</span></li>
                <li><span class="fact-label">Serves</span><span class="fact-value">4</span></li>
                <li><span class="fact-label">Level</span><span class="fact-value">Medium</span></li>
              </ul>
              <div class="recipe-actions">
                <a class="btn btn-primary" href="#recipe-card">Jump to recipe <?= icon('arrow', 'icon-down') ?></a>
                <button type="button" class="btn btn-outline js-print"><?= icon('printer') ?> Print</button>
                <button type="button" class="btn btn-outline js-share"><?= icon('link') ?> <span>Copy link</span></button>
              </div>
            </div>
            <div class="recipe-hero-media">
              <img src="https://images.unsplash.com/photo-1612874742237-6526221588e3?auto=format&fit=crop&w=1000&h=800&q=70" alt="Creamy spaghetti carbonara with crispy pancetta and black pepper" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>Real carbonara has no cream at all. The silky sauce comes from eggs and cheese emulsified with hot pasta water, off the heat so the eggs never scramble. Once you learn the rhythm, it takes just fifteen minutes.</p>
        <ul class="tag-list" aria-label="Tags"><li>italian</li><li>quick</li><li>classic</li></ul>
      </div>

      <section class="container recipe-body" id="recipe-card" aria-label="Recipe">
        <aside class="ingredients-panel" aria-labelledby="ing-title">
          <div class="panel-head">
            <h2 id="ing-title">Ingredients</h2>
            <div class="servings" data-base="4">
              <button type="button" class="servings-btn" data-step="-1" aria-label="Fewer servings"><?= icon('minus') ?></button>
              <output class="servings-value" aria-live="polite"><strong>4</strong> <span>servings</span></output>
              <button type="button" class="servings-btn" data-step="1" aria-label="More servings"><?= icon('plus') ?></button>
            </div>
          </div>
          
          <ul class="ingredients"><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="400" data-one="g" data-many="g">400 g</strong> spaghetti</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="150" data-one="g" data-many="g">150 g</strong> guanciale or pancetta, cut into small strips</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="large egg yolk" data-many="large egg yolks">3 large egg yolks</strong></span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="whole egg" data-many="whole eggs">1 whole egg</strong></span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="60" data-one="g" data-many="g">60 g</strong> Pecorino Romano, finely grated, plus extra to serve</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> freshly cracked black pepper</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Salt</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Bring a large pot of water to the boil and salt it lightly. Pecorino is salty, so go easy.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>In a bowl, whisk the egg yolks, whole egg, Pecorino and black pepper into a thick paste.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Cook the guanciale in a large cold pan over medium heat for 6 to 8 minutes, until crisp and the fat has melted. Turn off the heat.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Cook the spaghetti until al dente. Save a cup of the pasta water, then drain.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Add the spaghetti to the pan with the guanciale and toss to coat in the fat. Let it cool for 30 seconds.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Pour in the egg mixture with a splash of pasta water and toss quickly and constantly until a glossy, creamy sauce forms. Add more water if needed and serve at once with extra Pecorino and pepper.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>If the sauce starts to look grainy, the pan is too hot. Add a splash of pasta water and keep tossing off the heat.</li><li>Use freshly cracked pepper. It is one of the main flavours of the dish.</li><li>The eggs are only gently cooked by the heat of the pasta, so this dish is not recommended for pregnant women, young children or anyone with a weakened immune system.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>610</dd></div>
              <div><dt>Protein</dt><dd>26 g</dd></div>
              <div><dt>Carbs</dt><dd>75 g</dd></div>
              <div><dt>Fat</dt><dd>22 g</dd></div>
              <div><dt>Fibre</dt><dd>3 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('classic-spaghetti-carbonara'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
