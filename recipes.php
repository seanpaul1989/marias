<?php
require __DIR__ . '/includes/init.php';
$page = 'recipes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>All Recipes: Breakfast, Pasta, Dinners and Desserts | Maria's Kitchen</title>
  <meta name="description" content="Browse all 12 family recipes from Maria's Kitchen. Filter by breakfast, soups, pasta, salads, main dishes and desserts.">
  <link rel="canonical" href="<?= abs_url('recipes/') ?>">
  <meta property="og:url" content="<?= abs_url('recipes/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="All Recipes: Breakfast, Pasta, Dinners and Desserts | Maria's Kitchen">
  <meta property="og:description" content="Browse all 12 family recipes from Maria's Kitchen. Filter by breakfast, soups, pasta, salads, main dishes and desserts.">
  <meta property="og:type" content="website">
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
        "name": "Recipes"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ItemList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "url": "<?= abs_url('recipes/fluffy-buttermilk-pancakes/') ?>",
        "name": "Fluffy Buttermilk Pancakes"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "url": "<?= abs_url('recipes/avocado-toast-soft-eggs/') ?>",
        "name": "Avocado Toast with Soft Eggs"
      },
      {
        "@type": "ListItem",
        "position": 3,
        "url": "<?= abs_url('recipes/creamy-tomato-basil-soup/') ?>",
        "name": "Creamy Tomato Basil Soup"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "url": "<?= abs_url('recipes/farfalle-al-pomodoro/') ?>",
        "name": "Farfalle with Blistered Cherry Tomatoes"
      },
      {
        "@type": "ListItem",
        "position": 5,
        "url": "<?= abs_url('recipes/classic-spaghetti-carbonara/') ?>",
        "name": "Classic Spaghetti Carbonara"
      },
      {
        "@type": "ListItem",
        "position": 6,
        "url": "<?= abs_url('recipes/rainbow-buddha-bowl/') ?>",
        "name": "Rainbow Buddha Bowl"
      },
      {
        "@type": "ListItem",
        "position": 7,
        "url": "<?= abs_url('recipes/summer-garden-salad/') ?>",
        "name": "Summer Garden Salad with Lemon Dressing"
      },
      {
        "@type": "ListItem",
        "position": 8,
        "url": "<?= abs_url('recipes/lemon-herb-chicken-skewers/') ?>",
        "name": "Grilled Lemon Herb Chicken Skewers"
      },
      {
        "@type": "ListItem",
        "position": 9,
        "url": "<?= abs_url('recipes/garlic-butter-steak/') ?>",
        "name": "Pan Seared Garlic Butter Steak"
      },
      {
        "@type": "ListItem",
        "position": 10,
        "url": "<?= abs_url('recipes/chicken-tikka-masala/') ?>",
        "name": "Chicken Tikka Masala"
      },
      {
        "@type": "ListItem",
        "position": 11,
        "url": "<?= abs_url('recipes/rich-chocolate-layer-cake/') ?>",
        "name": "Rich Chocolate Layer Cake"
      },
      {
        "@type": "ListItem",
        "position": 12,
        "url": "<?= abs_url('recipes/no-bake-blueberry-cheesecake/') ?>",
        "name": "No Bake Blueberry Cheesecake"
      }
    ]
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
<body class="page-recipes">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <section class="page-head">
      <div class="container">
        <?= breadcrumb([['Recipes']]) ?>
        <p class="eyebrow">The recipe box</p>
        <h1>All recipes</h1>
        <p class="lead">Search by dish or ingredient, or filter by category to find tonight’s dinner.</p>
      </div>
    </section>
    <section class="section section-first">
      <div class="container">
        <div class="toolbar" role="search">
          <div class="search-field">
            <?= icon('search') ?>
            <label for="recipe-search" class="sr-only">Search recipes</label>
            <input id="recipe-search" type="search" placeholder="Search recipes or ingredients" autocomplete="off">
          </div>
          <div class="sort-field">
            <label for="recipe-sort">Sort by</label>
            <select id="recipe-sort">
              <option value="featured">Featured</option>
              <option value="quick">Quickest first</option>
              <option value="az">A to Z</option>
            </select>
          </div>
        </div>
        <?php render_category_chips(); ?>
        <p class="result-count" id="result-count" aria-live="polite">Showing <?= count($RECIPES) ?> recipes</p>
        <?php render_recipe_grid($RECIPES, 'h2', 'recipe-grid', 3); ?>
        <div class="empty-state" id="empty-state" hidden>
          <span class="empty-icon"><?= icon('search') ?></span>
          <h2>No recipes found</h2>
          <p>Try a different word, or clear the filters to see everything.</p>
          <button type="button" class="btn btn-outline" id="reset-filters">Clear filters</button>
        </div>
      </div>
    </section>
    <?php render_newsletter(); ?>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
