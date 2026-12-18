<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pan Seared Garlic Butter Steak Recipe | Maria's Kitchen</title>
  <meta name="description" content="A steakhouse quality crust, basted in foaming garlic and thyme butter. Date night, sorted. Ready in 20 min, serves 2.">
  <link rel="canonical" href="<?= abs_url('recipes/garlic-butter-steak/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/garlic-butter-steak/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Pan Seared Garlic Butter Steak Recipe | Maria's Kitchen">
  <meta property="og:description" content="A steakhouse quality crust, basted in foaming garlic and thyme butter. Date night, sorted. Ready in 20 min, serves 2.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Main Dishes",
        "item": "<?= abs_url('recipes/?category=mains') ?>"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "name": "Pan Seared Garlic Butter Steak"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Pan Seared Garlic Butter Steak",
    "image": [
      "https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "A steakhouse quality crust, basted in foaming garlic and thyme butter. Date night, sorted.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT5M",
    "cookTime": "PT15M",
    "totalTime": "PT20M",
    "recipeYield": "2 servings",
    "recipeCategory": "Main Dishes",
    "keywords": "high protein, gluten free, date night",
    "recipeIngredient": [
      "2 ribeye steaks about 3 cm thick",
      "1 tbsp neutral high heat oil",
      "40 g unsalted butter",
      "4 cloves garlic, lightly crushed",
      "4 sprigs fresh thyme or rosemary",
      "Coarse salt and black pepper"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Take the steaks out of the fridge 30 minutes before cooking. Pat them very dry and season generously with salt and pepper."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Heat a heavy cast iron pan over high heat until it just begins to smoke, then add the oil."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Lay in the steaks and leave them alone for 3 minutes, until a deep brown crust forms. Flip and cook 2 minutes more."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Lower the heat to medium. Add the butter, garlic and herbs. Tilt the pan and spoon the foaming butter over the steaks for 1 to 2 minutes."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Check the temperature: 52°C (125°F) for medium rare. Transfer to a board and rest for 8 minutes."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Slice against the grain and spoon the garlic butter over the top before serving."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "720 calories",
      "proteinContent": "52 g",
      "carbohydrateContent": "1 g",
      "fatContent": "56 g",
      "fiberContent": "0 g"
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Main Dishes', 'recipes/?category=mains'], ['Pan Seared Garlic Butter Steak']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=mains') ?>">Main Dishes</a>
              <h1>Pan Seared Garlic Butter Steak</h1>
              <p class="lead">A steakhouse quality crust, basted in foaming garlic and thyme butter. Date night, sorted.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">5 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">15 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">20 min</span></li>
                <li><span class="fact-label">Serves</span><span class="fact-value">2</span></li>
                <li><span class="fact-label">Level</span><span class="fact-value">Medium</span></li>
              </ul>
              <div class="recipe-actions">
                <a class="btn btn-primary" href="#recipe-card">Jump to recipe <?= icon('arrow', 'icon-down') ?></a>
                <button type="button" class="btn btn-outline js-print"><?= icon('printer') ?> Print</button>
                <button type="button" class="btn btn-outline js-share"><?= icon('link') ?> <span>Copy link</span></button>
              </div>
            </div>
            <div class="recipe-hero-media">
              <img src="https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&fit=crop&w=1000&h=800&q=70" alt="Sliced seared steak served with crispy fries and herbs" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>The keys to a great steak are a properly hot pan, a dry surface and patience. Once the crust forms, a generous knob of butter with garlic and thyme turns it into something truly special.</p>
        <ul class="tag-list" aria-label="Tags"><li>high protein</li><li>gluten free</li><li>date night</li></ul>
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
          
          <ul class="ingredients"><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="ribeye steak" data-many="ribeye steaks">2 ribeye steaks</strong>, about 3 cm thick</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tbsp" data-many="tbsp">1 tbsp</strong> neutral high heat oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="40" data-one="g" data-many="g">40 g</strong> unsalted butter</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="4" data-one="clove" data-many="cloves">4 cloves</strong> garlic, lightly crushed</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="4" data-one="sprig" data-many="sprigs">4 sprigs</strong> fresh thyme or rosemary</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Coarse salt and black pepper</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Take the steaks out of the fridge 30 minutes before cooking. Pat them very dry and season generously with salt and pepper.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Heat a heavy cast iron pan over high heat until it just begins to smoke, then add the oil.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Lay in the steaks and leave them alone for 3 minutes, until a deep brown crust forms. Flip and cook 2 minutes more.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Lower the heat to medium. Add the butter, garlic and herbs. Tilt the pan and spoon the foaming butter over the steaks for 1 to 2 minutes.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Check the temperature: 52°C (125°F) for medium rare. Transfer to a board and rest for 8 minutes.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Slice against the grain and spoon the garlic butter over the top before serving.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>Resting is not optional. It lets the juices settle so they stay in the steak, not on the board.</li><li>Sirloin or strip steak work well too. Reduce the time slightly for thinner cuts.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>720</dd></div>
              <div><dt>Protein</dt><dd>52 g</dd></div>
              <div><dt>Carbs</dt><dd>1 g</dd></div>
              <div><dt>Fat</dt><dd>56 g</dd></div>
              <div><dt>Fibre</dt><dd>0 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('garlic-butter-steak'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
