<?php
// Seed demo data.  Usage:  php seed.php   (run after importing schema.sql)
if (PHP_SAPI !== 'cli') {
    exit("Run from the command line: php seed.php\n");
}
require __DIR__ . '/includes/bootstrap.php';

$pdo = db();
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
foreach (['reports', 'favourites', 'discount_codes', 'addresses', 'messages', 'threads', 'order_items',
          'orders', 'cart_items', 'reviews', 'listing_images', 'listings', 'categories', 'users'] as $t) {
    $pdo->exec("TRUNCATE TABLE $t");
}
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

foreach (glob(__DIR__ . '/uploads/seed_*.svg') as $f) {
    unlink($f);
}

// ---- users ---------------------------------------------------------------
$users = [
    'admin' => ['Ada Admin',    'admin@market.local',  'Admin123!',    'admin',  'Keeps the marketplace tidy.'],
    'sam'   => ['Sam Seller',   'sam@market.local',    'Password123!', 'seller', 'Tech and gadgets, honestly described. Fast replies!'],
    'priya' => ['Priya Patel',  'priya@market.local',  'Password123!', 'seller', 'Furniture, home decor and the occasional vintage find.'],
    'alice' => ['Alice Buyer',  'alice@market.local',  'Password123!', 'buyer',  'Always hunting for a bargain.'],
    'bob'   => ['Bob Browser',  'bob@market.local',    'Password123!', 'buyer',  null],
    'carla' => ['Carla Cruz',   'carla@market.local',  'Password123!', 'buyer',  'Cyclist and book lover.'],
];
$uid = [];
foreach ($users as $key => [$name, $email, $pw, $role, $bio]) {
    $uid[$key] = user_create($name, $email, $pw, $role);
    if ($bio) q('UPDATE users SET bio=? WHERE id=?', [$bio, $uid[$key]]);
}

// ---- categories ----------------------------------------------------------
$cats = ['Electronics' => ['📱', '#4f46e5', '#7c3aed'], 'Furniture' => ['🛋️', '#0d9488', '#14b8a6'],
         'Clothing' => ['👕', '#db2777', '#f472b6'], 'Vehicles' => ['🚲', '#ea580c', '#fb923c'],
         'Home & Garden' => ['🪴', '#16a34a', '#4ade80'], 'Sports' => ['⚽', '#2563eb', '#60a5fa'],
         'Books' => ['📚', '#b45309', '#fbbf24'], 'Toys & Games' => ['🧸', '#9333ea', '#c084fc']];
$cid = [];
foreach ($cats as $name => [$icon]) {
    q('INSERT INTO categories (name, icon) VALUES (?,?)', [$name, $icon]);
    $cid[$name] = (int)$pdo->lastInsertId();
}

/** Write a gradient SVG placeholder photo and return its filename. */
function placeholder(string $key, string $icon, string $c1, string $c2, int $variant): string
{
    $file = "seed_{$key}_{$variant}.svg";
    $angle = [[0, 0, 1, 1], [1, 0, 0, 1], [0, 1, 1, 0]][$variant % 3];
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600">
  <defs><linearGradient id="g" x1="{$angle[0]}" y1="{$angle[1]}" x2="{$angle[2]}" y2="{$angle[3]}">
    <stop offset="0" stop-color="$c1"/><stop offset="1" stop-color="$c2"/></linearGradient></defs>
  <rect width="800" height="600" fill="url(#g)"/>
  <circle cx="650" cy="110" r="150" fill="#fff" opacity=".12"/><circle cx="120" cy="540" r="190" fill="#fff" opacity=".10"/>
  <text x="400" y="360" font-size="220" text-anchor="middle">$icon</text>
</svg>
SVG;
    file_put_contents(__DIR__ . "/uploads/$file", $svg);
    return $file;
}

