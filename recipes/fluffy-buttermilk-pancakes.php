<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fluffy Buttermilk Pancakes Recipe | Maria's Kitchen</title>
  <meta name="description" content="Tall, tender pancakes with crisp golden edges. A perfect slow weekend breakfast. Ready in 25 min, serves 4.">
  <link rel="canonical" href="<?= abs_url('recipes/fluffy-buttermilk-pancakes/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/fluffy-buttermilk-pancakes/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Fluffy Buttermilk Pancakes Recipe | Maria's Kitchen">
  <meta property="og:description" content="Tall, tender pancakes with crisp golden edges. A perfect slow weekend breakfast. Ready in 25 min, serves 4.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Fluffy Buttermilk Pancakes"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Fluffy Buttermilk Pancakes",
    "image": [
      "https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Tall, tender pancakes with crisp golden edges. A perfect slow weekend breakfast.",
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
    "recipeCategory": "Breakfast",
    "keywords": "vegetarian, family favourite, weekend",
    "recipeIngredient": [
      "2 cups all purpose flour",
      "2 tbsp granulated sugar",
      "2 tsp baking powder",
      "½ tsp baking soda",
      "½ tsp fine salt",
      "2 cups buttermilk",
      "2 large eggs",
      "3 tbsp unsalted butter, melted, plus more for the pan",
      "1 tsp vanilla extract",
      "Maple syrup and fresh berries, to serve"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "In a large bowl, whisk together the flour, sugar, baking powder, baking soda and salt."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "In a second bowl, whisk the buttermilk, eggs, melted butter and vanilla until smooth."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Pour the wet ingredients into the dry ingredients and fold gently with a spatula until just combined. A few small lumps are perfect, so do not overmix."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Let the batter rest for 5 minutes while you heat a large skillet or griddle over medium heat. Brush it lightly with butter."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Pour about 1/4 cup of batter per pancake. Cook until bubbles appear on the surface and the edges look set, about 2 minutes."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Flip and cook for 1 to 2 minutes more, until golden and cooked through. Serve warm with maple syrup and berries."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "410 calories",
      "proteinContent": "12 g",
      "carbohydrateContent": "58 g",
      "fatContent": "14 g",
      "fiberContent": "2 g"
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Breakfast', 'recipes/?category=breakfast'], ['Fluffy Buttermilk Pancakes']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=breakfast') ?>">Breakfast</a>
              <h1>Fluffy Buttermilk Pancakes</h1>
              <p class="lead">Tall, tender pancakes with crisp golden edges. A perfect slow weekend breakfast.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">10 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">15 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">25 min</span></li>
                <li><span class="fact-label">Serves</span><span class="fact-value">4</span></li>
                <li><span class="fact-label">Level</span><span class="fact-value">Easy</span></li>
              </ul>
              <div class="recipe-actions">
                <a class="btn btn-primary" href="#recipe-card">Jump to recipe <?= icon('arrow', 'icon-down') ?></a>
                <button type="button" class="btn btn-outline js-print"><?= icon('printer') ?> Print</button>
                <button type="button" class="btn btn-outline js-share"><?= icon('link') ?> <span>Copy link</span></button>
              </div>
            </div>
            <div class="recipe-hero-media">
              <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=1000&h=800&q=70" alt="A tall stack of golden buttermilk pancakes topped with berries and maple syrup" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>These are the pancakes that get everyone out of bed. Buttermilk gives them a gentle tang and a pillowy crumb, and a short rest lets the batter puff up beautifully on the griddle. Keep the first batch warm in a low oven while you cook the rest.</p>
        <ul class="tag-list" aria-label="Tags"><li>vegetarian</li><li>family favourite</li><li>weekend</li></ul>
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
          <p class="panel-note">Makes about 12 pancakes.</p>
          <ul class="ingredients"><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="cup" data-many="cups">2 cups</strong> all purpose flour</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tbsp" data-many="tbsp">2 tbsp</strong> granulated sugar</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tsp" data-many="tsp">2 tsp</strong> baking powder</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="tsp" data-many="tsp">½ tsp</strong> baking soda</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="tsp" data-many="tsp">½ tsp</strong> fine salt</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="cup" data-many="cups">2 cups</strong> buttermilk</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="large egg" data-many="large eggs">2 large eggs</strong></span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="tbsp" data-many="tbsp">3 tbsp</strong> unsalted butter, melted, plus more for the pan</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> vanilla extract</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Maple syrup and fresh berries, to serve</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>In a large bowl, whisk together the flour, sugar, baking powder, baking soda and salt.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>In a second bowl, whisk the buttermilk, eggs, melted butter and vanilla until smooth.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Pour the wet ingredients into the dry ingredients and fold gently with a spatula until just combined. A few small lumps are perfect, so do not overmix.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Let the batter rest for 5 minutes while you heat a large skillet or griddle over medium heat. Brush it lightly with butter.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Pour about 1/4 cup of batter per pancake. Cook until bubbles appear on the surface and the edges look set, about 2 minutes.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Flip and cook for 1 to 2 minutes more, until golden and cooked through. Serve warm with maple syrup and berries.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>No buttermilk? Stir 1 tablespoon of lemon juice into 1 cup of milk and let it stand for 5 minutes.</li><li>Keep cooked pancakes on a rack in a 90°C (200°F) oven so they stay warm without going soggy.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>410</dd></div>
              <div><dt>Protein</dt><dd>12 g</dd></div>
              <div><dt>Carbs</dt><dd>58 g</dd></div>
              <div><dt>Fat</dt><dd>14 g</dd></div>
              <div><dt>Fibre</dt><dd>2 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('fluffy-buttermilk-pancakes'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
