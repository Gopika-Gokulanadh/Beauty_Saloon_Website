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
            $user_id=$_SESSION['user_id'];
            $sql2="select * from login WHERE user_id=$user_id";
                        $result1 = mysqli_query($conn, $sql2);
                        if (mysqli_num_rows($result1) > 0) {
                            $row1= mysqli_fetch_assoc($result1);
                            $last_loginid=$row1['loginid'];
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
                // Output HTML for card
                echo '<li class="card">';
                echo '<img src="img/' . $row['image'] . '" alt="' . $row['service_name'] . '">';
                echo '<h3>' . $row['service_name'] . '</h3>';
                echo '<p>' . $row['service_description'] . '</p>';
                echo '<p><b> Rate :' . $row['service_rate'] . 'Rs</b></p>';
                echo '<button class="add" data-service-rate="' . $row['service_rate'] . '" onclick="calc()">Choose service</button>';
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
<!--for calculating total amount selected-->
<form method="POST" class="booking" action="bookappointment2.php">
<div class="input-boxs-total">
    <div class="details">Total Amount</div>
    <!-- Hidden input field to store total amount -->
    <input type="number" id="amt" name="amt" readonly>
</div>
<div class="input-boxs-total">
<input id="selectedServicesInput" name="ser">
</div>
<div><button type="submit" name="selectedServices">BOOK NOW</button></div>
</form>

<script>
    // Function to calculate total amount and update hidden input field
    function calc() {
        // Get the current total amount value or initialize it to 0
        let totalAmount = parseInt(document.getElementById('amt').value) || 0;

        // Get the service rate of the clicked service
        let serviceRate = parseInt(event.target.getAttribute('data-service-rate'));

        // Add the service rate to the total amount
        totalAmount += serviceRate;

        // Update the value of the hidden input field
        document.getElementById('amt').value = totalAmount;
    }
</script>


<!--for displaying selected services into an input field-->
<script>
    // Initialize an empty array to store selected service names
    const selectedServices = [];

    // Function to update the value of the hidden input field with selected services
    function updateSelectedServicesInput() {
        // Update the hidden input field value with selected services
        const hiddenInput = document.getElementById('selectedServicesInput');
        hiddenInput.value = JSON.stringify(selectedServices);
    }

    // Add event listener to each "Choose service" button
    document.querySelectorAll('.add').forEach(button => {
        button.addEventListener('click', function() {
            // Retrieve the service name associated with the clicked button
            const serviceName = this.parentNode.querySelector('h3').innerText;

            // Check if the service name is already selected, if not, add it to the array
            if (!selectedServices.includes(serviceName)) {
                selectedServices.push(serviceName);
                // Update the value of the hidden input field
                updateSelectedServicesInput();
            }
        });
    });

    // Submit form when needed
    function submitSelectedServicesForm() {
        document.getElementById('selectedServicesForm').submit();
    }
</script>

    
  </body>
  </html>