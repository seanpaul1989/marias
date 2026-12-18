<?php
require __DIR__ . '/includes/init.php';
$page = 'contact';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Maria: Recipe Questions and Requests | Maria's Kitchen</title>
  <meta name="description" content="Get in touch with Maria's Kitchen. Ask a recipe question, request a dish or share feedback.">
  <link rel="canonical" href="<?= abs_url('contact/') ?>">
  <meta property="og:url" content="<?= abs_url('contact/') ?>">
  <meta name="theme-color" content="#FFFDF9">
  <meta property="og:site_name" content="Maria's Kitchen">
  <meta property="og:title" content="Contact Maria: Recipe Questions and Requests | Maria's Kitchen">
  <meta property="og:description" content="Get in touch with Maria's Kitchen. Ask a recipe question, request a dish or share feedback.">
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
        "name": "Contact"
      }
    ]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "Can I use a different pan size?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes. As a rule, a larger pan means a thinner layer that cooks faster, so start checking a few minutes early. A smaller pan needs a little longer."
        }
      },
      {
        "@type": "Question",
        "name": "Can I swap ingredients for dietary needs?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Most recipes include swap ideas in Maria’s tips. If you are unsure, send a message with the recipe name and I will happily suggest an alternative."
        }
      },
      {
        "@type": "Question",
        "name": "How do I scale a recipe?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Use the plus and minus buttons next to the ingredients list on any recipe page. All amounts update automatically for the number of servings you choose."
        }
      },
      {
        "@type": "Question",
        "name": "Can I share your recipes?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Please do share a link to the recipe page. I just ask that you do not copy the full recipe text onto another website."
        }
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
<body class="page-contact">
<?php include INC . '/header.php'; ?>

  <main id="main">

    <section class="page-head">
      <div class="container">
        <?= breadcrumb([['Contact']]) ?>
        <p class="eyebrow">Get in touch</p>
        <h1>I would love to hear from you</h1>
        <p class="lead">Questions about a recipe, a dish you would like to see, or a photo of what you cooked. Send it over.</p>
      </div>
    </section>
    <section class="section section-first">
      <div class="container contact-grid">
        <div class="form-card">
          <h2>Send a message</h2>
          <p class="form-intro">Fields marked with <span class="req">*</span> are required. I read every message and reply as soon as I can.</p>
          <form class="contact-form js-ajax-form" id="contact-form" action="<?= url('api/contact') ?>" method="post" novalidate>
            <div class="hp-field" aria-hidden="true"><label for="c-website">Leave this field empty</label><input id="c-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
            <div class="form-row">
              <div class="field">
                <label for="c-name">Your name <span class="req">*</span></label>
                <input id="c-name" name="name" type="text" autocomplete="name" required minlength="2">
                <p class="field-error" role="alert"></p>
              </div>
              <div class="field">
                <label for="c-email">Email address <span class="req">*</span></label>
                <input id="c-email" name="email" type="email" autocomplete="email" required>
                <p class="field-error" role="alert"></p>
              </div>
            </div>
            <div class="field">
              <label for="c-topic">Topic <span class="req">*</span></label>
              <select id="c-topic" name="topic" required>
                <option value="">Choose a topic</option>
                <option>Question about a recipe</option>
                <option>Recipe request</option>
                <option>Feedback</option>
                <option>Collaboration</option>
                <option>Something else</option>
              </select>
              <p class="field-error" role="alert"></p>
            </div>
            <div class="field">
              <label for="c-message">Message <span class="req">*</span></label>
              <textarea id="c-message" name="message" rows="6" required minlength="10"></textarea>
              <p class="field-hint">At least 10 characters.</p>
              <p class="field-error" role="alert"></p>
            </div>
            <p class="form-consent">Your details are used only to reply to your message. See the <a href="<?= url('privacy-policy/') ?>">Privacy Policy</a>.</p>
            <button class="btn btn-primary" type="submit">Send message <?= icon('arrow') ?></button>
            <div class="form-success form-success-box" role="status" hidden>
              <?= icon('check') ?>
              <div><strong>Thank you, your message has been received.</strong><p>I will get back to you as soon as I can.</p></div>
            </div>
            <p class="form-fail form-fail-box" role="alert" hidden>Sorry, your message could not be sent. Please try again, or email <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>.</p>
          </form>
        </div>

        <aside class="contact-aside">
          <div class="info-card">
            <span class="feature-icon"><?= icon('mail') ?></span>
            <h2>Email</h2>
            <p>Prefer email? Write to me directly and I will reply as soon as I can.</p>
            <a class="link-arrow" href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>
          </div>
          <div class="info-card">
            <span class="feature-icon"><?= icon('phone') ?></span>
            <h2>Phone</h2>
            <p>Prefer to talk? Give me a call. If I cannot answer, leave a message and I will call you back.</p>
            <a class="link-arrow" href="tel:<?= CONTACT_PHONE ?>"><?= PHONE_DISPLAY ?></a>
          </div>
          <div class="info-card">
            <h2>Frequently asked</h2>
            <div class="faq">
              <details>
                <summary>Can I use a different pan size?<?= icon('plus') ?></summary>
                <p>Yes. As a rule, a larger pan means a thinner layer that cooks faster, so start checking a few minutes early. A smaller pan needs a little longer.</p>
              </details>
              <details>
                <summary>Can I swap ingredients for dietary needs?<?= icon('plus') ?></summary>
                <p>Most recipes include swap ideas in Maria’s tips. If you are unsure, send a message with the recipe name and I will happily suggest an alternative.</p>
              </details>
              <details>
                <summary>How do I scale a recipe?<?= icon('plus') ?></summary>
                <p>Use the plus and minus buttons next to the ingredients list on any recipe page. All amounts update automatically for the number of servings you choose.</p>
              </details>
              <details>
                <summary>Can I share your recipes?<?= icon('plus') ?></summary>
                <p>Please do share a link to the recipe page. I just ask that you do not copy the full recipe text onto another website.</p>
              </details>
            </div>
          </div>
        </aside>
      </div>
    </section>
  </main>

<?php include INC . '/footer.php'; ?>
</body>
</html>
