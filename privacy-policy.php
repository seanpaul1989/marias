<?php
require __DIR__ . '/includes/init.php';
$page = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Privacy Policy | Maria's Kitchen</title>
  <meta name="description" content="Read the Maria's Kitchen privacy policy: what data we collect, how cookies and Google advertising work on this site, and your choices.">
  <link rel="canonical" href="<?= abs_url('privacy-policy/') ?>">
  <meta property="og:url" content="<?= abs_url('privacy-policy/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Privacy Policy | Maria's Kitchen">
  <meta property="og:description" content="Read the Maria's Kitchen privacy policy: what data we collect, how cookies and Google advertising work on this site, and your choices.">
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
        "name": "Privacy Policy"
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
        <?= breadcrumb([['Privacy Policy']]) ?>
        <p class="eyebrow">Legal</p>
        <h1>Privacy Policy</h1>
        <p class="lead">How Maria's Kitchen collects, uses and protects your information, including cookies and advertising.</p>
      </div>
    </section>
    <section class="section section-first">
      <div class="container legal">
        <aside class="legal-toc" aria-label="On this page">
          <p class="legal-toc-title">On this page</p>
          <ol><li><a href="#s1">Who we are</a></li><li><a href="#s2">Information you give us</a></li><li><a href="#s3">Information collected automatically</a></li><li><a href="#s4">Cookies</a></li><li><a href="#s5">Advertising and Google</a></li><li><a href="#s6">Your consent (EEA, UK and Switzerland)</a></li><li><a href="#s7">Other third party services</a></li><li><a href="#s8">How long we keep your information</a></li><li><a href="#s9">Your rights</a></li><li><a href="#s10">Children</a></li><li><a href="#s11">Security</a></li><li><a href="#s12">Changes to this policy</a></li><li><a href="#s13">Contact us</a></li></ol>
        </aside>
        <div class="legal-body prose">
          <p class="legal-updated">Last updated: 18 December 2026</p>
          <section id="s1" aria-labelledby="s1-h"><h2 id="s1-h">Who we are</h2><p>Maria's Kitchen is a free recipe website run by Maria's Kitchen. In this policy, "we", "us" and "our" mean the operator of this website. If you have any question about your data, email <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>.</p></section>
          <section id="s2" aria-labelledby="s2-h"><h2 id="s2-h">Information you give us</h2><ul>
      <li><strong>Contact form:</strong> your name, email address, the topic you choose and your message. We use these only to read and reply to your message.</li>
      <li><strong>Newsletter:</strong> your email address. We use it only to send the recipe newsletter you asked for. Every newsletter email includes a way to unsubscribe, or you can email us to be removed.</li>
    </ul>
    <p>We do not sell the personal information you give us, and we do not use it for any purpose other than the one you gave it for.</p></section>
          <section id="s3" aria-labelledby="s3-h"><h2 id="s3-h">Information collected automatically</h2><p>Like almost every website, our web server automatically records basic technical information when you visit, such as your IP address, browser type, the pages you request and the date and time. These logs are used to keep the site secure and working, and are deleted on a regular schedule.</p></section>
          <section id="s4" aria-labelledby="s4-h"><h2 id="s4-h">Cookies</h2><p>Cookies are small text files stored on your device. The features of this site (recipe search, servings calculator, ticking off ingredients) work without setting any cookies of our own.</p>
    <p>Third party services we use, described below, may set or read cookies or similar technologies on your device, in particular for advertising and measurement. You can block or delete cookies in your browser settings at any time.</p></section>
          <section id="s5" aria-labelledby="s5-h"><h2 id="s5-h">Advertising and Google</h2><p>This site is free to read and is supported by advertising. We use Google advertising services, which may include Google AdSense to show ads on this site and Google Ads to promote this site and measure the results.</p>
    <ul>
      <li>Third party vendors, including Google, use cookies to serve ads based on a user's prior visits to this website or other websites.</li>
      <li>Google's use of advertising cookies enables it and its partners to serve ads to our users based on their visit to this site and other sites on the Internet.</li>
      <li>You may opt out of personalised advertising by visiting Google <a href="https://adssettings.google.com" rel="noopener" target="_blank">Ads Settings</a>. You can also opt out of some third party vendors' use of cookies for personalised advertising at <a href="https://www.aboutads.info/choices/" rel="noopener" target="_blank">aboutads.info</a> or, in Europe, <a href="https://www.youronlinechoices.eu/" rel="noopener" target="_blank">youronlinechoices.eu</a>.</li>
      <li>Learn more in <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">How Google uses information from sites or apps that use its services</a>.</li>
    </ul>
    <p>If we use Google Ads conversion measurement, Google may record that a visitor who clicked one of our ads later used this site. This helps us understand whether our advertising works. We do not receive information that identifies you personally from this measurement.</p></section>
          <section id="s6" aria-labelledby="s6-h"><h2 id="s6-h">Your consent (EEA, UK and Switzerland)</h2><p>If you visit from the European Economic Area, the United Kingdom or Switzerland, we ask for your consent before personalised advertising cookies are used, through a consent message shown when you first visit. You can refuse, and you can change or withdraw your choice at any time using the privacy settings link provided by that message. If you refuse, you may still see non personalised ads.</p></section>
          <section id="s7" aria-labelledby="s7-h"><h2 id="s7-h">Other third party services</h2><ul>
      <li><strong>Google Fonts:</strong> the fonts on this site are loaded from Google servers, which receive your IP address to deliver them. See the <a href="https://policies.google.com/privacy" rel="noopener" target="_blank">Google Privacy Policy</a>.</li>
      <li><strong>Unsplash:</strong> recipe photos are loaded from Unsplash servers, which receive your IP address to deliver them. See the <a href="https://unsplash.com/privacy" rel="noopener" target="_blank">Unsplash Privacy Policy</a>.</li>
      <li><strong>Microsoft Clarity:</strong> we partner with Microsoft Clarity and Microsoft Advertising to capture how you use and interact with our website through behavioral metrics, heatmaps and session replay, to improve our site and our content. Website usage data is captured using first and third party cookies and other tracking technologies to determine the popularity of recipes and pages and to understand online activity. Clarity masks text you type into forms. For more information about how Microsoft collects and uses your data, see the <a href="https://www.microsoft.com/privacy/privacystatement" rel="noopener" target="_blank">Microsoft Privacy Statement</a>.</li>
    </ul></section>
          <section id="s8" aria-labelledby="s8-h"><h2 id="s8-h">How long we keep your information</h2><p>We keep contact form messages for as long as needed to answer them and handle any follow up, and then delete them. We keep newsletter email addresses until you unsubscribe or ask us to delete them.</p></section>
          <section id="s9" aria-labelledby="s9-h"><h2 id="s9-h">Your rights</h2><p>Depending on where you live, you may have the right to access the personal information we hold about you, correct it, delete it, object to or restrict how we use it, receive a copy of it, and withdraw any consent you gave. To use any of these rights, email <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>. We will not discriminate against you for using them. You also have the right to complain to your local data protection authority.</p>
    <p><strong>California residents:</strong> we do not sell your personal information for money. Personalised advertising may count as "sharing" under California law. You can opt out by turning off personalised ads in Google <a href="https://adssettings.google.com" rel="noopener" target="_blank">Ads Settings</a>, by using a browser that sends a Global Privacy Control signal, or by emailing us.</p></section>
          <section id="s10" aria-labelledby="s10-h"><h2 id="s10-h">Children</h2><p>This website is a general audience recipe site and is not directed at children under 13 (or under 16 in the EEA and UK). We do not knowingly collect personal information from children. If you believe a child has sent us personal information, email <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a> and we will delete it.</p></section>
          <section id="s11" aria-labelledby="s11-h"><h2 id="s11-h">Security</h2><p>We take reasonable steps to protect the information you send us. However, no method of transmission over the Internet or electronic storage is completely secure.</p></section>
          <section id="s12" aria-labelledby="s12-h"><h2 id="s12-h">Changes to this policy</h2><p>We may update this policy from time to time. The date at the top of this page shows when it was last changed. Significant changes will be highlighted on this page.</p></section>
          <section id="s13" aria-labelledby="s13-h"><h2 id="s13-h">Contact us</h2><p>For any privacy question or request, email <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>, call <a href="tel:<?= CONTACT_PHONE ?>"><?= PHONE_DISPLAY ?></a> or use our <a href="<?= url('contact/') ?>">contact form</a>.</p></section>
        </div>
      </div>
    </section>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
