
<?php

function formatPrice($price) {
    return "Rs. " . $price;
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($p) use ($maxPrice) {
        return $p["price"] <= $maxPrice;
    });
}

?>
