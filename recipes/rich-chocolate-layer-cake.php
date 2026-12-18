<?php
require dirname(__DIR__) . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rich Chocolate Layer Cake Recipe | Maria's Kitchen</title>
  <meta name="description" content="Deeply chocolatey, impossibly moist and covered in silky fudge frosting. The birthday cake everyone asks for. Ready in 1 hr, serves 12.">
  <link rel="canonical" href="<?= abs_url('recipes/rich-chocolate-layer-cake/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/rich-chocolate-layer-cake/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Rich Chocolate Layer Cake Recipe | Maria's Kitchen">
  <meta property="og:description" content="Deeply chocolatey, impossibly moist and covered in silky fudge frosting. The birthday cake everyone asks for. Ready in 1 hr, serves 12.">
  <meta property="og:type" content="article">
  <meta property="og:image" content="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&amp;fit=crop&amp;w=1200&amp;h=630&amp;q=70">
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
        "name": "Desserts",
        "item": "<?= abs_url('recipes/?category=desserts') ?>"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "name": "Rich Chocolate Layer Cake"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Recipe",
    "name": "Rich Chocolate Layer Cake",
    "image": [
      "https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&h=900&q=70",
      "https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&h=1200&q=70"
    ],
    "description": "Deeply chocolatey, impossibly moist and covered in silky fudge frosting. The birthday cake everyone asks for.",
    "author": {
      "@type": "Person",
      "name": "Maria"
    },
    "publisher": {
      "@type": "Organization",
      "name": "Maria's Kitchen"
    },
    "prepTime": "PT25M",
    "cookTime": "PT35M",
    "totalTime": "PT1H",
    "recipeYield": "12 servings",
    "recipeCategory": "Desserts",
    "keywords": "vegetarian, celebration, baking",
    "recipeIngredient": [
      "2 cups all purpose flour",
      "2 cups granulated sugar",
      "¾ cup unsweetened cocoa powder",
      "2 tsp baking soda",
      "1 tsp baking powder",
      "1 tsp salt",
      "2 large eggs",
      "1 cup buttermilk",
      "½ cup vegetable oil",
      "2 tsp vanilla extract",
      "1 cup hot brewed coffee",
      "250 g unsalted butter, softened",
      "3 cups icing sugar",
      "¾ cup cocoa powder",
      "¼ cup milk"
    ],
    "recipeInstructions": [
      {
        "@type": "HowToStep",
        "position": 1,
        "text": "Heat the oven to 175°C (350°F). Grease two 20 cm round cake tins and line the bases with baking paper."
      },
      {
        "@type": "HowToStep",
        "position": 2,
        "text": "Whisk the flour, sugar, cocoa, baking soda, baking powder and salt in a large bowl."
      },
      {
        "@type": "HowToStep",
        "position": 3,
        "text": "Add the eggs, buttermilk, oil and vanilla and beat until smooth. Slowly pour in the hot coffee and mix until combined. The batter will be thin."
      },
      {
        "@type": "HowToStep",
        "position": 4,
        "text": "Divide between the tins and bake for 30 to 35 minutes, until a skewer comes out clean. Cool in the tins for 10 minutes, then turn out onto a rack."
      },
      {
        "@type": "HowToStep",
        "position": 5,
        "text": "For the frosting, beat the butter until pale, then add the icing sugar, cocoa and milk and beat for 3 minutes until fluffy."
      },
      {
        "@type": "HowToStep",
        "position": 6,
        "text": "Once the cakes are completely cool, sandwich and cover them with the frosting, swirling the top with the back of a spoon."
      }
    ],
    "nutrition": {
      "@type": "NutritionInformation",
      "calories": "560 calories",
      "proteinContent": "6 g",
      "carbohydrateContent": "78 g",
      "fatContent": "27 g",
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
          <?= breadcrumb([['Recipes', 'recipes/'], ['Desserts', 'recipes/?category=desserts'], ['Rich Chocolate Layer Cake']]) ?>
          <div class="recipe-hero-grid">
            <div class="recipe-hero-copy">
              <a class="pill" href="<?= url('recipes/?category=desserts') ?>">Desserts</a>
              <h1>Rich Chocolate Layer Cake</h1>
              <p class="lead">Deeply chocolatey, impossibly moist and covered in silky fudge frosting. The birthday cake everyone asks for.</p>
              <ul class="recipe-facts">
                <li><span class="fact-label">Prep</span><span class="fact-value">25 min</span></li><li><span class="fact-label">Cook</span><span class="fact-value">35 min</span></li><li><span class="fact-label">Total</span><span class="fact-value">1 hr</span></li>
                <li><span class="fact-label">Serves</span><span class="fact-value">12</span></li>
                <li><span class="fact-label">Level</span><span class="fact-value">Medium</span></li>
              </ul>
              <div class="recipe-actions">
                <a class="btn btn-primary" href="#recipe-card">Jump to recipe <?= icon('arrow', 'icon-down') ?></a>
                <button type="button" class="btn btn-outline js-print"><?= icon('printer') ?> Print</button>
                <button type="button" class="btn btn-outline js-share"><?= icon('link') ?> <span>Copy link</span></button>
              </div>
            </div>
            <div class="recipe-hero-media">
              <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1000&h=800&q=70" alt="A slice of dark chocolate layer cake with glossy frosting" width="1000" height="800" fetchpriority="high">
            </div>
          </div>
        </div>
      </header>

      <div class="container recipe-intro">
        <p>Hot coffee is the secret here. It blooms the cocoa and makes the chocolate flavour taste deeper without tasting of coffee at all. The batter is thin, which is exactly what keeps the crumb so tender.</p>
        <ul class="tag-list" aria-label="Tags"><li>vegetarian</li><li>celebration</li><li>baking</li></ul>
      </div>

      <section class="container recipe-body" id="recipe-card" aria-label="Recipe">
        <aside class="ingredients-panel" aria-labelledby="ing-title">
          <div class="panel-head">
            <h2 id="ing-title">Ingredients</h2>
            <div class="servings" data-base="12">
              <button type="button" class="servings-btn" data-step="-1" aria-label="Fewer servings"><?= icon('minus') ?></button>
              <output class="servings-value" aria-live="polite"><strong>12</strong> <span>servings</span></output>
              <button type="button" class="servings-btn" data-step="1" aria-label="More servings"><?= icon('plus') ?></button>
            </div>
          </div>
          
          <ul class="ingredients"><li class="ing-group">For the cake</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="cup" data-many="cups">2 cups</strong> all purpose flour</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="cup" data-many="cups">2 cups</strong> granulated sugar</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.75" data-one="cup" data-many="cups">¾ cup</strong> unsweetened cocoa powder</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tsp" data-many="tsp">2 tsp</strong> baking soda</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> baking powder</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="tsp" data-many="tsp">1 tsp</strong> salt</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="large egg" data-many="large eggs">2 large eggs</strong></span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="cup" data-many="cups">1 cup</strong> buttermilk</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.5" data-one="cup" data-many="cups">½ cup</strong> vegetable oil</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="2" data-one="tsp" data-many="tsp">2 tsp</strong> vanilla extract</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="1" data-one="cup" data-many="cups">1 cup</strong> hot brewed coffee</span></label></li><li class="ing-group">For the frosting</li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="250" data-one="g" data-many="g">250 g</strong> unsalted butter, softened</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="3" data-one="cup" data-many="cups">3 cups</strong> icing sugar</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.75" data-one="cup" data-many="cups">¾ cup</strong> cocoa powder</span></label></li><li><label class="ing"><input type="checkbox"><span class="ing-box"><?= icon('check') ?></span><span class="ing-text"><strong class="ing-amt" data-q="0.25" data-one="cup" data-many="cups">¼ cup</strong> milk</span></label></li></ul>
          <p class="panel-note">Tap an ingredient to tick it off as you go.</p>
        </aside>

        <div class="method">
          <h2>Method</h2>
          <ol class="steps"><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 1 as done"><span>1</span><?= icon('check') ?></button><p>Heat the oven to 175°C (350°F). Grease two 20 cm round cake tins and line the bases with baking paper.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 2 as done"><span>2</span><?= icon('check') ?></button><p>Whisk the flour, sugar, cocoa, baking soda, baking powder and salt in a large bowl.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 3 as done"><span>3</span><?= icon('check') ?></button><p>Add the eggs, buttermilk, oil and vanilla and beat until smooth. Slowly pour in the hot coffee and mix until combined. The batter will be thin.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 4 as done"><span>4</span><?= icon('check') ?></button><p>Divide between the tins and bake for 30 to 35 minutes, until a skewer comes out clean. Cool in the tins for 10 minutes, then turn out onto a rack.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 5 as done"><span>5</span><?= icon('check') ?></button><p>For the frosting, beat the butter until pale, then add the icing sugar, cocoa and milk and beat for 3 minutes until fluffy.</p></li><li class="step"><button type="button" class="step-num" aria-pressed="false" aria-label="Mark step 6 as done"><span>6</span><?= icon('check') ?></button><p>Once the cakes are completely cool, sandwich and cover them with the frosting, swirling the top with the back of a spoon.</p></li></ol>

          <div class="tips">
            <h3><?= icon('bulb') ?> Maria's tips</h3>
            <ul><li>Make sure the cakes are fully cool before frosting, or the frosting will melt and slide.</li><li>Unfrosted layers freeze well for up to 2 months, wrapped tightly in cling film.</li></ul>
          </div>

          <div class="nutrition">
            <h3>Nutrition per serving</h3>
            <p class="nutrition-note">Estimated values for general guidance only. Actual values depend on the brands and portion sizes you use. <a href="<?= url('disclaimer/') ?>">Read the disclaimer</a>.</p>
            <dl class="nutrition-grid">
              <div><dt>Calories</dt><dd>560</dd></div>
              <div><dt>Protein</dt><dd>6 g</dd></div>
              <div><dt>Carbs</dt><dd>78 g</dd></div>
              <div><dt>Fat</dt><dd>27 g</dd></div>
              <div><dt>Fibre</dt><dd>4 g</dd></div>
            </dl>
          </div>
        </div>
      </section>
    </article>

    <?php render_related('rich-chocolate-layer-cake'); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
