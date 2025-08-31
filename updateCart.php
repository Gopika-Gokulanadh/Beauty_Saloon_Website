<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "k&q";
    $conn=$loginid=$last_loginid=$name=$result_name="";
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

//to update the new quantity in the cart table.
 // Check if the form is submitted
 if (isset($_POST['update'])) {
  // Capture the service details of the selected service
 
  $cartId = $_POST['cartId'];
  $newQuantity = $_POST['newQuantity'];
  // Insert data into selected_service table
  $update = "UPDATE cart SET quantity = $newQuantity WHERE c_id = $cartId";

  if (mysqli_query($conn, $update)) {
    header("Location: ViewCart.php"); // Redirect to cart page after updating quantity
    exit();
} else {
    // Failed to update quantity
    echo "Failed to update quantity.";
}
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
           
        // Close the database connection
      }mysqli_close($conn);
    ?>