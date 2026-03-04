<?php
include "connect.php";

$message = "";

// INSERT CUSTOMER
if(isset($_POST['add_customer'])){

    $first_name   = $_POST['first_name'];
    $last_name    = $_POST['last_name'];
    $phone_number = $_POST['phone_number'];

    $sql = "INSERT INTO customers (first_name, last_name, phone_number)
            VALUES ('$first_name', '$last_name', '$phone_number')";

    if($conn->query($sql) === TRUE){
        $message = "Customer added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}


// INSERT MENU ITEM
if(isset($_POST['add_item'])){

    $dish_name = $_POST['dish_name'];
    $price     = $_POST['price'];
    $category  = $_POST['category'];

    $sql = "INSERT INTO menuitems (dish_name, price, category)
            VALUES ('$dish_name', '$price', '$category')";

    if($conn->query($sql) === TRUE){
        $message = "Menu item added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}


// INSERT ORDER
if(isset($_POST['add_order'])){

    $customer_id = $_POST['customer_id'];
    $item_id     = $_POST['item_id'];
    $order_date  = date("Y-m-d H:i:s"); // automatic date
    $quantity    = $_POST['quantity'];

    $sql = "INSERT INTO orders (customer_id, item_id, order_date, quantity)
            VALUES ('$customer_id', '$item_id', '$order_date', '$quantity')";

    if($conn->query($sql) === TRUE){
        $message = "Order added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insert Data</title>
</head>
<body>

<h2>Add Customer</h2>
<form method="POST">
    First Name: <input type="text" name="first_name" required><br><br>
    Last Name: <input type="text" name="last_name" required><br><br>
    Phone: <input type="text" name="phone_number"><br><br>
    <button type="submit" name="add_customer">Add Customer</button>
</form>

<hr>

<h2>Add Menu Item</h2>
<form method="POST">
    Dish Name: <input type="text" name="dish_name" required><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    Category: <input type="text" name="category"><br><br>
    <button type="submit" name="add_item">Add Item</button>
</form>

<hr>

<h2>Add Order</h2>
<form method="POST">
    Customer ID: <input type="number" name="customer_id" required><br><br>
    Item ID: <input type="number" name="item_id" required><br><br>
    Quantity: <input type="number" name="quantity" required><br><br>
    <button type="submit" name="add_order">Add Order</button>
</form>

<br>
<h3><?php echo $message; ?></h3>

</body>
</html>