// ---- listings ------------------------------------------------------------
// [seller, category, title, description, price, qty, condition, location, photos]
$listings = [
    ['sam', 'Electronics', 'iPhone 13, 128GB – Midnight', "Well looked after, battery health 91%. Comes with original box and a new charging cable. Factory unlocked.\nNo scratches on the screen (always had a protector).", 420, 1, 'good', 'Dublin 2', 2],
    ['sam', 'Electronics', 'Sony WH-1000XM4 Headphones', 'Best-in-class noise cancelling. Includes case and cable. Ear pads recently replaced.', 135, 2, 'like new', 'Dublin 8', 1],
    ['sam', 'Electronics', 'Mechanical Keyboard (Brown switches)', 'Compact 75% layout, hot-swappable, RGB. Barely used – I went back to a laptop keyboard.', 60, 3, 'like new', 'Dublin 4', 1],
    ['sam', 'Electronics', 'Nintendo Switch OLED + 2 games', 'Console, dock, two joy-cons, and Mario Kart + Zelda. Works perfectly.', 275, 1, 'good', 'Dublin 2', 2],
    ['sam', 'Electronics', '27" 4K Monitor', 'IPS panel, USB-C power delivery. Selling as I upgraded. Collection only.', 210, 1, 'good', 'Dublin 6', 1],
    ['priya', 'Furniture', 'Mid-century Oak Coffee Table', 'Solid oak, tapered legs, a few honest marks that add character. 110 x 60 cm.', 140, 1, 'good', 'Cork City', 2],
    ['priya', 'Furniture', 'Grey 3-Seater Sofa', 'Comfortable and clean, pet-free and smoke-free home. Removable washable covers.', 320, 1, 'good', 'Cork City', 2],
    ['priya', 'Furniture', 'Ergonomic Office Chair', 'Adjustable lumbar support and arms. Mesh back. Great condition.', 95, 2, 'like new', 'Cork City', 1],
    ['priya', 'Home & Garden', 'Large Monstera Plant', 'Healthy two-year-old monstera in a ceramic pot. Pot included.', 35, 4, 'new', 'Cork City', 1],
    ['priya', 'Home & Garden', 'Set of 4 Ceramic Planters', 'Hand-glazed in sage green with drainage holes and saucers.', 28, 5, 'new', 'Galway', 1],
    ['priya', 'Clothing', 'Vintage Leather Jacket (M)', "1990s biker style, butter-soft leather. Fits a size M/L.\nA classic that only gets better with age.", 120, 1, 'fair', 'Galway', 2],
    ['sam', 'Vehicles', 'Commuter Road Bike – 54cm', 'Aluminium frame, Shimano 105 groupset, recently serviced. New tyres.', 380, 1, 'good', 'Dublin 7', 2],
    ['sam', 'Sports', 'Adjustable Dumbbell Set (2–24kg)', 'Space-saving pair that replaces 15 weights. Used for one winter.', 150, 1, 'like new', 'Dublin 3', 1],
    ['priya', 'Sports', 'Yoga Mat + Blocks Bundle', 'Thick non-slip mat, two cork blocks and a strap.', 25, 6, 'new', 'Cork City', 1],
    ['priya', 'Books', 'Classic Sci-Fi Paperback Bundle (10)', 'Asimov, Le Guin, Clarke and more. Some wear on the spines, all very readable.', 30, 1, 'good', 'Galway', 1],
    ['sam', 'Books', 'Programming Books: PHP & MySQL', 'Three practical books, great for beginners. Highlighted pages in one.', 22, 1, 'fair', 'Dublin 2', 1],
    ['priya', 'Toys & Games', 'LEGO Classic Brick Box (1500 pcs)', 'Complete bucket of assorted bricks, washed and sorted. Hours of fun.', 45, 2, 'good', 'Cork City', 1],
    ['sam', 'Toys & Games', 'Catan Board Game', 'Base game, all pieces present. Played a handful of times.', 24, 1, 'like new', 'Dublin 4', 1],
];
$lid = [];
$descIdx = 0;
foreach ($listings as $i => [$seller, $cat, $title, $desc, $price, $qty, $cond, $loc, $photos]) {
    q('INSERT INTO listings (seller_id, category_id, title, description, price, quantity, item_condition, location, created_at)
       VALUES (?,?,?,?,?,?,?,?, NOW() - INTERVAL ? HOUR)',
        [$uid[$seller], $cid[$cat], $title, $desc, $price, $qty, $cond, $loc, ($i + 1) * 7]);
    $lid[$i] = (int)$pdo->lastInsertId();
    [$icon, $c1, $c2] = $cats[$cat];
    for ($p = 0; $p < $photos; $p++) {
        listing_add_image($lid[$i], placeholder("l{$lid[$i]}", $icon, $c1, $c2, $p));
    }
}

