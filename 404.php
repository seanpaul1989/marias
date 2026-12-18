<?php
require __DIR__ . '/includes/init.php';
http_response_code(404);
$page = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Page Not Found | Maria's Kitchen</title>
  <meta name="description" content="This page could not be found.">
  <meta name="theme-color" content="#FFFDF9">
  <meta name="robots" content="noindex">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Page Not Found | Maria's Kitchen">
  <meta property="og:description" content="This page could not be found.">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="<?= asset('assets/img/favicon.svg') ?>" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://images.unsplash.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
  <!-- Microsoft Clarity -->
  <script type="text/javascript">
      (function(c,l,a,r,i,t,y){
          c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
          t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
          y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
      })(window, document, "clarity", "script", "zux1bil6rg");
  </script>
</head>
<body class="page-404">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <section class="section not-found">
      <div class="container">
        <p class="eyebrow">Error 404</p>
        <h1>This page has gone off the menu</h1>
        <p class="lead">The page you are looking for could not be found. It may have moved, or the link may be mistyped.</p>
        <div class="cta-actions">
          <a class="btn btn-primary" href="<?= url('') ?>">Back to home</a>
          <a class="btn btn-outline" href="<?= url('recipes/') ?>">Browse recipes</a>
        </div>
      </div>
    </section>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
