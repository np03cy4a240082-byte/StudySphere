
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php

    echo "<h1>Exercise 1</h1>";

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    echo "<h1>Exercise 2</h1>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "<p>";
    echo $product["name"] . "<br>";
    echo $product["price"] . "<br>";
    echo $product["stock"];


    echo "<h1>Exercise 3</h1>";

    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"bike", "category"=>"Vehicle", "price"=>650000, "stock"=>5],
        ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>10],
        ["id"=>105, "name"=>"Smartphone", "category"=>"Phones", "price"=>200000, "stock"=>8]
    ];

    foreach ($products as $product) {
        echo "<p>";
        echo "ID: " . $product["id"] . "<br>";
        echo "Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br><br>";
    }


    echo "<h1>Exercise 5</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "price"=>850],
        ["name"=>"USB-C Cable", "price"=>350],
        ["name"=>"Laptop", "price"=>65000],
        ["name"=>"Headphones", "price"=>1500],
        ["name"=>"Smartphone", "price"=>25000]
    ];

    $result = array_filter($products, function($p) {
        return $p["price"] > 500;
    });

    foreach ($result as $p) {
        echo "<p>";
        echo "Name: " . $p["name"] . "<br>";
        echo "Price: " . $p["price"] . "<br><br>";
    }


    echo "<h1>Exercise 6</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "stock"=>12],
        ["name"=>"USB-C Cable", "stock"=>25],
        ["name"=>"Laptop", "stock"=>5],
        ["name"=>"Headphones", "stock"=>10],
        ["name"=>"Smartphone", "stock"=>8]
    ];

    $result = array_filter($products, function($p) {
        return $p["stock"] < 10;
    });

    foreach ($result as $p) {
        echo "<p>";
        echo "Name: " . $p["name"] . "<br>";
        echo "Stock: " . $p["stock"] . "<br><br>";
    }


    echo "<h1>Exercise 7</h1>";

    $products = [
        ["name"=>"Wireless Mouse"],
        ["name"=>"USB-C Cable"],
        ["name"=>"Laptop"],
        ["name"=>"Headphones"],
        ["name"=>"Smartphone"]
    ];

    $names = array_map(function($p) {
        return $p["name"];
    }, $products);

    foreach ($names as $name) {
        echo "<p>";
        echo $name . "<br>";
    }


    echo "<h1>Exercise 8</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "price"=>850],
        ["name"=>"USB-C Cable", "price"=>350],
        ["name"=>"Laptop", "price"=>65000],
        ["name"=>"Headphones", "price"=>1500],
        ["name"=>"Smartphone", "price"=>25000]
    ];

    $display = array_map(function($p) {
        return $p["name"] . " - Rs. " . $p["price"];
    }, $products);

    foreach ($display as $item) {
        echo "<p>";
        echo $item . "<br>";
    }


    echo "<h1>Exercise 9</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "price"=>850, "stock"=>12],
        ["name"=>"USB-C Cable", "price"=>350, "stock"=>25],
        ["name"=>"Laptop", "price"=>65000, "stock"=>5],
        ["name"=>"Headphones", "price"=>1500, "stock"=>10],
        ["name"=>"Smartphone", "price"=>25000, "stock"=>8]
    ];

    $total = array_reduce($products, function($sum, $p) {
        return $sum + ($p["price"] * $p["stock"]);
    }, 0);

    echo "Total Stock Value: Rs. " . $total;


    echo "<h1>Exercise 10</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "stock"=>12],
        ["name"=>"USB-C Cable", "stock"=>25],
        ["name"=>"Laptop", "stock"=>5],
        ["name"=>"Headphones", "stock"=>10],
        ["name"=>"Smartphone", "stock"=>8]
    ];

    $total = array_reduce($products, function($count, $p) {
        if ($p["stock"] > 0) {
            $count++;
        }
        return $count;
    }, 0);

    echo "Total products in stock: " . $total;


    echo "<h1>Exercise 11</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "price"=>850],
        ["name"=>"USB-C Cable", "price"=>350],
        ["name"=>"Laptop", "price"=>65000],
        ["name"=>"Headphones", "price"=>1500],
        ["name"=>"Smartphone", "price"=>25000]
    ];

    $reversed = array_reverse($products);

    echo "<h2>Reversed Product Catalogue</h2>";

    foreach ($reversed as $p) {
        echo $p["name"] . " - Rs. " . $p["price"] . "<br>";
    }

    echo "<h2>Original Product Catalogue</h2>";

    foreach ($products as $p) {
        echo $p["name"] . " - Rs. " . $p["price"] . "<br>";
    }


    // Load the function library
    require_once 'functions.php';


    echo "<h1>Exercise 12</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "price"=>850],
        ["name"=>"USB-C Cable", "price"=>350],
        ["name"=>"Laptop", "price"=>65000]
    ];

    foreach ($products as $p) {
        echo $p["name"] . " - " . formatPrice($p["price"]) . "<br>";
    }


    echo "<h1>Exercise 13</h1>";

    $products = [
        ["name"=>"Wireless Mouse", "price"=>850],
        ["name"=>"USB-C Cable", "price"=>350],
        ["name"=>"Laptop", "price"=>65000],
        ["name"=>"Headphones", "price"=>1500],
        ["name"=>"Smartphone", "price"=>25000]
    ];

    $result = getProductsUnderPrice($products, 1000);

    echo "<h2>Products Under Rs. 1000</h2>";

    foreach ($result as $p) {
        echo $p["name"] . " - Rs. " . $p["price"] . "<br>";
    }


    echo "<h1>Exercise 14</h1>";

    $products = [
        ['name' => 'Laptop', 'price' => 800],
        ['name' => 'Mouse', 'price' => 20],
        ['name' => 'Keyboard', 'price' => 50],
    ];

    $filteredProducts = getProductsUnderPrice($products, 100);

    foreach ($filteredProducts as $product) {
        echo $product['name'] . " - ";
        echo formatPrice($product['price']);
        echo "<br>";
    }

    ?>

</body>
</html>
