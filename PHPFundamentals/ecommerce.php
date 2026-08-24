<?php
/**
 * E-Commerce Website - Core PHP Functions
 * Demonstrates reusable functions, array manipulation, and string processing.
 */


/* =====================================================================
 * PART 1: REUSABLE FUNCTIONS
 * ===================================================================== */

/**
 * 1.1 - Calculates order total (price * quantity) plus 10% sales tax.
 * Pulled out as its own function so every place in the app that needs a
 * final checkout total (cart page, receipt, order confirmation email)
 * uses the same math and the tax rate only has to change in one place.
 */
function calculateTotal($price, $quantity) {
    $subtotal = $price * $quantity;
    $tax = $subtotal * 0.10; // 10% sales tax is applied to the subtotal, not per-unit
    return $subtotal + $tax;
}

/**
 * 1.2 - Trims extra spaces, capitalizes each word, and caps length at 50 chars.
 * Product names often come from user input or CSV/supplier feeds, which are
 * messy (extra whitespace, inconsistent casing). Normalizing here means the
 * rest of the site can trust that any name it displays is already clean,
 * and the 50-char cap keeps names from breaking card/table layouts.
 */
function formatProductName($name) {
    // Collapse runs of whitespace and drop leading/trailing spaces before
    // doing anything else, so word-splitting logic below isn't thrown off
    $name = preg_replace('/\s+/', ' ', trim($name));
    // Normalize casing first (strtolower) so ucwords gives a consistent
    // "Title Case" regardless of how the input was originally typed
    $name = ucwords(strtolower($name));
    // Truncate rather than reject the name outright, so a too-long name
    // still displays (just shortened) instead of breaking the page
    if (strlen($name) > 50) {
        $name = substr($name, 0, 50);
    }
    return $name;
}

/**
 * 1.3 - Applies a percentage discount to a price and returns the final price.
 * Kept generic (any price, any percent) rather than hardcoded to one sale,
 * so it can be reused for seasonal sales, coupon codes, or clearance pricing.
 */
function calculateDiscount($price, $discountPercent) {
    $discountAmount = $price * ($discountPercent / 100);
    return $price - $discountAmount;
}

echo "=== PART 1: REUSABLE FUNCTIONS ===\n";
echo "calculateTotal(19.99, 3) => $" . number_format(calculateTotal(19.99, 3), 2) . "\n";
echo "formatProductName('  wireless   mouse  ') => '" . formatProductName("  wireless   mouse  ") . "'\n";
echo "calculateDiscount(200, 15) => $" . number_format(calculateDiscount(200, 15), 2) . "\n\n";


/* =====================================================================
 * PART 2: ARRAY MANIPULATION
 * ===================================================================== */

echo "=== PART 2: ARRAY MANIPULATION ===\n";

/* --- 2.1 Product list: display, remove duplicates, sort by price --- */

// A duplicate "Wireless Mouse" entry is included on purpose, to simulate
// what happens when the same product gets imported twice (e.g. from a
// supplier feed that re-sends items, or a customer double-submitting a form)
$products = [
    ["name" => "Wireless Mouse", "price" => 25.99],
    ["name" => "Keyboard", "price" => 45.50],
    ["name" => "Wireless Mouse", "price" => 25.99], // duplicate
    ["name" => "Monitor", "price" => 199.99],
    ["name" => "USB Cable", "price" => 9.99],
];

echo "-- 2.1 Product Catalog --\n";

// array_unique() can't compare arrays directly, so each product is
// serialized to a string first (making it comparable), deduplicated,
// then unserialized back into its original array form
$uniqueProducts = array_map("unserialize", array_unique(array_map("serialize", $products)));
$uniqueProducts = array_values($uniqueProducts); // re-index after array_unique leaves gaps in the keys

// Sorting cheapest-first matches how shoppers usually want to browse
// a catalog, and lets a "sort by price" UI control reuse this logic
usort($uniqueProducts, function ($a, $b) {
    return $a["price"] <=> $b["price"];
});

foreach ($uniqueProducts as $product) {
    echo str_pad($product["name"], 20) . "$" . number_format($product["price"], 2) . "\n";
}
echo "\n";

/* --- 2.2 Apply 10% discount to all Electronics products --- */

$catalog = [
    ["name" => "Laptop", "category" => "Electronics", "price" => 999.99],
    ["name" => "Headphones", "category" => "Electronics", "price" => 79.99],
    ["name" => "Desk Lamp", "category" => "Home", "price" => 24.99],
    ["name" => "Smartphone", "category" => "Electronics", "price" => 699.99],
];

