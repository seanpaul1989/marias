<?php
/**
 * Maria's Kitchen: loaded at the top of every page.
 *   require __DIR__ . '/includes/init.php';
 * Sets site config, helper functions and recipe data. Each page keeps its own <head>.
 */

/* ------------------------------------------------------------------ site config */

const SITE_NAME = "Maria's Kitchen";

// Live domain with no trailing slash, e.g. 'https://www.mariaskitchen.com'.
// Leave empty to detect it automatically from the request (fine for local testing).
const SITE_URL = '';

// Owner details shown on the Contact, Privacy, Terms and Disclaimer pages.
const CONTACT_EMAIL = 'hello@mariaskitchen.com';
const CONTACT_PHONE = '+12095035056';   // international format, used for click to call
const PHONE_DISPLAY = '(209) 503-5056'; // how the number is shown on the page

define('ROOT', dirname(__DIR__));
define('INC', __DIR__);

require INC . '/compat.php';
require INC . '/functions.php';
require INC . '/icons.php';

$DATA = require ROOT . '/data/recipes.php';
$CATEGORIES = $DATA['categories'];
$RECIPES = $DATA['recipes'];
unset($DATA);
