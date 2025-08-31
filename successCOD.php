<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>
    <link rel="stylesheet" href="aboutstyle.css">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="MediaQuery.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="servicestyle2.css">
    <link rel="stylesheet" href="delivarydetails.css">
    <link rel="stylesheet" href="orderConfirmation.css">
    <!-- Fontawesome Link for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
  <style>
    .portfolio {
  padding: 40px 20px;
  text-align: center;
  margin-top:200px;
}

.portfolio h2 {
  font-size: 2em;
  margin-bottom: 20px;
}

.portfolio p {
  font-size: 1.1em;
  color: #666;
  margin-bottom: 40px;
}

.cards {
  list-style: none;
  padding: 0;
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
}

.card {
  width:200px;
  height:auto;
  margin: 20px;
  padding: 20px;
  background-color: #fff;
  border-radius: 10px;
  box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-10px);
}

.card img {
  width: 100%;
  height: auto;
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 20px;
}

.card h3 {
  font-size: 1.5em;
  color: #333;
}

.card p {
  font-size: 1.1em;
  color: #666;
}
.add{
   display: inline-block;
   background: #2b2b28;
   padding:10px;
   color: #fff;
   justify-content: center;
   border: transparent; 
   width: 150px;
   letter-spacing: 1px;
   font-weight: 500;
   border:#fff solid 1px;
}

.btnlogout {
            text-decoration: none;
            display: inline-block;
            background: transparent;
            padding: 10px;
            color: #fff;
            justify-content: center;
            border: transparent;
            width: 100px;
            font-weight: 500;
            border-radius: 20px;
            }
.header ul li a:hover,
 .header ul li #active
 {
    background: #fff;
    color:#2b2b28;
  
 }
 .input-boxs-total{
    display: none;
 }
 .booking{
    justify-content: center;
    text-align: center;
 }
   /* Table styles */
   table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #d4af37; /* Different color for table headers */
            color: white;
            font-weight: bold;
            text-align: left;
            padding: 8px;
        }

        td, th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        /* Hover effect for table rows */
        tr:hover {
            background-color: #f5f5f5;
        }

        /* Hover effect for table columns */
        td:hover {
            background-color: #e5e5e5;
        }

        /* Strong style for total row */
        tr.total-row td {
            font-weight: bold;
        }
h2{
    text-align:center;
}
.wrapper{
  max-width: 430px;
  width: 100%;
  background: #fff;
  padding: 34px;
  border-radius: 6px;
  box-shadow: 0 5px 10px rgba(0,0,0,0.2);
  margin-left:450px;
}

@media screen and (max-width: 768px) {
.wrapper {
  max-width: 90%; /* Adjust width for smaller screens */
   margin: 0 auto; /*Center align the form */
  padding: 20px; /* Add padding for better spacing */
  margin-left: 0px;
}
}
  </style>
  </head>
  <body>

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
    $delivery_address = $_POST['delivery_address'];
    $email = $_POST['email'];
    $_SESSION['deliver_to'] = $deliver_to;
    $_SESSION['delivery_address'] = $delivery_address;
    $_SESSION['email'] = $email;
    

}
$deliverTo = $_SESSION['deliver_to'];
    $deliveryAddress = $_SESSION['delivery_address'];
    $deliveryEmail = $_SESSION['email'];
    $mob=$_SESSION['mobile'];

    $sql = "SELECT * FROM orders WHERE user_id=$user_id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row= mysqli_fetch_assoc($result);
        $delivary_date = $row['delivery_date'];
        $order_date = $row['order_date'];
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
    
    ?>
    <!--header navbar-->
    <p id="para" style="background-color: black;">
        <a href="#"><i class='bx bxs-user-check' style="color:lightgreen;"></i><?php echo "Hi $name !";?></a>
        <br><br>
    </p>
    <div class="aboutbg">
        <div class="header">
            <img src="img/kqlogowhite.png"><p class="logo"></p>
            <div class="navbar">
    <div class="menu-icon" id="menu-icon"><i class="bx bx-menu"></i></div>
    <div class="menu-items">
        <ul>
            <li><a href="home.html">Home</a></li>
            <li><a href="home2.php" >About</a></li>
            <!-- Move the dropdown content inside the dropdown item -->
            <li class="dropdown">
                <a href="#" class="dropbtn" class="active">Services <i class='bx bx-caret-down'></i></a>
                <ul id="services-dropdown" class="dropdown-content">
                    <li><a href="directmenservices.php" class="active" >For Men</a></li>
                    <li><a href="directwomenservices.php">For Women</a></li>
                    <li><a href="#">Common Services</a></li>
                </ul>
            </li>
            <li><a href="productsdisplay.php">Products</a></li>
            <li><a href="contact.php">Feedback & Contact</a></li>
            <li>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <button class="btnlogout" type="submit" name="logout">Logout</button>
    </form>
</li>

        </ul>
        <div class="service-button">
        <form method="post" id="selectedServicesForm" action="bookappointment.php">
            <!-- Hidden input field to store selected services -->
            <input type="hidden" name="selectedServices">
            <button type="submit" name="selectedServices">BOOK NOW</button>
        </form>
        </div>
    </div>
</div>
</div>

        <!--end navbar-->
  <div class="appointment-confirm-content">
    <div class="thankyou">Thank you for your Order.</div>
    <div class="appointment-content">Your Order details are:</div>
    <div class="ap-details">Order ID:</div><div class="cus-details"><?php echo $last_loginid?></div>
    <div class="ap-details">FullName:</div><div class="cus-details"><?php echo $deliverTo?></div>
    <div class="ap-details">Delivary Address:</div><div class="cus-details"><?php echo $deliveryAddress?></div>
    <div class="ap-details">Mobile No:</div><div class="cus-details"><?php echo $mob?></div>
    <div class="ap-details">Order Date:</div><div class="cus-details"><?php echo $order_date?></div>
    <div class="ap-details">Expected Delivary Date:</div><div class="cus-details"><?php echo $delivary_date?></div>
    <div class="ap-details"> We have successfully received your details.Please check your email about further details related to order delivary.
</div>
<?php }?>
  </body>
  </html>