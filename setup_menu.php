<?php
require_once 'config.php';

// Menu items to insert
$menu_items = [
    // Coffee
    [1, 'Cappuccino', 'Espresso with steamed milk and foam', 4.80, 'Coffee'],
    [2, 'Flat White', 'Smooth espresso with steamed milk', 4.50, 'Coffee'],
    [3, 'Mocha', 'Espresso with chocolate and milk', 5.20, 'Coffee'],
    [4, 'Espresso', 'Rich and bold Italian coffee', 2.80, 'Coffee'],
    [5, 'Latte', 'Creamy espresso with steamed milk', 4.50, 'Coffee'],
    [6, 'Americano', 'Espresso with hot water', 3.20, 'Coffee'],
    
    // Food
    [7, 'Ham & Cheese Croissant', 'Buttery croissant with ham and cheese', 6.80, 'Food'],
    [8, 'Caesar Salad', 'Fresh romaine with caesar dressing', 7.50, 'Food'],
    [9, 'Veggie Wrap', 'Fresh vegetables in a soft wrap', 6.20, 'Food'],
    [13, 'Avocado Toast', 'Smashed avocado on sourdough bread', 7.20, 'Food'],
    [14, 'Breakfast Sandwich', 'Egg, bacon, and cheese on a roll', 6.50, 'Food'],
    [15, 'Chicken Panini', 'Grilled chicken with pesto and cheese', 7.80, 'Food'],
    
    // Sweet Treats
    [10, 'Chocolate Muffin', 'Rich chocolate muffin', 3.20, 'Sweet Treats'],
    [11, 'Chocolate Brownie', 'Fudgy chocolate brownie', 3.80, 'Sweet Treats'],
    [12, 'Cheesecake', 'Creamy New York style cheesecake', 5.20, 'Sweet Treats'],
    [16, 'Blueberry Muffin', 'Fresh blueberry muffin', 3.20, 'Sweet Treats'],
    [17, 'Cookie', 'Freshly baked chocolate chip cookie', 2.50, 'Sweet Treats'],
    [18, 'Croissant', 'Buttery French croissant', 2.80, 'Sweet Treats'],
];

$success_count = 0;
$error_count = 0;

foreach ($menu_items as $item) {
    $stmt = $conn->prepare("
        INSERT INTO Menu_Item (MenuItemID, Name, Description, Price, Category, Availability) 
        VALUES (?, ?, ?, ?, ?, TRUE)
        ON DUPLICATE KEY UPDATE 
            Name = VALUES(Name),
            Description = VALUES(Description),
            Price = VALUES(Price),
            Category = VALUES(Category)
    ");
    
    $stmt->bind_param("issds", $item[0], $item[1], $item[2], $item[3], $item[4]);
    
    if ($stmt->execute()) {
        $success_count++;
        echo "✓ Added/Updated: {$item[1]}<br>";
    } else {
        $error_count++;
        echo "✗ Error with: {$item[1]} - " . $stmt->error . "<br>";
    }
    
    $stmt->close();
}

echo "<br><strong>Summary:</strong><br>";
echo "Successfully processed: $success_count items<br>";
echo "Errors: $error_count items<br>";

if ($error_count === 0) {
    echo "<br><strong style='color: green;'>✓ All menu items are ready!</strong><br>";
    echo "<a href='menu.php'>Go to Menu</a>";
} else {
    echo "<br><strong style='color: red;'>✗ Some items had errors. Please check the output above.</strong>";
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Setup - Coffee House</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #ffe2b6;
        }
        h1 {
            color: #481f01;
        }
    </style>
</head>
<body>
    <h1>Menu Items Setup Complete</h1>
</body>
</html>
