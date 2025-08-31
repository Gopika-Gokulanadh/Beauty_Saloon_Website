<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "k&q";
    $conn=$loginid=$last_loginid=$name=$result_name=$subtotal="";
    $totalAmount=0;
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        } else {
            session_start();
            // Check if the seller ID is stored in the session
            if (!isset($_SESSION['user_id'])) {
                // Seller is not logged in, redirect to the login page
                header('Location: login.php');
                exit;
            }
            if (isset($_SESSION['user_id'])) {
              $user_id = $_SESSION['user_id'];
              
                // Fetching last login id
                $name_query = "SELECT LoginUsername, loginid FROM login WHERE loginid = (SELECT MAX(loginid) FROM login WHERE user_id = $user_id)";
                $result_name = mysqli_query($conn, $name_query);

                if (!$result_name) {
                    // Error handling
                    echo "Error: " . mysqli_error($conn);
                } else {
                    // Check if any row is returned
                    if (mysqli_num_rows($result_name) > 0) {
                        // Fetch the row and assign loginid to $last_loginid
                        $row = mysqli_fetch_assoc($result_name);
                        $last_loginid = $row['loginid'];
                        // You can also fetch the username if needed
                        $name = $row['LoginUsername'];
    } else {
        echo "No rows found for the current user.";
    }
}




          } else {
              echo  'user_id session variable is not set';
          }
          
    
            //To fetch last entered user's name.
            $name="SELECT LoginUsername FROM login where loginid=$last_loginid";
        $result_name = mysqli_query(mysqli_connect($servername, $username, $password, $dbname), $name);

        if ($result_name && $row = mysqli_fetch_assoc($result_name)) {
            $name = $row['LoginUsername'];
        }
        else{
            $hasError=true;
        }

        //fetch necessary details from the menservicetable
        $details = "SELECT * FROM Product";
        $result = mysqli_query($conn, $details);

        // Check if there are any rows returned
        if (mysqli_num_rows($result) > 0) {
            // Loop through each row
            while ($row = mysqli_fetch_assoc($result)) {
              $pname=$row['product_name'];
              $pid=$row['p_id'];
              $prate=$row['product_price'];

            }
          }
          else {
            // If no rows found
            echo "No services found.";
        }


        //To put data into selected services table.
        // Check if the form is submitted
 // Check if the form is submitted
 if (isset($_POST['place'])) {
    $deliver_to = $_POST['deliver_to'];
    $delivery_address = $_POST['delivery_address'].','.$_POST['pincode'];
    $email = $_POST['email'];
    $mob=$_POST['mobile'];
      $_SESSION['deliver_to'] = $deliver_to;
     $_SESSION['delivery_address'] = $delivery_address;
     $_SESSION['email'] = $email;
     $_SESSION['mobile']=$mob;
    // Get the delivery details from the session
    $deliverTo = $_SESSION['deliver_to'];
    $deliveryAddress = $_SESSION['delivery_address'];
    $deliveryEmail = $_SESSION['email'];
    $mob=$_SESSION['mobile'];
   // Get the payment method from the form
   $paymentMethod = $_POST['paymentMethod'];
   $insertOrderQuery = "INSERT INTO orders (deliver_to, delivery_address, d_email,mobileno,user_id) VALUES (?,?,?,?,?)";
   $stmt = $conn->prepare($insertOrderQuery);
    $stmt->bind_param("sssii", $deliverTo, $deliveryAddress, $deliveryEmail,$mob,$user_id);
    $stmt->execute();

    // Check if the order insertion was successful
    if ($stmt->affected_rows > 0) {
        // Get the newly inserted order ID
        $orderID = $stmt->insert_id;

        // Get the total amount from the session
        $totalAmount = $_SESSION['total_amount'];

        // Update the order ID in the cart table and adjust product quantity
        $cartItems = $_SESSION['cart_items'];
        foreach ($cartItems as $cartItem) {
            $cartID = $cartItem['cart_id'];
            $quantity = $cartItem['quantity'];

            // Get product ID from the cart
            $getProductIDQuery = "SELECT prod_id FROM cart WHERE c_id = ?";
            $stmt = $conn->prepare($getProductIDQuery);
            $stmt->bind_param("i", $cartID);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $productID = $row['prod_id'];

            // Update order ID in the cart table
            $updateCartQuery = "UPDATE cart SET order_id = ? WHERE c_id = ?";
            $stmt = $conn->prepare($updateCartQuery);
            $stmt->bind_param("ii", $orderID, $cartID);
            $stmt->execute();

            // Deduct product quantity from the product table
            $updateProductQuery = "UPDATE product SET product_qty = product_qty - ? WHERE p_id = ?";
            $stmt = $conn->prepare($updateProductQuery);
            $stmt->bind_param("ii", $quantity, $productID);
            $stmt->execute();

            // Check for errors in SQL execution
            if ($stmt->error) {
                echo "Error updating product quantity: " . $stmt->error;
                // Rollback transaction if needed
                // Perform necessary error handling
            }
        }
                // Insert payment details into the payment table
                $insertPaymentQuery = "INSERT INTO payment (user_id, amount, method, order_id) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($insertPaymentQuery);
                $stmt->bind_param("idsi", $user_id, $totalAmount, $paymentMethod, $orderID);
                $stmt->execute();
        
                // Check if the payment insertion was successful
                if ($stmt->affected_rows > 0) {
                    // Clear the cart session
                    unset($_SESSION['cart_items']);
                    unset($_SESSION['total_amount']);
        
                    // Determine the URL based on the payment method
            $redirectURL = '';
            if ($paymentMethod === 'COD') {
                $redirectURL = 'successCOD.php'; // Replace 'successCOD.php' with your COD success page URL
            } elseif ($paymentMethod === 'UPI') {
                $redirectURL = 'successUPI.php'; // Replace 'successUPI.php' with your UPI success page URL
            }

            // Redirect to the appropriate confirmation page
            header("Location: $redirectURL");
            exit();
        } else {
            echo "Error inserting payment details: " . $stmt->error;
        }
    } else {
        echo "Error inserting order details: " . $stmt->error;
    }
            // Close the statement
            $stmt->close();

 }

        //for logout button
        if (isset($_POST['logout'])) {
            // Unset all session variables
            session_unset();
        
            // Destroy the session
            session_destroy();
        
            // Redirect to the login page after logout
            header('Location: home.php');
            //echo "<script>window.location='login.php';alert('You have been Logged Out!'); </script>";
            exit;
        }
    }mysqli_close($conn);
    ?>