// ---- reviews -------------------------------------------------------------
$reviews = [
    [0, 'alice', 5, 'Exactly as described, super smooth handover. Would buy from Sam again!'],
    [0, 'bob',   4, 'Great phone, battery slightly worse than I hoped but fair price.'],
    [1, 'carla', 5, 'Noise cancelling is unreal. Seller was friendly and quick.'],
    [5, 'alice', 5, 'Gorgeous table, looks even better in person.'],
    [6, 'bob',   3, 'Comfy sofa but a little bigger than I expected – measure first!'],
    [11, 'carla', 5, 'Rides like a dream. Thanks Sam!'],
    [8, 'alice', 4, 'Healthy plant, arrived with a new leaf unfurling.'],
];
foreach ($reviews as [$li, $who, $rating, $body]) {
    review_add($lid[$li], $uid[$who], $rating, $body);
}

// ---- featured listings -----------------------------------------------------
listing_set_featured($lid[0], true);  // iPhone 13
listing_set_featured($lid[6], true);  // Grey 3-seater sofa

// ---- favourites --------------------------------------------------------
favourite_toggle($uid['bob'], $lid[0]);    // Bob ♥ the iPhone
favourite_toggle($uid['bob'], $lid[11]);   // Bob ♥ the road bike
favourite_toggle($uid['carla'], $lid[8]);  // Carla ♥ the monstera plant

// ---- discount codes ------------------------------------------------------
discount_create($uid['sam'], 'SAM10', 10, null);
discount_create($uid['priya'], 'PRIYA15', 15, 5);

// ---- saved addresses -----------------------------------------------------
address_create($uid['alice'], ['label' => 'Home', 'line1' => '12 Grafton Street', 'line2' => '', 'city' => 'Dublin', 'postcode' => 'D02 X285', 'country' => 'Ireland', 'is_default' => true]);
address_create($uid['bob'], ['label' => 'Home', 'line1' => '4 Shop Street', 'line2' => '', 'city' => 'Galway', 'postcode' => 'H91 FK02', 'country' => 'Ireland', 'is_default' => true]);
$carlaAddr = address_create($uid['carla'], ['label' => 'Home', 'line1' => '88 Patrick Street', 'line2' => 'Apt 3', 'city' => 'Cork', 'postcode' => 'T12 R2W1', 'country' => 'Ireland', 'is_default' => true]);

// ---- an order (Alice bought headphones + a planter set, standard checkout) ----
$pdo->prepare('INSERT INTO cart_items (user_id, listing_id, quantity) VALUES (?,?,?)')->execute([$uid['alice'], $lid[1], 1]);
$pdo->prepare('INSERT INTO cart_items (user_id, listing_id, quantity) VALUES (?,?,?)')->execute([$uid['alice'], $lid[9], 2]);
$orderId = order_create_from_cart($uid['alice'], null, null, 'standard');
order_set_status($orderId, 'shipped');

// ---- a second order (Carla buys a keyboard with her wallet + Sam's discount code) ----
$pdo->prepare('INSERT INTO cart_items (user_id, listing_id, quantity) VALUES (?,?,?)')->execute([$uid['carla'], $lid[2], 1]);
order_create_from_cart($uid['carla'], $carlaAddr, 'SAM10', 'wallet');

// ---- a message thread ----------------------------------------------------
$t = thread_get_or_create($lid[0], $uid['bob'], $uid['sam']);
message_add($t, $uid['bob'], 'Hi Sam, is the iPhone 13 still available?');
message_add($t, $uid['sam'], 'Hi Bob! Yes it is. Happy to meet in town this week.');
message_add($t, $uid['bob'], 'Great, would $400 work?');
thread_mark_read($t, $uid['sam']);   // Sam has read Bob's messages; Bob has one unread reply

// ---- a report to moderate ------------------------------------------------
report_create($uid['carla'], 'listing', $lid[15], 'Seems overpriced for the condition – possibly misleading.');
report_create($uid['alice'], 'review', 5 /* Bob's sofa review */, 'Review is unhelpful and a bit rude.');

echo "Seeded " . count($users) . " users, " . count($cats) . " categories, " . count($listings) . " listings.\n\n";
echo "Demo logins\n";
foreach ($users as [$name, $email, $pw, $role]) {
    printf("  %-7s %-22s %s\n", $role, $email, $pw);
}
