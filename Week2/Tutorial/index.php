<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <h2>Pragyan Gautam</h2>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <hr>

    <?php
    
    echo "<h2>task 1</h2>";
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];
    
    foreach ($categories as $value) {
        echo $value . "<br>";
    }
    echo "<hr>";

    
    echo "<h2>task2</h2>";
    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";
    echo "<hr>";

    
    $products = [
        ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
        ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
        ["id" => 103, "name" => "HP Laptop", "category" => "Laptops", "price" => 75000, "stock" => 5],
        ["id" => 104, "name" => "Samsung Phone", "category" => "Phones", "price" => 35000, "stock" => 8],
        ["id" => 105, "name" => "Headphones", "category" => "Audio", "price" => 1500, "stock" => 20]
    ];

    
    echo "<h2>task3</h2>";
    foreach ($products as $productKey => $productVal) {
        echo "<h3>Product " . ($productKey + 1) . "</h3>";

        foreach ($productVal as $key => $value) {
            echo "{$key} : {$value}<br>";
        }

        echo "<hr>";
    }

    
    echo "<h2>Exercise 5: Products Priced Over Rs. 500</h2>";
    $filtered = array_filter($products, fn($value) => $value['price'] > 500);

    foreach ($filtered as $productKey => $productVal) {
        echo "<h3>Product " . ($productKey + 1) . "</h3>";

        foreach ($productVal as $key => $value) {
            echo "{$key} : {$value}<br>";
        }

        echo "<hr>";
    }

    echo "<h2>Exercise 6: Low Stock Products (Below 10)</h2>";
    $filterforstock = array_filter($products, fn($value) => $value['stock'] < 10);

    foreach ($filterforstock as $productVal) {
        echo "Name: {$productVal['name']} | Stock: {$productVal['stock']}<br>";
    }
    echo "<hr>";

    
    echo "<h2>Exercise 7: All Product Names</h2>";
    $productNames = array_map(fn($value) => $value['name'], $products);

    foreach ($productNames as $name) {
        echo "{$name}<br>";
    }
    echo "<hr>";

   
    echo "<h2>Exercise 8: Formatted Product Strings</h2>";
    $displayStrings = array_map(fn($value) => "{$value['name']} - Rs. {$value['price']}", $products);

    foreach ($displayStrings as $itemString) {
        echo "{$itemString}<br>";
    }
    echo "<hr>";

    
    echo "<h2>Exercise 9: Total Inventory Value</h2>";
    $totalValue = array_reduce($products, fn($carry, $item) => $carry + ($item['price'] * $item['stock']), 0);

    echo "Total Stock Value: Rs. {$totalValue}<br>";
    echo "<hr>";

   
    echo "<h2>Exercise 10: Products In Stock (Stock > 0)</h2>";
    $inStockCount = array_reduce($products, fn($count, $item) => $item['stock'] > 0 ? $count + 1 : $count, 0);

    echo "Total Products with Stock > 0: {$inStockCount}<br>";
    echo "<hr>";

    echo "<h2>Exercise 11: Reversed Catalogue</h2>";
    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $productKey => $productVal) {
        echo "<h3>Reversed Item " . ($productKey + 1) . "</h3>";

        foreach ($productVal as $key => $value) {
            echo "{$key} : {$value}<br>";
        }

        echo "<hr>";
    }
    ?>

</body>
</html>