// Loop by reference (&$item) so the discount is written back into $catalog
// itself, instead of into a throwaway copy of each item that a normal
// foreach would give us -- this is what actually updates the "live" catalog
foreach ($catalog as &$item) {
    if ($item["category"] === "Electronics") {
        $item["price"] = calculateDiscount($item["price"], 10);
    }
}
// Unset the reference immediately after the loop; otherwise $item stays
// aliased to the last array element and could silently corrupt data if
// reused in a later foreach (a well-known PHP gotcha)
unset($item);

echo "-- 2.2 Prices After Electronics Sale --\n";
foreach ($catalog as $item) {
    echo str_pad($item["name"], 15) . str_pad($item["category"], 13) . "$" . number_format($item["price"], 2) . "\n";
}
echo "\n";

/* --- 2.3 Merge two supplier inventories, removing duplicates --- */

// Two suppliers can legitimately stock the same product (e.g. both carry
// "Mouse" and "Monitor"); merging without dedup would make it look like
// two separate SKUs are in stock when it's really one
$supplierA = ["Laptop", "Keyboard", "Mouse", "Monitor"];
$supplierB = ["Mouse", "Webcam", "Monitor", "Headphones"];

$combinedInventory = array_values(array_unique(array_merge($supplierA, $supplierB)));

echo "-- 2.3 Combined Inventory (no duplicates) --\n";
echo implode(", ", $combinedInventory) . "\n\n";


/* =====================================================================
 * PART 3: STRING MANIPULATION
 * ===================================================================== */

echo "=== PART 3: STRING MANIPULATION ===\n";

/* --- 3.1 Clean product descriptions/names --- */

// Simulates a description pulled from a filename/slug-style source
// (underscores instead of spaces, stray punctuation) that needs to be
// made presentable before it's shown to a customer
$rawDescription = "Premium_Leather_Wallet -- 100% Genuine!! Handmade_Product***";

// Lowercase first so casing is consistent regardless of the source format,
// then swap underscores for spaces since they were standing in for them
$cleanDescription = str_replace("_", " ", strtolower($rawDescription));
// Strip anything that isn't a letter, digit, or space -- removes stray
// punctuation/symbols that could look broken or unprofessional on the page
$cleanDescription = preg_replace('/[^a-z0-9\s]/', '', $cleanDescription);
// Stripping characters above can leave behind double spaces (e.g. where
// "--" used to be), so collapse and trim those before the final output
$cleanDescription = trim(preg_replace('/\s+/', ' ', $cleanDescription));

echo "-- 3.1 Sanitized Description --\n";
echo "Original: $rawDescription\n";
echo "Cleaned:  $cleanDescription\n\n";

/* --- 3.2 Analyze a product description --- */

/**
 * Surfaces simple readability/SEO signals for a listing: shoppers and
 * search engines both respond better to descriptions of reasonable length
 * that contain the product's key terms, so this flags both at a glance.
 */
function analyzeDescription($description) {
    $charCount = strlen($description);
    $wordCount = str_word_count($description);
    // stripos (case-insensitive) is used instead of strpos because a
    // keyword match shouldn't depend on capitalization ("Leather" should
    // count just as much as "leather")
    $keywordFound = stripos($description, "leather") !== false;

    echo "Description: \"$description\"\n";
    echo "Character count: $charCount\n";
    echo "Word count: $wordCount\n";
    echo ($keywordFound ? "Keyword found" : "Keyword not found") . "\n";
}

echo "-- 3.2 Description Analysis --\n";
analyzeDescription("This is a high-quality leather wallet with RFID protection.");
echo "\n";

/* --- 3.3 Format and process a customer review --- */

/**
 * Prepares a raw customer review for display: a short preview for list
 * views (so long reviews don't blow out the layout), a check for a
 * keyword that might be used for highlighting or moderation, and a
 * standard thank-you message appended for a consistent customer-facing tone.
 */
function processReview($review) {
    // Only the first 20 characters are needed for a list/preview context;
    // the "..." signals to the reader that the text continues
    $preview = substr($review, 0, 20) . "...";
    echo "Preview: $preview\n";

    // Case-insensitive search again, since a reviewer might type "Excellent"
    // at the start of a sentence and that should still count as a match
    $position = stripos($review, "excellent");
    if ($position !== false) {
        echo "'excellent' found at position: $position\n";
    } else {
        echo "'excellent' not found in review.\n";
    }

    // Appending rather than replacing keeps the customer's original words
    // intact while adding a consistent closing message site-wide
    $updatedReview = $review . " Thank you for your feedback!";
    echo "Full review: $updatedReview\n";
}

echo "-- 3.3 Customer Review Processing --\n";
processReview("Great product! Fast delivery and excellent service.");
