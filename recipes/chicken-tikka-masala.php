<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chicken Tikka Masala Recipe | Maria's Kitchen</title>
  <meta name="description" content="Charred, spiced chicken in a rich, creamy tomato sauce. Better than takeaway and ready in an hour. Ready in 1 hr, serves 4.">
  <link rel="canonical" href="<?= abs_url('recipes/chicken-tikka-masala/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/chicken-tikka-masala/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Chicken Tikka Masala Recipe | Maria's Kitchen">
  <meta property="og:description" content="Charred, spiced chicken in a rich, creamy tomato sauce. Better than takeaway and ready in an hour. Ready in 1 hr, serves 4.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Chicken Tikka Masala"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Chicken Tikka Masala",
    "image": [
      "https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Charred, spiced chicken in a rich, creamy tomato sauce. Better than takeaway and ready in an hour.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT20M",
    "cookTime": "PT40M",
    "totalTime": "PT1H",
    "recipeYield": "4 servings",
    "recipeCategory": "Main Dishes",
    "keywords": "gluten free, family favourite, spicy",
    "recipeIngredient": [
      "700 g boneless chicken thighs, cut into chunks",
      "½ cup plain yogurt",
      "2 tsp garam masala",
      "1 tsp ground cumin",
      "1 tsp salt",
      "2 tbsp butter or ghee",
      "1 large onion finely chopped",
      "4 cloves garlic, grated",
      "1 tbsp fresh ginger, grated",
      "2 tsp garam masala",
      "1 tsp ground turmeric",
      "1 tsp Kashmiri chilli powder",
      "400 g canned crushed tomatoes",
      "¾ cup heavy cream",
      "Fresh coriander and basmati rice, to serve"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Mix the chicken with the yogurt, garam masala, cumin and salt. Marinate for at least 20 minutes."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Heat a large pan or grill over high heat and cook the chicken in batches until charred in spots. It does not need to be cooked through yet. Set aside."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "In the same pan, melt the butter over medium heat. Cook the onion for 8 to 10 minutes until soft and golden."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Add the garlic, ginger and spices and stir for 1 minute until fragrant."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Pour in the tomatoes, simmer for 10 minutes, then stir in the cream."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Return the chicken to the pan and simmer gently for 10 minutes, until cooked through and the sauce has thickened. Serve with rice and coriander."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "540 calories",
      "proteinContent": "38 g",
      "carbohydrateContent": "16 g",
      "fatContent": "36 g",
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Main Dishes', 'recipes/?category=mains'], ['Chicken Tikka Masala']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=mains') ?>">Main Dishes</a>
              <h1>Chicken Tikka Masala</h1>
              <p class="lead">Charred, spiced chicken in a rich, creamy tomato sauce. Better than takeaway and ready in an hour.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">20 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">40 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">1 hr</span></li>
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
              <img src="https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1000&h=800&q=70" alt="A bowl of creamy orange chicken curry garnished with fresh coriander" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>This is a home style version of a much loved curry house classic. Charring the marinated chicken before it goes into the sauce adds a smoky depth that makes all the difference.</p>
        <ul class="tag-list" aria-label="Tags"><li>gluten free</li><li>family favourite</li><li>spicy</li></ul>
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
          
          <ul class="ingredients"><li class="ing-group">For the chicken</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="700" data-one="g" data-many="g">700 g</strong> boneless chicken thighs, cut into chunks</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="cup" data-many="cups">½ cup</strong> plain yogurt</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tsp" data-many="tsp">2 tsp</strong> garam masala</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> ground cumin</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> salt</span></label></li><li class="ing-group">For the sauce</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tbsp" data-many="tbsp">2 tbsp</strong> butter or ghee</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="large onion" data-many="large onions">1 large onion</strong>, finely chopped</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="4" data-one="clove" data-many="cloves">4 cloves</strong> garlic, grated</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tbsp" data-many="tbsp">1 tbsp</strong> fresh ginger, grated</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tsp" data-many="tsp">2 tsp</strong> garam masala</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> ground turmeric</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> Kashmiri chilli powder</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="400" data-one="g" data-many="g">400 g</strong> canned crushed tomatoes</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.75" data-one="cup" data-many="cups">¾ cup</strong> heavy cream</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Fresh coriander and basmati rice, to serve</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Mix the chicken with the yogurt, garam masala, cumin and salt. Marinate for at least 20 minutes.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Heat a large pan or grill over high heat and cook the chicken in batches until charred in spots. It does not need to be cooked through yet. Set aside.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>In the same pan, melt the butter over medium heat. Cook the onion for 8 to 10 minutes until soft and golden.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Add the garlic, ginger and spices and stir for 1 minute until fragrant.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Pour in the tomatoes, simmer for 10 minutes, then stir in the cream.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Return the chicken to the pan and simmer gently for 10 minutes, until cooked through and the sauce has thickened. Serve with rice and coriander.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>Blend the sauce before adding the cream for an extra smooth, restaurant style finish.</li><li>Kashmiri chilli adds colour more than heat. Add a fresh green chilli if you like it spicy.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>540</dd></div>
              <div><dt>Protein</dt><dd>38 g</dd></div>
              <div><dt>Carbs</dt><dd>16 g</dd></div>
              <div><dt>Fat</dt><dd>36 g</dd></div>
              <div><dt>Fibre</dt><dd>3 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('chicken-tikka-masala'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
