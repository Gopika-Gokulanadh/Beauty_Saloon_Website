<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>
    <link rel="stylesheet" href="aboutstyle.css">
        <link rel="stylesheet" href="MediaQuery.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Appointment Booking Form</title>
    <style>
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
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
.services-container{
    display: flex;
    height:fit-content;
    justify-content: center;
    align-items: center;
    padding:50px;
    background-image:url('img/appointmentbg.PNG');
    background-repeat: no-repeat;
    background-size: cover;
    margin-top: 200px;
 }
 .user-details{
    margin-top: 50px;
    margin-left:200px;
 }
 .head{
       font-size: 50px;
       color: #1a1110;
       font-weight:500;
       text-align: center;
       position: relative;
 }
 .container-service-form{
    max-width: 900px;
    width:100%;
    background: #fff;
    padding: 25px 30px;
    border-radius: 5px;
 }
 .services-container .head::before{
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    height: 3px;
    width: 500px;
    background: linear-gradient(135deg, #d4af37   ,#1a1110);
    margin-left: 180px;
 }
 .container-service-form form .user-details{
    display: flex;
    flex-wrap:wrap;
    justify-content: space-between;
    margin: 20px 0 12px 0;
 }
 
 form .user-details .input-boxs{
    margin-bottom: 15px;
    width: calc(100% / 2-20px);
 }
 
 .service-button button{
    margin: 15px 0 0;
    display: inline-block;
    background: linear-gradient(135deg,#d4af37   ,#1a1110);
    padding:10px;
    color:#fff;
    justify-content: center;
    border: transparent; 
    width: 100%;
    letter-spacing: 1px;
    font-weight: 500;
    border-radius: 5px;
    
 }
 .service-button button:hover{
    background: linear-gradient(-135deg,#1a1110  ,#d4af37 );
    color: #fff;
 }
 .user-details .input-boxs input{
    height: 45px;
    width: 100%;
    outline: none;
    border-radius: 5px;
    border: 1px solid #ccc;
    padding-left: 15px;
    font-size: 16px;
    border-bottom-width: 2px;
    transition: all 0.3s ease;
 }
 .user-details .input-boxs input .details{
    display: block;
    font-weight: 500;
    margin-bottom: 5px;
 }
 .user-details .input-boxs input:focus,
 .user-details .input-boxs input:valid{
    border-color: #daa024;
 }
 
 /* to make this form look responsive */
 @media (max-width: 584px){
    .container-service-form{
       max-width: 100%;
    }
    form .user-details .input-boxs{
       margin-bottom: 15px;
       width: 100%;
    }
    .services-container .head::before{
       width: 100%;
       margin-left: 10px;
    }
    .services-container .head::before{
       width: 200px;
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
    $conn=$loginid=$last_loginid=$name=$result_name=$emailid=$mob=$loc= $selectedServices="";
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

        //To fetch last entered user's email.
        $emailid="SELECT emailid FROM login where loginid=$last_loginid";
        $result_name = mysqli_query(mysqli_connect($servername, $username, $password, $dbname), $emailid);

        if ($result_name && $row = mysqli_fetch_assoc($result_name)) {
            $emailid = $row['emailid'];
        }
        else{
            $hasError=true;
        }

        //To fetch last entered user's mobileno.
        $mob="SELECT mobileno FROM signupn where user_id=$user_id";
        $result_name = mysqli_query(mysqli_connect($servername, $username, $password, $dbname), $mob);

        if ($result_name && $row = mysqli_fetch_assoc($result_name)) {
            $mob = $row['mobileno'];
        }
        else{
            $hasError=true;
        }
         //To fetch last entered user's location.
         $loc="SELECT location FROM signupn where user_id=$user_id";
         $result_name = mysqli_query(mysqli_connect($servername, $username, $password, $dbname), $loc);
 
         if ($result_name && $row = mysqli_fetch_assoc($result_name)) {
             $loc = $row['location'];
         }
         else{
             $hasError=true;
         }

      
      
    $query1 = "SELECT GROUP_CONCAT(services_name SEPARATOR ', ') AS service_names, SUM(service_rate) AS total_rate FROM selected_service WHERE user_id = $last_loginid";
    $result1 = mysqli_query($conn, $query1);

    if ($result1 && $row3 = mysqli_fetch_assoc($result1)) {
        $selectedServices = $row3['service_names'];
        $totalRate = $row3['total_rate'];
    } else {
        // Handle error if no data found
        $selectedServices = "No services selected";
        $totalRate = 0;
    }

    //inserting details to appointment table
    if (isset($_POST['book'])){
        $u_id=$_POST['cid'];
        $u_name=$_POST['cname'];
        $u_mail=$_POST['cmail'];
        $u_mob=$_POST['cmob'];
        $u_loc=$_POST['cloc'];
        $u_services=$_POST['cservice'];
        $u_date=$_POST['selectedDate'];
        $u_time=$_POST['selectedTime'];
        $u_totamt=$_POST['amt'];

         // Insert data into appointment table
        $u_time=$_POST['selectedTime'];
        $insert = "INSERT INTO appointment (username, email, mobileno, services, ap_date, ap_time, service_rate, location, user_id, status) 
        VALUES ('$u_name', '$u_mail', '$u_mob', '$u_services', '$u_date', '$u_time', '$u_totamt', '$u_loc', '$user_id', 'Accepted')";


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
    }

        mysqli_close(mysqli_connect($servername, $username, $password, $dbname));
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
                <a href="#" class="dropbtn">Services <i class='bx bx-caret-down'></i></a>
                <ul id="services-dropdown" class="dropdown-content">
                    <li><a href="directmenservices.php">For Men</a></li>
                    <li><a href="directwomenservices.php">For Women</a></li>
                    <li><a href="#">Common Services</a></li>
                </ul>
            </li>
            <li><a href="#">Products</a></li>
            <li><a href="#">Feedback & Contact</a></li>
            <li>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <button class="btnlogout" type="submit" name="logout">Logout</button>
    </form>
</li>

        </ul>
       
    </div>
</div>
</div>

        <!--end navbar-->
     <!---Appointment details form-->
     <div class="services-container">
        <div class="container-service-form">
            <div class="head">Book Your Service</div>
            <form action="appointmentconfirm.php"  method="POST">
                <div class="user-details">
                    <div class="input-boxs">
                        <span class="details">Customer ID </span>
                        <input type="number" placeholder="enter the customer id" name="cid" value="<?php echo $user_id;?>" required>
                    </div>

                    <div class="input-boxs">
                        <span class="details">Full Name</span>
                        <input type="text" placeholder="enter your Full name" name="cname" required value="<?php echo $name;?>">
                    </div>

                    <div class="input-boxs">
                        <span class="details">Email</span>
                        <input type="email" placeholder="Enter your email id" value="<?php echo $emailid;?>" name="cmail" value="" required>
                    </div>

                    <div class="input-boxs">
                        <span class="details">Mobile No</span>
                        <input type="number" placeholder="Enter your mobile no" name="cmob" value="<?php echo $mob;?>" required>
                    </div>

                    <div class="input-boxs">
                        <span class="details">Location</span>
                        <input type="text" placeholder="Enter your location" name="cloc" value="<?php echo $loc;?>" required>
                    </div>
                    <div class="input-boxs">
                        <span class="details">Services Selected</span>
                        <div class="input-boxs">
                        <textarea rows="4" cols="30" readonly name="cservice"><?php echo $selectedServices; ?></textarea>
</div>
                    </div>
                </div>
                <!--to display total amount-->
                <div class="input-boxs-total">
                    <div class="details">Total Amount</div>
                    <input type="number" id="amt" name="amt" value="<?php echo $totalRate; ?>" readonly>
                </div>
                <!--date and time-->
                <div class="services3">
                    <!--date and time-->
                <div class="services3">
                    <!-- Date input -->
                    <div class="input-boxs">
                        <div class="details">Select Date</div>
                        <input type="date" name="selectedDate" required min="<?php echo date('Y-m-d'); ?>">
                    </div>

                <!-- Time input -->
                    <div class="input-boxs">
                        <div class="details">Select Time</div>
                        <input type="time" name="selectedTime" required>
                    </div>
                </div>
                <div class="service-button">
                    <button type="submit" name="book">BOOK NOW</button>
                </div>
            </form>
        </div>
    </div>

</div>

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
    
</body>
</html>