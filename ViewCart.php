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
    <title>Cart</title>
    <link rel="stylesheet" href="MediaQuery.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="servicestyle2.css">
    <!-- Fontawesome Link for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
  <style>
    .portfolio {
  padding: 40px 20px;
  text-align: center;
  margin-top:300px;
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

 /*for 2nd bar*/
 .header2{
   position: fixed;
   top: 200px;
   width: 100%;
   right:0;
   display: flex;
   justify-content: right;
   align-items: center;
   z-index: 1000;
   padding: 33px 9%;
   background: #fff;
   box-shadow: 2px 2px grey;
}
.header2 ul{
   display: flex;
   justify-content: center;
   align-items: center;
}
.header2 ul li{
   list-style: none;
   margin-left: 20px;
}
.header2 ul li a{
   text-decoration: none;
   padding: 6px 15px;
   color: black;
   border-radius: 20px;
   display: inline-block;

}
.header2 ul li a:hover,
 .header2 ul li a.active
 {
    background: black;
    color:#fff;
  
 }
 #menu-icon2{
   color: white;
   font-size: 35px;
   z-index: 10001;
   cursor: pointer;
}

/*chatgpt 2nd bar*/
.navbar2 {
   display: flex;
   align-items: center;
   justify-content: space-between;
}

.menu-items2 {
   display: flex;
   align-items: center;
}

.menu-items2 ul {
   list-style-type: none;
   margin: 0;
   padding: 0;
   display: flex;
}

