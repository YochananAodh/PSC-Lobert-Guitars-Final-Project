<?php
require 'db.php';

// Turn on error reporting so we can see what's happening
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // These 'real_escape_string' calls prevent apostrophes from breaking the code
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $price = mysqli_real_escape_string($conn, $_POST['p_price']);
    $variant = mysqli_real_escape_string($conn, $_POST['p_variant']);
    $img = mysqli_real_escape_string($conn, $_POST['p_img']);

    // Remove "RM" and commas so the database sees it as a pure number
    $clean_price = preg_replace('/[^0-9.]/', '', $price);

    $sql = "INSERT INTO cart (product_name, price, variation, image_path, quantity) 
            VALUES ('$name', '$clean_price', '$variant', '$img', 1)";

    if ($conn->query($sql) === TRUE) {
        echo "Success";
    } else {
        // This will now show up in your Console if the SQL fails
        echo "SQL Error: " . $conn->error;
    }
} else {
    echo "No POST data received";
}
?>