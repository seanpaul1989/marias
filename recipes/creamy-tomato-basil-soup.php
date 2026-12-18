<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Creamy Tomato Basil Soup Recipe | Maria's Kitchen</title>
  <meta name="description" content="Roasted tomatoes, sweet onion and a splash of cream, blended silky smooth. Perfect with a grilled cheese. Ready in 45 min, serves 4.">
  <link rel="canonical" href="<?= abs_url('recipes/creamy-tomato-basil-soup/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/creamy-tomato-basil-soup/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Creamy Tomato Basil Soup Recipe | Maria's Kitchen">
  <meta property="og:description" content="Roasted tomatoes, sweet onion and a splash of cream, blended silky smooth. Perfect with a grilled cheese. Ready in 45 min, serves 4.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Soups",
        "item": "<?= abs_url('recipes/?category=soups') ?>"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "name": "Creamy Tomato Basil Soup"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Creamy Tomato Basil Soup",
    "image": [
      "https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Roasted tomatoes, sweet onion and a splash of cream, blended silky smooth. Perfect with a grilled cheese.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT10M",
    "cookTime": "PT35M",
    "totalTime": "PT45M",
    "recipeYield": "4 servings",
    "recipeCategory": "Soups",
    "keywords": "vegetarian, freezer friendly, comfort food",
    "recipeIngredient": [
      "1 kg ripe plum tomatoes, halved",
      "1 yellow onion chopped",
      "4 cloves garlic, peeled",
      "3 tbsp olive oil",
      "3 cups vegetable stock",
      "½ cup heavy cream",
      "1 handful fresh basil leaves",
      "1 tsp sugar, if needed",
      "Salt and black pepper"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Heat the oven to 220°C (425°F). Spread the tomatoes, onion and garlic on a baking tray, drizzle with olive oil and season well."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Roast for 25 minutes, until the tomatoes are soft and lightly charred at the edges."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Tip everything into a large pot, add the stock and bring to a simmer. Cook for 10 minutes."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Add most of the basil, then blend until completely smooth using a stick blender."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "Stir in the cream and warm through. Taste and add the sugar if the tomatoes are a little sharp, plus more salt and pepper."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Ladle into bowls and finish with a swirl of cream and the remaining basil."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "240 calories",
      "proteinContent": "4 g",
      "carbohydrateContent": "18 g",
      "fatContent": "18 g",
      "fiberContent": "4 g"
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Soups', 'recipes/?category=soups'], ['Creamy Tomato Basil Soup']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=soups') ?>">Soups</a>
              <h1>Creamy Tomato Basil Soup</h1>
              <p class="lead">Roasted tomatoes, sweet onion and a splash of cream, blended silky smooth. Perfect with a grilled cheese.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">10 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">35 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">45 min</span></li>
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
              <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1000&h=800&q=70" alt="A bowl of smooth tomato soup topped with fresh herbs" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>Roasting the tomatoes first concentrates their sweetness and gives this soup a deep, almost smoky flavour. It freezes beautifully, so it is worth making a double batch.</p>
        <ul class="tag-list" aria-label="Tags"><li>vegetarian</li><li>freezer friendly</li><li>comfort food</li></ul>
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
          
          <ul class="ingredients"><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="kg" data-many="kg">1 kg</strong> ripe plum tomatoes, halved</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="yellow onion" data-many="yellow onions">1 yellow onion</strong>, chopped</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="4" data-one="clove" data-many="cloves">4 cloves</strong> garlic, peeled</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="tbsp" data-many="tbsp">3 tbsp</strong> olive oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="cup" data-many="cups">3 cups</strong> vegetable stock</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="cup" data-many="cups">½ cup</strong> heavy cream</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="handful" data-many="handfuls">1 handful</strong> fresh basil leaves</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> sugar, if needed</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text">Salt and black pepper</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Heat the oven to 220°C (425°F). Spread the tomatoes, onion and garlic on a baking tray, drizzle with olive oil and season well.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Roast for 25 minutes, until the tomatoes are soft and lightly charred at the edges.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Tip everything into a large pot, add the stock and bring to a simmer. Cook for 10 minutes.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Add most of the basil, then blend until completely smooth using a stick blender.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>Stir in the cream and warm through. Taste and add the sugar if the tomatoes are a little sharp, plus more salt and pepper.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Ladle into bowls and finish with a swirl of cream and the remaining basil.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>For a dairy free version, swap the cream for full fat coconut milk.</li><li>Let the soup cool completely before freezing in portions for up to 3 months.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>240</dd></div>
              <div><dt>Protein</dt><dd>4 g</dd></div>
              <div><dt>Carbs</dt><dd>18 g</dd></div>
              <div><dt>Fat</dt><dd>18 g</dd></div>
              <div><dt>Fibre</dt><dd>4 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('creamy-tomato-basil-soup'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
