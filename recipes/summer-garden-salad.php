<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Summer Garden Salad with Lemon Dressing Recipe | Maria's Kitchen</title>
  <meta name="description" content="Crisp leaves, juicy tomatoes and crunchy seeds with a zingy lemon and honey dressing. Ready in 15 min, serves 4.">
  <link rel="canonical" href="<?= abs_url('recipes/summer-garden-salad/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/summer-garden-salad/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Summer Garden Salad with Lemon Dressing Recipe | Maria's Kitchen">
  <meta property="og:description" content="Crisp leaves, juicy tomatoes and crunchy seeds with a zingy lemon and honey dressing. Ready in 15 min, serves 4.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Salads & Bowls",
        "item": "<?= abs_url('recipes/?category=salads') ?>"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "name": "Summer Garden Salad with Lemon Dressing"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Summer Garden Salad with Lemon Dressing",
    "image": [
      "https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Crisp leaves, juicy tomatoes and crunchy seeds with a zingy lemon and honey dressing.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT15M",
    "cookTime": "PT0M",
    "totalTime": "PT15M",
    "recipeYield": "4 servings",
    "recipeCategory": "Salads & Bowls",
    "keywords": "vegetarian, no cook, gluten free",
    "recipeIngredient": [
      "150 g mixed salad leaves",
      "250 g cherry tomatoes, halved",
      "1 cucumber sliced",
      "1 yellow pepper thinly sliced",
      "½ red onion very thinly sliced",
      "3 tbsp toasted pumpkin seeds",
      "4 tbsp extra virgin olive oil",
      "2 tbsp fresh lemon juice",
      "1 tsp honey",
      "1 tsp Dijon mustard",
      "Salt and black pepper"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Put the sliced red onion in a small bowl of cold water for 10 minutes to soften its bite, then drain."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Shake the olive oil, lemon juice, honey, mustard, salt and pepper together in a jar until emulsified."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Add the leaves, tomatoes, cucumber, pepper and onion to a large bowl."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Just before serving, pour over the dressing and toss gently with your hands."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Scatter with the pumpkin seeds and serve straight away."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "210 calories",
      "proteinContent": "4 g",
      "carbohydrateContent": "12 g",
      "fatContent": "17 g",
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Salads & Bowls', 'recipes/?category=salads'], ['Summer Garden Salad with Lemon Dressing']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=salads') ?>">Salads & Bowls</a>
              <h1>Summer Garden Salad with Lemon Dressing</h1>
              <p class="lead">Crisp leaves, juicy tomatoes and crunchy seeds with a zingy lemon and honey dressing.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">15 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">15 min</span></li>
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
              <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=1000&h=800&q=70" alt="A fresh green salad with colourful vegetables in a white bowl" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>A salad that tastes like a sunny afternoon. The dressing is the star, bright with lemon and softened with a little honey and Dijon. Toss everything just before serving to keep the leaves crisp.</p>
        <ul class="tag-list" aria-label="Tags"><li>vegetarian</li><li>no cook</li><li>gluten free</li></ul>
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
          
          <ul class="ingredients"><li class="ing-group">For the salad</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="150" data-one="g" data-many="g">150 g</strong> mixed salad leaves</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="250" data-one="g" data-many="g">250 g</strong> cherry tomatoes, halved</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="cucumber" data-many="cucumbers">1 cucumber</strong>, sliced</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="yellow pepper" data-many="yellow peppers">1 yellow pepper</strong>, thinly sliced</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="red onion" data-many="red onions">½ red onion</strong>, very thinly sliced</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="tbsp" data-many="tbsp">3 tbsp</strong> toasted pumpkin seeds</span></label></li><li class="ing-group">For the dressing</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="4" data-one="tbsp" data-many="tbsp">4 tbsp</strong> extra virgin olive oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tbsp" data-many="tbsp">2 tbsp</strong> fresh lemon juice</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> honey</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> Dijon mustard</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Salt and black pepper</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Put the sliced red onion in a small bowl of cold water for 10 minutes to soften its bite, then drain.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Shake the olive oil, lemon juice, honey, mustard, salt and pepper together in a jar until emulsified.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Add the leaves, tomatoes, cucumber, pepper and onion to a large bowl.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Just before serving, pour over the dressing and toss gently with your hands.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Scatter with the pumpkin seeds and serve straight away.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>Add grilled halloumi or a tin of tuna to turn this into a full meal.</li><li>The dressing keeps in the fridge for a week. Shake it again before using.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>210</dd></div>
              <div><dt>Protein</dt><dd>4 g</dd></div>
              <div><dt>Carbs</dt><dd>12 g</dd></div>
              <div><dt>Fat</dt><dd>17 g</dd></div>
              <div><dt>Fibre</dt><dd>3 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('summer-garden-salad'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
