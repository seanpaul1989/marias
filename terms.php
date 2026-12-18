<?php
require __DIR__ . '/includes/init.php';
$page = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Terms of Use | Maria's Kitchen</title>
  <meta name="description" content="Terms of use for Maria's Kitchen: how you may use our recipes and content, advertising, external links and limits of liability.">
  <link rel="canonical" href="<?= abs_url('terms/') ?>">
  <meta property="og:url" content="<?= abs_url('terms/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Terms of Use | Maria's Kitchen">
  <meta property="og:description" content="Terms of use for Maria's Kitchen: how you may use our recipes and content, advertising, external links and limits of liability.">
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
        "name": "Terms of Use"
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
<body class="page-legal">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <section class="page-head">
      <div class="container">
        <?= breadcrumb([['Terms of Use']]) ?>
        <p class="eyebrow">Legal</p>
        <h1>Terms of Use</h1>
        <p class="lead">The rules for using Maria's Kitchen and its recipes.</p>
      </div>
    </section>
    <section class="section section-first">
      <div class="container legal">
        <aside class="legal-toc" aria-label="On this page">
          <p class="legal-toc-title">On this page</p>
          <ol><li><a href="#s1">Agreement</a></li><li><a href="#s2">Using our recipes and content</a></li><li><a href="#s3">Messages you send us</a></li><li><a href="#s4">Advertising and external links</a></li><li><a href="#s5">No guarantees</a></li><li><a href="#s6">Limitation of liability</a></li><li><a href="#s7">Changes and governing law</a></li><li><a href="#s8">Contact</a></li></ol>
        </aside>
        <div class="legal-body prose">
          <p class="legal-updated">Last updated: 18 December 2026</p>
          <section id="s1" aria-labelledby="s1-h"><h2 id="s1-h">Agreement</h2><p>By using Maria's Kitchen you agree to these terms. If you do not agree, please do not use the site.</p></section>
          <section id="s2" aria-labelledby="s2-h"><h2 id="s2-h">Using our recipes and content</h2><p>You are welcome to cook our recipes, print them for your own use and share links to any page. The written recipes, text and design of this site belong to Maria's Kitchen. Please do not copy full recipes, text or photos onto another website, app or publication without written permission.</p>
    <p>Food photos on this site are provided by photographers on <a href="https://unsplash.com" rel="noopener" target="_blank">Unsplash</a> under the <a href="https://unsplash.com/license" rel="noopener" target="_blank">Unsplash License</a> and remain the work of their creators.</p></section>
          <section id="s3" aria-labelledby="s3-h"><h2 id="s3-h">Messages you send us</h2><p>When you send us a message, please do not include sensitive personal information. Do not send anything unlawful, abusive or that infringes the rights of others.</p></section>
          <section id="s4" aria-labelledby="s4-h"><h2 id="s4-h">Advertising and external links</h2><p>This site shows advertising from third parties, including Google, and may link to other websites. We are not responsible for the content, products or privacy practices of advertisers or other websites, and an ad or link does not mean we endorse what it offers.</p></section>
          <section id="s5" aria-labelledby="s5-h"><h2 id="s5-h">No guarantees</h2><p>We work hard to make our recipes clear and accurate, but cooking results depend on ingredients, equipment and technique. The site and its content are provided "as is", without any warranty. Please read our <a href="<?= url('disclaimer/') ?>">Disclaimer</a> for important notes on allergies, nutrition and food safety.</p></section>
          <section id="s6" aria-labelledby="s6-h"><h2 id="s6-h">Limitation of liability</h2><p>To the fullest extent allowed by law, Maria's Kitchen is not liable for any loss or damage arising from your use of this site or its recipes. Nothing in these terms limits any liability that cannot be limited by law.</p></section>
          <section id="s7" aria-labelledby="s7-h"><h2 id="s7-h">Changes and governing law</h2><p>We may update these terms from time to time; the date at the top shows the latest version. These terms are governed by the laws of the country in which the site operator is based.</p></section>
          <section id="s8" aria-labelledby="s8-h"><h2 id="s8-h">Contact</h2><p>Questions about these terms? Email <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a> or call <a href="tel:<?= CONTACT_PHONE ?>"><?= PHONE_DISPLAY ?></a>.</p></section>
        </div>
      </div>
    </section>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
