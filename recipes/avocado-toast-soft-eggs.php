<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Avocado Toast with Soft Eggs Recipe | Maria's Kitchen</title>
  <meta name="description" content="Creamy smashed avocado, jammy eggs and chilli flakes on crisp sourdough. Ready in fifteen minutes. Ready in 13 min, serves 2.">
  <link rel="canonical" href="<?= abs_url('recipes/avocado-toast-soft-eggs/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/avocado-toast-soft-eggs/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Avocado Toast with Soft Eggs Recipe | Maria's Kitchen">
  <meta property="og:description" content="Creamy smashed avocado, jammy eggs and chilli flakes on crisp sourdough. Ready in fifteen minutes. Ready in 13 min, serves 2.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Breakfast",
        "item": "<?= abs_url('recipes/?category=breakfast') ?>"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "name": "Avocado Toast with Soft Eggs"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Avocado Toast with Soft Eggs",
    "image": [
      "https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Creamy smashed avocado, jammy eggs and chilli flakes on crisp sourdough. Ready in fifteen minutes.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT5M",
    "cookTime": "PT8M",
    "totalTime": "PT13M",
    "recipeYield": "2 servings",
    "recipeCategory": "Breakfast",
    "keywords": "vegetarian, quick, high protein",
    "recipeIngredient": [
      "2 large eggs",
      "2 slices thick sourdough bread",
      "1 ripe avocado",
      "1 tsp fresh lemon juice",
      "1 tbsp extra virgin olive oil",
      "Flaky sea salt and black pepper",
      "Chilli flakes and fresh herbs, to finish"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Bring a small pan of water to a gentle boil. Lower in the eggs and cook for 6 and a half minutes, then move them to a bowl of cold water."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Meanwhile, toast the sourdough until deeply golden and drizzle with olive oil."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Halve the avocado, scoop the flesh into a bowl and mash roughly with the lemon juice, a pinch of salt and some pepper."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Peel the eggs carefully under the cold water."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Spread the avocado over the toast, top each slice with a halved egg and finish with flaky salt, chilli flakes and herbs."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "360 calories",
      "proteinContent": "13 g",
      "carbohydrateContent": "28 g",
      "fatContent": "23 g",
      "fiberContent": "8 g"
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Breakfast', 'recipes/?category=breakfast'], ['Avocado Toast with Soft Eggs']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=breakfast') ?>">Breakfast</a>
              <h1>Avocado Toast with Soft Eggs</h1>
              <p class="lead">Creamy smashed avocado, jammy eggs and chilli flakes on crisp sourdough. Ready in fifteen minutes.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">5 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">8 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">13 min</span></li>
                <li><span class="fact-label">Serves</span><span class="fact-value">2</span></li>
                <li><span class="fact-label">Level</span><span class="fact-value">Easy</span></li>
              </ul>
              <div class="recipe-actions">
                <a class="btn btn-primary" href="#recipe-card">Jump to recipe <?= icon('arrow', 'icon-down') ?></a>
                <button type="button" class="btn btn-outline js-print"><?= icon('printer') ?> Print</button>
                <button type="button" class="btn btn-outline js-share"><?= icon('link') ?> <span>Copy link</span></button>
              </div>
            </div>
            <div class="recipe-hero-media">
              <img src="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1000&h=800&q=70" alt="Soft boiled eggs, sliced avocado and fresh greens on a dark plate" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>A breakfast that feels special but asks almost nothing of you. The secret is a squeeze of lemon and a good pinch of flaky salt in the avocado, plus eggs cooked for exactly six and a half minutes so the yolks stay soft and golden.</p>
        <ul class="tag-list" aria-label="Tags"><li>vegetarian</li><li>quick</li><li>high protein</li></ul>
      </div>

      <section class="container recipe-body" id="recipe-card" aria-label="Recipe">
        <aside class="ingredients-panel" aria-labelledby="ing-title">
          <div class="panel-head">
            <h2 id="ing-title">Ingredients</h2>
            <div class="servings" data-base="2">
              <button type="button" class="servings-btn" data-step="-1" aria-label="Fewer servings"><?= icon('minus') ?></button>
              <output class="servings-value" aria-live="polite"><strong>2</strong> <span>servings</span></output>
              <button type="button" class="servings-btn" data-step="1" aria-label="More servings"><?= icon('plus') ?></button>
            </div>
          </div>
          
          <ul class="ingredients"><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="large egg" data-many="large eggs">2 large eggs</strong></span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="slice" data-many="slices">2 slices</strong> thick sourdough bread</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="ripe avocado" data-many="ripe avocados">1 ripe avocado</strong></span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> fresh lemon juice</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tbsp" data-many="tbsp">1 tbsp</strong> extra virgin olive oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Flaky sea salt and black pepper</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Chilli flakes and fresh herbs, to finish</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Bring a small pan of water to a gentle boil. Lower in the eggs and cook for 6 and a half minutes, then move them to a bowl of cold water.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Meanwhile, toast the sourdough until deeply golden and drizzle with olive oil.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Halve the avocado, scoop the flesh into a bowl and mash roughly with the lemon juice, a pinch of salt and some pepper.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Peel the eggs carefully under the cold water.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Spread the avocado over the toast, top each slice with a halved egg and finish with flaky salt, chilli flakes and herbs.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>Eggs straight from the fridge need the full 6 and a half minutes. Room temperature eggs need about 6.</li><li>Add crumbled feta or a few cherry tomatoes for an easy upgrade.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>360</dd></div>
              <div><dt>Protein</dt><dd>13 g</dd></div>
              <div><dt>Carbs</dt><dd>28 g</dd></div>
              <div><dt>Fat</dt><dd>23 g</dd></div>
              <div><dt>Fibre</dt><dd>8 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('avocado-toast-soft-eggs'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
