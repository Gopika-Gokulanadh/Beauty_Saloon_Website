<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>K&Q Family Saloon Appointment Details</title>
    <!-- Linking CSS File -->
    <link rel="stylesheet" href="css/appdetailsstyle.css" />
    <link rel="stylesheet" href="aboutstyle.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <!-- Fontawesome link -->
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>
        <link rel="stylesheet" href="MediaQuery.css">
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
.section{
        margin-top: 280px;
    }   
            </style>
  </head>
  <body>
  <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "k&q";
    $conn=$loginid=$last_loginid=$name=$result_name=$emailid=$mob=$loc= $selectedServices=$u_id=$u_name= $u_mail=$u_mob=$u_loc=$u_services=$u_date= $u_time=$u_totamt="";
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
        $insert = "INSERT INTO appointment (username, email, mobileno, services,ap_date,ap_time,service_rate,location,user_id) VALUES ('$u_name', ' $u_mail', '$u_mob', '$u_services',' $u_date','$u_time','$u_totamt','$u_loc','$user_id')";

         if (mysqli_query($conn, $insert)) {
             echo "New record created successfully";
         } else {
             echo "Error: " . $insert . "<br>" . mysqli_error($conn);
         }

         $hasError = false; // Variable to check if there are errors

            //sending mail confirmation
            $to = $u_mail;
            $subject = "Appointment Details";
            $message = "Dear $u_name,\n\n Your appointment date you selected is on:\n\ndate:$u_date\ntime:$u_time.\n\nThe services you booked are:$u_services\n\n Total Charge is:$u_totamt\n\n We are pleased to receive your details we will contact you only if you reply to our email with a Hi And let you know if the appointment is confirmed or not.\n\nRegards,\nK&Q Family Saloon";
            // Include PHPMailer classes
            require 'C:\18wamp64\www\3K&QSaloonwebsite\PHPMailer.php';
            require 'C:\18wamp64\www\3K&QSaloonwebsite\SMTP.php';
            require 'C:\18wamp64\www\3K&QSaloonwebsite\Exception.php';

            try {
                // Create a new PHPMailer instance
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);

                // Set up SMTP
                $mail->isSMTP();
                $mail->Host = "smtp.gmail.com";
                $mail->SMTPAuth = true;
                $mail->Username = "ann2gops@gmail.com";
                $mail->Password = "nzgt aqcr fwnb apzu";
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                // Set sender and recipient
                $mail->setFrom('ann2gops@gmail.com', 'K&Q Family Saloon');
                $mail->addAddress($to);

                // Set email details
                $mail->isHTML(false);
                $mail->Subject = $subject;
                $mail->Body = $message;

                // Send mail using PHPMailer
                if ($mail->send()) {
                    $mail_alert="You have booked appointment at K&QFamily Saloon successfully. PLEASE CHECK YOUR EMAIL.";
                } else {
                    $mail_alert_Err= "Error sending confirmation email. Error: " . $mail->ErrorInfo;
                }
                } catch (Exception $e) {
                    echo "Mailer Error: " . $e->getMessage();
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

<!--appointment cart order and payment bar-->
<div class="header2">
    
            <div class="navbar">
    <div class="menu-icon2" id="menu-icon2"><i class="bx bx-menu"></i></div>
    <div class="menu-items2">
        <ul>
        <li>
            <a href="ViewAppointments.php">View My Appointments <i class='bx bx-notepad'></i></a></li>  
        </ul>
    </div>
</div>
</div>
        <!--end navbar-->


        <div class="section">
    <section class="container" id="cv">
        <div class="row">
            <div class="col-12 text-center">
               <center> <h2>Appointment Details</h2></center>
               <center><p class="italic"><i>Thanks for selecting our salon to indulge in our fabulous services! Brace yourself to be amazed by our top-notch offerings, expertly crafted to surpass your expectations and ensure your complete satisfaction.</i> </p></center>
            </div>
        </div>
        <div class="col">
            <h3><?php echo "$name";?></h3>
            <hr>
            <p>APPOINTMENT DETAILS:</p>
            <dl>
                <dt>USER-ID</dt>
                <dd><?php echo "$u_id";?></dd>
                <dt>Services Selected</dt>
                <dd><?php echo "$u_services";?></dd>
                <dt>Preffered Day:</dt>
                <dd><?php echo "$u_date";?></dd>
                <dt>Preffered Time:</dt>
                <dd><?php echo "$u_time";?></dd>
                <dt>Total Charge</dt>
                <dd><?php echo "$u_totamt";?></dd>
                <dt>Your Contact Infos:</dt>
                <dd><?php echo "emailid::$u_mail";?></dd>
                <dd><?php echo "Mobile no: $u_mob";?></dd>
                <dd><?php echo "Location: $u_loc";?></dd>
            </dl>
            <p class="italic">Please check your email for receiving the message from our saloon. We will provide further contact information and appointment confirmation based on the availability of staff and timing availabilities message through your email.</p>
        </div>
    </section>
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

<script>
		<?php
		if (!empty($nameErr)) {
			echo "alert('Name Error: $nameErr');";
		
		}

		if (!empty($emailErr)) {
			echo "alert('Email Error: $emailErr');";
		}

		if (!empty($mobileErr)) {
			echo "alert('Mobile Error: $mobileErr');";
			
		}
        if (!empty($mail_alert_Err)) {
			echo "alert('Mobile Error: $mail_alert_Err');";
			
		}
        if (!empty($mail_alert)) {
			echo "alert('$mail_alert');";
			
		}
		?>
	</script>
</body>
</html>