<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Farfalle with Blistered Cherry Tomatoes Recipe | Maria's Kitchen</title>
  <meta name="description" content="Sweet cherry tomatoes cooked down with garlic and good olive oil until they burst into a sauce. Ready in 25 minutes. Ready in 25 min, serves 4.">
  <link rel="canonical" href="<?= abs_url('recipes/farfalle-al-pomodoro/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/farfalle-al-pomodoro/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Farfalle with Blistered Cherry Tomatoes Recipe | Maria's Kitchen">
  <meta property="og:description" content="Sweet cherry tomatoes cooked down with garlic and good olive oil until they burst into a sauce. Ready in 25 minutes. Ready in 25 min, serves 4.">
  <meta property="og:type" content="article">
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
        "name": "Farfalle with Blistered Cherry Tomatoes"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Farfalle with Blistered Cherry Tomatoes",
    "image": [
      "https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Sweet cherry tomatoes cooked down with garlic and good olive oil until they burst into a sauce. Ready in 25 minutes.",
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
    "keywords": "vegetarian, italian, weeknight",
    "recipeIngredient": [
      "400 g farfalle pasta",
      "500 g cherry tomatoes",
      "5 tbsp extra virgin olive oil",
      "3 cloves garlic, thinly sliced",
      "¼ tsp chilli flakes",
      "1 handful fresh basil leaves",
      "30 g Parmesan, finely grated",
      "Salt and black pepper"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Bring a large pot of well salted water to the boil and cook the farfalle until 1 minute short of al dente. Save a cup of the pasta water."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Meanwhile, warm the olive oil in a wide pan over medium high heat. Add the whole cherry tomatoes and a pinch of salt."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Cook for 6 to 8 minutes, shaking the pan now and then, until the tomatoes blister and start to burst. Press some of them gently with a spoon to release their juices."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Lower the heat, add the garlic and chilli flakes and cook for 1 minute, until fragrant but not browned."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Add the drained farfalle and a splash of pasta water. Toss over the heat for 1 to 2 minutes, until the sauce turns glossy and coats the pasta."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Tear in the basil, season with pepper and serve with Parmesan and a final drizzle of olive oil."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "520 calories",
      "proteinContent": "16 g",
      "carbohydrateContent": "78 g",
      "fatContent": "17 g",
      "fiberContent": "5 g"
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Pasta', 'recipes/?category=pasta'], ['Farfalle with Blistered Cherry Tomatoes']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=pasta') ?>">Pasta</a>
              <h1>Farfalle with Blistered Cherry Tomatoes</h1>
              <p class="lead">Sweet cherry tomatoes cooked down with garlic and good olive oil until they burst into a sauce. Ready in 25 minutes.</p>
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
              <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=1000&h=800&q=70" alt="Bow tie pasta tossed with cherry tomatoes and fresh basil leaves" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>This is a simple Italian style summer pasta. The cherry tomatoes blister and burst in the hot pan, turning into a light, sweet sauce with almost no effort. Finishing the pasta in the pan with a splash of its cooking water makes everything glossy.</p>
        <ul class="tag-list" aria-label="Tags"><li>vegetarian</li><li>italian</li><li>weeknight</li></ul>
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
          
          <ul class="ingredients"><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="400" data-one="g" data-many="g">400 g</strong> farfalle pasta</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="500" data-one="g" data-many="g">500 g</strong> cherry tomatoes</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="5" data-one="tbsp" data-many="tbsp">5 tbsp</strong> extra virgin olive oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="clove" data-many="cloves">3 cloves</strong> garlic, thinly sliced</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.25" data-one="tsp" data-many="tsp">¼ tsp</strong> chilli flakes</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="handful" data-many="handfuls">1 handful</strong> fresh basil leaves</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="30" data-one="g" data-many="g">30 g</strong> Parmesan, finely grated</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Salt and black pepper</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Bring a large pot of well salted water to the boil and cook the farfalle until 1 minute short of al dente. Save a cup of the pasta water.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Meanwhile, warm the olive oil in a wide pan over medium high heat. Add the whole cherry tomatoes and a pinch of salt.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Cook for 6 to 8 minutes, shaking the pan now and then, until the tomatoes blister and start to burst. Press some of them gently with a spoon to release their juices.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Lower the heat, add the garlic and chilli flakes and cook for 1 minute, until fragrant but not browned.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Add the drained farfalle and a splash of pasta water. Toss over the heat for 1 to 2 minutes, until the sauce turns glossy and coats the pasta.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Tear in the basil, season with pepper and serve with Parmesan and a final drizzle of olive oil.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>Use the ripest, sweetest cherry tomatoes you can find. A mix of red and yellow looks beautiful.</li><li>The starchy pasta water is what makes the sauce silky, so never skip it.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>520</dd></div>
              <div><dt>Protein</dt><dd>16 g</dd></div>
              <div><dt>Carbs</dt><dd>78 g</dd></div>
              <div><dt>Fat</dt><dd>17 g</dd></div>
              <div><dt>Fibre</dt><dd>5 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('farfalle-al-pomodoro'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
