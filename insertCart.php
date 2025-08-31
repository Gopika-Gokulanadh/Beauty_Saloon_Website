<?php
session_start(); // Start the session

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "k&q";

// Check if customer_id is set in the session
if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['login_id'])) {
    // Customer ID is set, proceed with adding item to cart
    if (isset($_POST['choose'])) {
        // Validate product ID
        $pname = $_POST['pname'];
        $pid = $_POST['pid'];
        $prate = $_POST['prate'];// Product ID from form

        // Validate and sanitize product ID
        if (!filter_var($pid, FILTER_VALIDATE_INT) === false) {
            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Retrieve customer ID from session
            $last_loginid = $_SESSION['login_id'];

            // Prepare SQL statement to insert item into cart
            $stmt = $conn->prepare("INSERT INTO cartz (prod_name, prod_id, prod_rate, quantity, order_id, user_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("siidii", $pname, $pid, $prate, 10, -1, $last_loginid);

            // Execute SQL statement
            if ($stmt->execute() === TRUE) {
                // Item added to cart successfully
                header("Location: ViewCart.php"); // Redirect to cart page after adding item
                exit();
            } else {
                // Failed to add item to cart
                echo "Failed to add item to cart.";
            }

            // Close statement and database connection
            $stmt->close();
            $conn->close();
        } else {
            // Invalid product ID
            echo "Invalid product ID.";
        }
    } else {
        // Invalid request method
        echo "Invalid request method.";
    }
} else {
    // Customer ID is not set in session
    echo "Customer ID not set.";
}
?>