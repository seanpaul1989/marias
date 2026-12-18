<?php
/**
 * Recipe index used for cards, category counts, search and related recipes.
 * To add a recipe: add an entry here AND create recipes/<slug>.php (copy an existing one).
 * The full recipe (ingredients, steps, its own <head>) lives in that page file.
 */
return [
    'categories' => [
        'breakfast' => ['slug' => 'breakfast', 'name' => 'Breakfast', 'blurb' => 'Slow mornings and quick weekday starts.'],
        'soups' => ['slug' => 'soups', 'name' => 'Soups', 'blurb' => 'Warm bowls for cold evenings.'],
        'pasta' => ['slug' => 'pasta', 'name' => 'Pasta', 'blurb' => 'Italian classics and quick weeknight bowls.'],
        'salads' => ['slug' => 'salads', 'name' => 'Salads & Bowls', 'blurb' => 'Bright, crunchy and full of colour.'],
        'mains' => ['slug' => 'mains', 'name' => 'Main Dishes', 'blurb' => 'Dinners the whole family will love.'],
        'desserts' => ['slug' => 'desserts', 'name' => 'Desserts', 'blurb' => 'Sweet endings worth saving room for.'],
    ],
    'recipes' => [
        'fluffy-buttermilk-pancakes' => [
            'slug'       => 'fluffy-buttermilk-pancakes',
            'title'      => 'Fluffy Buttermilk Pancakes',
            'category'   => 'breakfast',
            'image'      => 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445',
            'imageAlt'   => 'A tall stack of golden buttermilk pancakes topped with berries and maple syrup',
            'excerpt'    => 'Tall, tender pancakes with crisp golden edges. A perfect slow weekend breakfast.',
            'difficulty' => 'Easy',
            'servings'   => 4,
            'total'      => 25,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'fluffy buttermilk pancakes breakfast tall, tender pancakes with crisp golden edges. a perfect slow weekend breakfast. vegetarian family favourite weekend all purpose flour granulated sugar baking powder baking soda fine salt buttermilk  unsalted butter, melted, plus more for the pan vanilla extract maple syrup and fresh berries, to serve',
        ],
        'avocado-toast-soft-eggs' => [
            'slug'       => 'avocado-toast-soft-eggs',
            'title'      => 'Avocado Toast with Soft Eggs',
            'category'   => 'breakfast',
            'image'      => 'https://images.unsplash.com/photo-1482049016688-2d3e1b311543',
            'imageAlt'   => 'Soft boiled eggs, sliced avocado and fresh greens on a dark plate',
            'excerpt'    => 'Creamy smashed avocado, jammy eggs and chilli flakes on crisp sourdough. Ready in fifteen minutes.',
            'difficulty' => 'Easy',
            'servings'   => 2,
            'total'      => 13,   // minutes, including any chill or marinate time
            'featured'   => false,
            'search'     => 'avocado toast with soft eggs breakfast creamy smashed avocado, jammy eggs and chilli flakes on crisp sourdough. ready in fifteen minutes. vegetarian quick high protein  thick sourdough bread  fresh lemon juice extra virgin olive oil flaky sea salt and black pepper chilli flakes and fresh herbs, to finish',
        ],
        'creamy-tomato-basil-soup' => [
            'slug'       => 'creamy-tomato-basil-soup',
            'title'      => 'Creamy Tomato Basil Soup',
            'category'   => 'soups',
            'image'      => 'https://images.unsplash.com/photo-1547592166-23ac45744acd',
            'imageAlt'   => 'A bowl of smooth tomato soup topped with fresh herbs',
            'excerpt'    => 'Roasted tomatoes, sweet onion and a splash of cream, blended silky smooth. Perfect with a grilled cheese.',
            'difficulty' => 'Easy',
            'servings'   => 4,
            'total'      => 45,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'creamy tomato basil soup soups roasted tomatoes, sweet onion and a splash of cream, blended silky smooth. perfect with a grilled cheese. vegetarian freezer friendly comfort food ripe plum tomatoes, halved chopped garlic, peeled olive oil vegetable stock heavy cream fresh basil leaves sugar, if needed salt and black pepper',
        ],
        'farfalle-al-pomodoro' => [
            'slug'       => 'farfalle-al-pomodoro',
            'title'      => 'Farfalle with Blistered Cherry Tomatoes',
            'category'   => 'pasta',
            'image'      => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601',
            'imageAlt'   => 'Bow tie pasta tossed with cherry tomatoes and fresh basil leaves',
            'excerpt'    => 'Sweet cherry tomatoes cooked down with garlic and good olive oil until they burst into a sauce. Ready in 25 minutes.',
            'difficulty' => 'Easy',
            'servings'   => 4,
            'total'      => 25,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'farfalle with blistered cherry tomatoes pasta sweet cherry tomatoes cooked down with garlic and good olive oil until they burst into a sauce. ready in 25 minutes. vegetarian italian weeknight farfalle pasta cherry tomatoes extra virgin olive oil garlic, thinly sliced chilli flakes fresh basil leaves parmesan, finely grated salt and black pepper',
        ],
        'classic-spaghetti-carbonara' => [
            'slug'       => 'classic-spaghetti-carbonara',
            'title'      => 'Classic Spaghetti Carbonara',
            'category'   => 'pasta',
            'image'      => 'https://images.unsplash.com/photo-1612874742237-6526221588e3',
            'imageAlt'   => 'Creamy spaghetti carbonara with crispy pancetta and black pepper',
            'excerpt'    => 'Silky egg and Pecorino sauce, crispy guanciale and lots of black pepper. No cream needed.',
            'difficulty' => 'Medium',
            'servings'   => 4,
            'total'      => 25,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'classic spaghetti carbonara pasta silky egg and pecorino sauce, crispy guanciale and lots of black pepper. no cream needed. italian quick classic spaghetti guanciale or pancetta, cut into small strips   pecorino romano, finely grated, plus extra to serve freshly cracked black pepper salt',
        ],
        'rainbow-buddha-bowl' => [
            'slug'       => 'rainbow-buddha-bowl',
            'title'      => 'Rainbow Buddha Bowl',
            'category'   => 'salads',
            'image'      => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd',
            'imageAlt'   => 'A colourful bowl of roasted vegetables, chickpeas, greens and avocado',
            'excerpt'    => 'Roasted sweet potato, crispy chickpeas, crunchy veg and a creamy tahini dressing. Lunch that keeps you going.',
            'difficulty' => 'Easy',
            'servings'   => 2,
            'total'      => 45,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'rainbow buddha bowl salads & bowls roasted sweet potato, crispy chickpeas, crunchy veg and a creamy tahini dressing. lunch that keeps you going. vegan meal prep gluten free  cubed canned chickpeas, drained and dried olive oil smoked paprika cooked quinoa baby spinach grated sliced sliced  tahini lemon juice maple syrup warm water',
        ],
        'summer-garden-salad' => [
            'slug'       => 'summer-garden-salad',
            'title'      => 'Summer Garden Salad with Lemon Dressing',
            'category'   => 'salads',
            'image'      => 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe',
            'imageAlt'   => 'A fresh green salad with colourful vegetables in a white bowl',
            'excerpt'    => 'Crisp leaves, juicy tomatoes and crunchy seeds with a zingy lemon and honey dressing.',
            'difficulty' => 'Easy',
            'servings'   => 4,
            'total'      => 15,   // minutes, including any chill or marinate time
            'featured'   => false,
            'search'     => 'summer garden salad with lemon dressing salads & bowls crisp leaves, juicy tomatoes and crunchy seeds with a zingy lemon and honey dressing. vegetarian no cook gluten free  mixed salad leaves cherry tomatoes, halved sliced thinly sliced very thinly sliced toasted pumpkin seeds  extra virgin olive oil fresh lemon juice honey dijon mustard salt and black pepper',
        ],
        'lemon-herb-chicken-skewers' => [
            'slug'       => 'lemon-herb-chicken-skewers',
            'title'      => 'Grilled Lemon Herb Chicken Skewers',
            'category'   => 'mains',
            'image'      => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1',
            'imageAlt'   => 'Chicken skewers sizzling on a barbecue grill',
            'excerpt'    => 'Juicy chicken marinated in lemon, garlic and oregano, charred on the grill. A summer barbecue favourite.',
            'difficulty' => 'Easy',
            'servings'   => 4,
            'total'      => 87,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'grilled lemon herb chicken skewers main dishes juicy chicken marinated in lemon, garlic and oregano, charred on the grill. a summer barbecue favourite. high protein barbecue gluten free boneless chicken thighs, cut into chunks plain greek yogurt zested and juiced garlic, grated dried oregano smoked paprika olive oil salt fresh parsley and lemon wedges, to serve',
        ],
        'garlic-butter-steak' => [
            'slug'       => 'garlic-butter-steak',
            'title'      => 'Pan Seared Garlic Butter Steak',
            'category'   => 'mains',
            'image'      => 'https://images.unsplash.com/photo-1600891964092-4316c288032e',
            'imageAlt'   => 'Sliced seared steak served with crispy fries and herbs',
            'excerpt'    => 'A steakhouse quality crust, basted in foaming garlic and thyme butter. Date night, sorted.',
            'difficulty' => 'Medium',
            'servings'   => 2,
            'total'      => 20,   // minutes, including any chill or marinate time
            'featured'   => false,
            'search'     => 'pan seared garlic butter steak main dishes a steakhouse quality crust, basted in foaming garlic and thyme butter. date night, sorted. high protein gluten free date night about 3 cm thick neutral high heat oil unsalted butter garlic, lightly crushed fresh thyme or rosemary coarse salt and black pepper',
        ],
        'chicken-tikka-masala' => [
            'slug'       => 'chicken-tikka-masala',
            'title'      => 'Chicken Tikka Masala',
            'category'   => 'mains',
            'image'      => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641',
            'imageAlt'   => 'A bowl of creamy orange chicken curry garnished with fresh coriander',
            'excerpt'    => 'Charred, spiced chicken in a rich, creamy tomato sauce. Better than takeaway and ready in an hour.',
            'difficulty' => 'Medium',
            'servings'   => 4,
            'total'      => 60,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'chicken tikka masala main dishes charred, spiced chicken in a rich, creamy tomato sauce. better than takeaway and ready in an hour. gluten free family favourite spicy  boneless chicken thighs, cut into chunks plain yogurt garam masala ground cumin salt  butter or ghee finely chopped garlic, grated fresh ginger, grated garam masala ground turmeric kashmiri chilli powder canned crushed tomatoes heavy cream fresh coriander and basmati rice, to serve',
        ],
        'rich-chocolate-layer-cake' => [
            'slug'       => 'rich-chocolate-layer-cake',
            'title'      => 'Rich Chocolate Layer Cake',
            'category'   => 'desserts',
            'image'      => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587',
            'imageAlt'   => 'A slice of dark chocolate layer cake with glossy frosting',
            'excerpt'    => 'Deeply chocolatey, impossibly moist and covered in silky fudge frosting. The birthday cake everyone asks for.',
            'difficulty' => 'Medium',
            'servings'   => 12,
            'total'      => 60,   // minutes, including any chill or marinate time
            'featured'   => true,
            'search'     => 'rich chocolate layer cake desserts deeply chocolatey, impossibly moist and covered in silky fudge frosting. the birthday cake everyone asks for. vegetarian celebration baking  all purpose flour granulated sugar unsweetened cocoa powder baking soda baking powder salt  buttermilk vegetable oil vanilla extract hot brewed coffee  unsalted butter, softened icing sugar cocoa powder milk',
        ],
        'no-bake-blueberry-cheesecake' => [
            'slug'       => 'no-bake-blueberry-cheesecake',
            'title'      => 'No Bake Blueberry Cheesecake',
            'category'   => 'desserts',
            'image'      => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad',
            'imageAlt'   => 'A slice of creamy cheesecake with a glossy blueberry topping',
            'excerpt'    => 'A buttery biscuit base, a light vanilla cream cheese filling and a glossy blueberry topping.',
            'difficulty' => 'Easy',
            'servings'   => 10,
            'total'      => 391,   // minutes, including any chill or marinate time
            'featured'   => false,
            'search'     => 'no bake blueberry cheesecake desserts a buttery biscuit base, a light vanilla cream cheese filling and a glossy blueberry topping. vegetarian no bake make ahead  digestive biscuits or graham crackers unsalted butter, melted  full fat cream cheese, at room temperature icing sugar vanilla extract lemon juice double cream  fresh blueberries caster sugar lemon juice cornflour mixed with 1 tbsp water',
        ],
    ],
];
