<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rainbow Buddha Bowl Recipe | Maria's Kitchen</title>
  <meta name="description" content="Roasted sweet potato, crispy chickpeas, crunchy veg and a creamy tahini dressing. Lunch that keeps you going. Ready in 45 min, serves 2.">
  <link rel="canonical" href="<?= abs_url('recipes/rainbow-buddha-bowl/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/rainbow-buddha-bowl/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Rainbow Buddha Bowl Recipe | Maria's Kitchen">
  <meta property="og:description" content="Roasted sweet potato, crispy chickpeas, crunchy veg and a creamy tahini dressing. Lunch that keeps you going. Ready in 45 min, serves 2.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Rainbow Buddha Bowl"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Rainbow Buddha Bowl",
    "image": [
      "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Roasted sweet potato, crispy chickpeas, crunchy veg and a creamy tahini dressing. Lunch that keeps you going.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT20M",
    "cookTime": "PT25M",
    "totalTime": "PT45M",
    "recipeYield": "2 servings",
    "recipeCategory": "Salads & Bowls",
    "keywords": "vegan, meal prep, gluten free",
    "recipeIngredient": [
      "1 large sweet potato cubed",
      "400 g canned chickpeas, drained and dried",
      "2 tbsp olive oil",
      "1 tsp smoked paprika",
      "1 cup cooked quinoa",
      "2 handfuls baby spinach",
      "1 carrot grated",
      "½ cucumber sliced",
      "1 avocado sliced",
      "3 tbsp tahini",
      "2 tbsp lemon juice",
      "1 tsp maple syrup",
      "3 tbsp warm water"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Heat the oven to 200°C (400°F). Toss the sweet potato and chickpeas with olive oil, paprika and a pinch of salt."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Spread on a lined tray and roast for 25 minutes, shaking halfway, until the sweet potato is tender and the chickpeas are crisp."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Whisk the tahini, lemon juice, maple syrup and warm water until smooth and pourable. Season with salt."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Divide the quinoa and spinach between two bowls."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Arrange the roasted sweet potato, chickpeas, carrot, cucumber and avocado on top."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Drizzle generously with the tahini dressing and serve."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "640 calories",
      "proteinContent": "20 g",
      "carbohydrateContent": "78 g",
      "fatContent": "30 g",
      "fiberContent": "19 g"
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Salads & Bowls', 'recipes/?category=salads'], ['Rainbow Buddha Bowl']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=salads') ?>">Salads & Bowls</a>
              <h1>Rainbow Buddha Bowl</h1>
              <p class="lead">Roasted sweet potato, crispy chickpeas, crunchy veg and a creamy tahini dressing. Lunch that keeps you going.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">20 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">25 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">45 min</span></li>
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
              <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1000&h=800&q=70" alt="A colourful bowl of roasted vegetables, chickpeas, greens and avocado" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>This bowl is all about contrast: warm roasted sweet potato and crispy spiced chickpeas against cool, crunchy vegetables, all tied together with a lemony tahini sauce. Prep the components on Sunday and you have lunch for days.</p>
        <ul class="tag-list" aria-label="Tags"><li>vegan</li><li>meal prep</li><li>gluten free</li></ul>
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
          
          <ul class="ingredients"><li class="ing-group">For the bowl</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="large sweet potato" data-many="large sweet potatoes">1 large sweet potato</strong>, cubed</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="400" data-one="g" data-many="g">400 g</strong> canned chickpeas, drained and dried</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tbsp" data-many="tbsp">2 tbsp</strong> olive oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> smoked paprika</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="cup" data-many="cups">1 cup</strong> cooked quinoa</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="handful" data-many="handfuls">2 handfuls</strong> baby spinach</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="carrot" data-many="carrots">1 carrot</strong>, grated</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="cucumber" data-many="cucumbers">½ cucumber</strong>, sliced</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="avocado" data-many="avocados">1 avocado</strong>, sliced</span></label></li><li class="ing-group">For the tahini dressing</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="tbsp" data-many="tbsp">3 tbsp</strong> tahini</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tbsp" data-many="tbsp">2 tbsp</strong> lemon juice</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> maple syrup</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="tbsp" data-many="tbsp">3 tbsp</strong> warm water</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Heat the oven to 200°C (400°F). Toss the sweet potato and chickpeas with olive oil, paprika and a pinch of salt.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Spread on a lined tray and roast for 25 minutes, shaking halfway, until the sweet potato is tender and the chickpeas are crisp.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Whisk the tahini, lemon juice, maple syrup and warm water until smooth and pourable. Season with salt.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Divide the quinoa and spinach between two bowls.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Arrange the roasted sweet potato, chickpeas, carrot, cucumber and avocado on top.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Drizzle generously with the tahini dressing and serve.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>Dry the chickpeas well with a towel before roasting so they turn properly crunchy.</li><li>Stored separately, every component keeps in the fridge for up to 4 days.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>640</dd></div>
              <div><dt>Protein</dt><dd>20 g</dd></div>
              <div><dt>Carbs</dt><dd>78 g</dd></div>
              <div><dt>Fat</dt><dd>30 g</dd></div>
              <div><dt>Fibre</dt><dd>19 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('rainbow-buddha-bowl'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
