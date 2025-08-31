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
    <title>Services for Men</title>
    <link rel="stylesheet" href="MediaQuery.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="servicestyle2.css">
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
        $details = "SELECT * FROM menServices";
        $result = mysqli_query($conn, $details);

        // Check if there are any rows returned
        if (mysqli_num_rows($result) > 0) {
            // Loop through each row
            while ($row = mysqli_fetch_assoc($result)) {
              $sname=$row['service_name'];
              $sid=$row['sm_id'];
              $srate=$row['service_rate'];

            }
          }
          else {
            // If no rows found
            echo "No services found.";
        }


        //To put data into selected services table.
       // Check if the form is submitted
        if (isset($_POST['choose'])) {
          // Capture the service details of the selected service
          $sname = $_POST['sname'];
          $sid = $_POST['sid'];
          $srate = $_POST['srate'];

          // Insert data into selected_service table
          $insert = "INSERT INTO selected_service (services_name, services_id, service_rate, user_id) VALUES ('$sname', '$sid', '$srate', '$last_loginid')";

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
            <li><a href="#">Products</a></li>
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
  <section class="portfolio" id="portfolio">
      <h2>Hair Care Services for Men</h2>
      <p>Take a look at the exquisite services we offer in our Saloon.</p>
      <ul class="cards">
      <?php
        // Query to retrieve all rows from the table
        $query = "SELECT * FROM menServices WHERE category='Hair Care'";
        $result = mysqli_query($conn, $query);

        // Check if there are any rows returned
        if (mysqli_num_rows($result) > 0) {
            // Loop through each row
            while ($row = mysqli_fetch_assoc($result)) {
                // Capture service details from the menServices table
                $sname = $row['service_name'];
                $sid = $row['sm_id'];
                $srate = $row['service_rate'];
                // Output HTML for card
                echo '<li class="card">';
                echo '<img src="img/' . $row['image'] . '" alt="' . $sname . '">';
                echo '<h3>' . $sname . '</h3>';
                echo '<p>' . $row['service_description'] . '</p>';
                echo '<p><b> Rate :' . $srate . 'Rs</b></p>';
                // Form for submitting service selection
                echo '<form method="POST" action="' . htmlspecialchars($_SERVER["PHP_SELF"]) . '">';
                echo '<input type="hidden" name="sname" value="' . $sname . '">';
                echo '<input type="hidden" name="sid" value="' . $sid . '">';
                echo '<input type="hidden" name="srate" value="' . $srate . '">';
                echo '<button type="submit" class="add" name="choose">Choose service</button>';
                echo '</form>';
                echo '</li>';
            }
        } else {
            // If no rows found
            echo "No services found.";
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
<!--entering the selected data into selected service table-->
<form method="POST" class="booking" action="bookappointment.php">
<div><button type="submit" name="selectedServices">BOOK NOW</button></div>
</form>



    
  </body>
  </html>