.menu-items2 ul li {
   margin: 0 10px;
}
.menu-icon2 {
   display: none; /* Initially hide the menu icon */
}
  </style>
  </head>
  <body>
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


        //To put data into selected services table.
        // Check if the form is submitted
 // Check if the form is submitted
 if (isset($_POST['choose'])) {
  // Capture the service details of the selected service
  $pname = $_POST['pname'];
  $pid = $_POST['pid'];
  $prate = $_POST['prate'];

  // Insert data into selected_service table
  $insert = "INSERT INTO cart (prod_name, prod_id, prod_rate, quantity,order_id,user_id) VALUES ('$pname', '$pid', '$prate','10','-1', '$user_id')";

  if (mysqli_query($conn, $insert)) {
      echo "New record created successfully";
  } else {
      echo "Error: " . $insert . "<br>" . mysqli_error($conn);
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

<!--cart order and payment bar-->
<div class="header2">
    
            <div class="navbar">
    <div class="menu-icon2" id="menu-icon2"><i class="bx bx-menu"></i></div>
    <div class="menu-items2">
        <ul>
            <li><a href="ViewAppointments.php">View My Appointments <i class='bx bx-notepad'></i></a></li>  
            <li><a href="ViewCart.php">View Cart <i class='bx bx-cart'></i></a></li>
            <li><a href="order_items.php" >Orders <i class='bx bx-shopping-bag'></i></a></li>
        </ul>
    </div>
</div>
</div>
        <!--end navbar-->
  <section class="portfolio" id="portfolio">
      <h2>Your Cart</h2>
      <ul class="cards">
      <?php
        // Query to retrieve all rows from the table
        $query = "SELECT cart.c_id,product.p_id, product.product_name,product.product_description, product.product_price, product.image, product.min_stock,product.product_qty, cart.quantity 
        FROM Cart 
        INNER JOIN Product ON cart.prod_id = product.p_id 
        WHERE cart.user_id = $user_id and order_id=-1";
        $result = mysqli_query($conn, $query);

        // Check if there are any rows returned
        if (mysqli_num_rows($result) > 0) {
            // Loop through each row
            while ($row = mysqli_fetch_assoc($result)) {
                $remainingStock = $row['product_qty'] - $row['min_stock'];
                // Capture service details from the menServices table
                $pname = $row['product_name'];
                $pid = $row['p_id'];
                $prate = $row['product_price'];
                // Output HTML for card
                echo '<li class="card">';
                echo '<img src="img/' . $row['image'] . '" alt="' . $pname . '">';
                echo '<h3>' . $pname . '</h3>';
                echo '<p>' . $row['product_description'] . '</p>';
                echo '<p><b> Rate :' . $prate . 'Rs</b></p>';
                // Form for submitting service selection
                
                if ($row['quantity'] > $row['min_stock']) {
                  echo '<p style="color: red;">Out of Stock</p>';
                  echo '<form class="cart-form" action="deleteFromCart.php" method="post">';
                  echo '<input type="hidden" name="cartId" value="' . $row['c_id'] . '">';
                  echo '<button class="delete-button" type="submit" name="delete">Delete</button>';
                  echo '</form>';
                 
              } elseif ($remainingStock < 0) {
                  echo '<p style="color: red;">Requested stock is not available. Please choose a lesser amount.</p>';
                  // echo '<form class="cart-form" action="updateCart.php" method="post">';
                  // echo '<input type="hidden" name="cartId" value="' . $row['cart_id'] . '">';
                  // echo '<input class="quantity-input" type="number" name="newQuantity" value="' . $row['quantity'] . '" max="300" min="10">';
                  // echo '<button class="update-button" type="submit" name="update">Update Quantity</button>';
                  // echo '</form>';
                  echo '<form class="cart-form" action="deleteFromCart.php" method="post">';
                  echo '<input type="hidden" name="cartId" value="' . $row['c_id'] . '">';
                  echo '<button class="delete-button" type="submit" name="delete">Delete</button>';
                  echo '</form>';
              } else {
                  echo '<p>Quantity: ' . $row['quantity'] . '</p>';
              }
              echo '<div class="product-actions">';
              if ($remainingStock >= 0) {
                  echo '<form class="cart-form" action="updateCart.php" method="post">';
                  echo '<input type="hidden" name="cartId" value="' . $row['c_id'] . '">';
                  echo '<input class="quantity-input" type="number" name="newQuantity" value="' . $row['quantity'] . '" max="300" min="0">';
                  echo '<button class="update-button" type="submit" name="update">Update Quantity</button>';
                  echo '</form>';
                  echo '<form class="cart-form" action="deleteFromCart.php" method="post">';
                  echo '<input type="hidden" name="cartId" value="' . $row['c_id'] . '">';
                  echo '<button class="delete-button" type="submit" name="delete">Delete</button>';
                  echo '</form>';
              }
              echo '</div>'; // Close product-actions div
               
               
                echo '</li>';
            }
            
        } else {
            echo "Your cart is empty.";
        }
        
        // Close the database connection
      }mysqli_close($conn);
        ?>
      </ul>
    </section>
     <!--chatgpt!-->
     <script>
            document.getElementById('menu-icon').addEventListener('click', function() {
                var menuItems = document.querySelector('.menu-items');
                if (menuItems.style.display === "flex") {
                    menuItems.style.display = "none";
                } else {
                    menuItems.style.display = "flex";
                }
            });

        </script>
        <!--dropdown services-->
       <!--dropdown services-->
<script>
       // Toggle dropdown content when Services link is clicked
       document.querySelector('.dropdown').addEventListener('click', function(event) {
        var dropdownContent = document.getElementById('services-dropdown');
        if (dropdownContent.style.display === "block") {
            dropdownContent.style.display = "none";
            this.classList.remove('active'); // Remove 'active' class from dropdown
        } else {
            dropdownContent.style.display = "block";
            this.classList.add('active'); // Add 'active' class to dropdown
        }
        event.stopPropagation(); // Prevent the event from bubbling up
    });
    
    // Close dropdown when clicking outside
    window.addEventListener('click', function(event) {
        var dropdownContent = document.getElementById('services-dropdown');
        if (dropdownContent.style.display === "block") {
            dropdownContent.style.display = "none";
            document.querySelector('.dropdown').classList.remove('active'); // Remove 'active' class from dropdown
        }
    });
</script>

<!-- JavaScript to update button add to cart text and icon
<script>
    function updateButton(button) {
        button.innerHTML = 'Added to Cart <i class="bx bxs-check-circle"></i>';
        // Disable the button to prevent multiple submissions if needed
        button.disabled = true;
    }
</script> -->
<script>
  function addToCart(button) {
    // Prevent default form submission behavior
    event.preventDefault();
    
    // Get form element
    var form = button.closest('form');
    
    // Serialize form data
    var formData = new FormData(form);

    // Send form data using AJAX
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Check if request was successful
        if (response.ok) {
            // Update button text
            updateButton(button);
        } else {
            console.error('Error adding to cart');
        }
    })
    .catch(error => {
        console.error('Error adding to cart:', error);
    });
}

    function updateButton(button) {
        button.innerHTML = 'Added to Cart <i class="bx bxs-check-circle"></i>';
        // Disable the button to prevent multiple submissions if needed
        //button.disabled = true;
    }
</script>

<!--entering the selected data into selected service table-->
<form method="POST" class="ordering" action="order_items.php">
<div><button type="submit" name="selectedServices">ORDER NOW</button></div>
</form>



    
  </body>
  </html>