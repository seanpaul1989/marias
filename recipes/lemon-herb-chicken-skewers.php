<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Grilled Lemon Herb Chicken Skewers Recipe | Maria's Kitchen</title>
  <meta name="description" content="Juicy chicken marinated in lemon, garlic and oregano, charred on the grill. A summer barbecue favourite. Ready in 1 hr 27 min, serves 4.">
  <link rel="canonical" href="<?= abs_url('recipes/lemon-herb-chicken-skewers/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/lemon-herb-chicken-skewers/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Grilled Lemon Herb Chicken Skewers Recipe | Maria's Kitchen">
  <meta property="og:description" content="Juicy chicken marinated in lemon, garlic and oregano, charred on the grill. A summer barbecue favourite. Ready in 1 hr 27 min, serves 4.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Grilled Lemon Herb Chicken Skewers"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Grilled Lemon Herb Chicken Skewers",
    "image": [
      "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Juicy chicken marinated in lemon, garlic and oregano, charred on the grill. A summer barbecue favourite.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT15M",
    "cookTime": "PT12M",
    "totalTime": "PT1H27M",
    "recipeYield": "4 servings",
    "recipeCategory": "Main Dishes",
    "keywords": "high protein, barbecue, gluten free",
    "recipeIngredient": [
      "800 g boneless chicken thighs, cut into chunks",
      "½ cup plain Greek yogurt",
      "1 lemon zested and juiced",
      "3 cloves garlic, grated",
      "2 tsp dried oregano",
      "1 tsp smoked paprika",
      "2 tbsp olive oil",
      "1 tsp salt",
      "Fresh parsley and lemon wedges, to serve"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "In a bowl, mix the yogurt, lemon zest and juice, garlic, oregano, paprika, olive oil and salt."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Add the chicken and stir to coat. Cover and marinate in the fridge for at least 1 hour, or overnight."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "If using wooden skewers, soak them in water for 30 minutes so they do not burn."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Thread the chicken onto the skewers, leaving a little space between pieces."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Grill over medium high heat for 10 to 12 minutes, turning every few minutes, until charred and cooked through."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Rest for 5 minutes, then scatter with parsley and serve with lemon wedges."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "380 calories",
      "proteinContent": "42 g",
      "carbohydrateContent": "5 g",
      "fatContent": "21 g",
      "fiberContent": "1 g"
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Main Dishes', 'recipes/?category=mains'], ['Grilled Lemon Herb Chicken Skewers']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=mains') ?>">Main Dishes</a>
              <h1>Grilled Lemon Herb Chicken Skewers</h1>
              <p class="lead">Juicy chicken marinated in lemon, garlic and oregano, charred on the grill. A summer barbecue favourite.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">15 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">12 min</span></li><li><span class="fact-label">Marinate</span><span class="fact-value">1 hr</span></li><li><span class="fact-label">Total</span><span class="fact-value">1 hr 27 min</span></li>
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
              <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1000&h=800&q=70" alt="Chicken skewers sizzling on a barbecue grill" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>Thigh meat stays juicy on the grill, and a quick yogurt marinade makes it wonderfully tender. Serve these with warm flatbreads, a crisp salad and plenty of garlic sauce.</p>
        <ul class="tag-list" aria-label="Tags"><li>high protein</li><li>barbecue</li><li>gluten free</li></ul>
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
          
          <ul class="ingredients"><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="800" data-one="g" data-many="g">800 g</strong> boneless chicken thighs, cut into chunks</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="cup" data-many="cups">½ cup</strong> plain Greek yogurt</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="lemon" data-many="lemons">1 lemon</strong>, zested and juiced</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="clove" data-many="cloves">3 cloves</strong> garlic, grated</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tsp" data-many="tsp">2 tsp</strong> dried oregano</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> smoked paprika</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tbsp" data-many="tbsp">2 tbsp</strong> olive oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> salt</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Fresh parsley and lemon wedges, to serve</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>In a bowl, mix the yogurt, lemon zest and juice, garlic, oregano, paprika, olive oil and salt.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Add the chicken and stir to coat. Cover and marinate in the fridge for at least 1 hour, or overnight.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>If using wooden skewers, soak them in water for 30 minutes so they do not burn.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Thread the chicken onto the skewers, leaving a little space between pieces.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Grill over medium high heat for 10 to 12 minutes, turning every few minutes, until charred and cooked through.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Rest for 5 minutes, then scatter with parsley and serve with lemon wedges.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>No grill? Cook under a hot oven grill for 12 to 15 minutes, turning halfway.</li><li>Chicken is done when it reaches 74°C (165°F) in the thickest piece.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>380</dd></div>
              <div><dt>Protein</dt><dd>42 g</dd></div>
              <div><dt>Carbs</dt><dd>5 g</dd></div>
              <div><dt>Fat</dt><dd>21 g</dd></div>
              <div><dt>Fibre</dt><dd>1 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('lemon-herb-chicken-skewers'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
