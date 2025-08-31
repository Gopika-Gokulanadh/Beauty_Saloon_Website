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
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="directservicestyle.css">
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
        .title-service {
            text-align: center; /* Align title center */
            margin-top: 300px;
        }
        .service-title {
            font-size: 32px; /* Increase font size */
            margin-bottom: 10px; /* Adjust bottom margin */
            color: black;
        }
        .service-line {
            font-size: 18px; /* Set font size */
            color: #666; /* Set text color */
        }
        .header ul li a:hover,
        .header ul li #active
        {
            background: #fff;
            color:#2b2b28;
        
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
    }
        mysqli_close(mysqli_connect($servername, $username, $password, $dbname));
    ?>
     <!--start navbar-->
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
            <li><a href="home2.php">About</a></li>
            <!-- Move the dropdown content inside the dropdown item -->
            <li class="dropdown">
                <a href="#" class="dropbtn" id="active">Services <i class='bx bx-caret-down'></i></a>
                <ul id="services-dropdown" class="dropdown-content">
                    <li><a href="#" class="active">For Men</a></li>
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
    </div>
</div>

        </div>
        <!--end navbar-->
        <div class="title-service"><h2 class="service-title">Services For Men</h2>
    <p class="service-line">Take a look at the exquisite services we offer in our Saloon.</p>
    </div>
    <div class="card-list">
        <a href="menhaircareservices.php" class="card-item">
            <img src="img/cat_men_haircare.PNG" alt="Card Image">
            <h3>Hair Care</h3>
            <div class="arrow">
                <i class="fas fa-arrow-right card-icon"></i>
            </div>
        </a>
        <a href="Common Services" class="card-item">
            <img src="img/cat_men_haircolor.PNG" alt="Card Image">
            <h3>Hair Color</h3>
            <div class="arrow">
                <i class="fas fa-arrow-right card-icon"></i>
            </div>
        </a>
        <a href="Common Services" class="card-item">
            <img src="img/cat_men_ironing.PNG" alt="Card Image">
            <h3>Ironing</h3>
            <div class="arrow">
                <i class="fas fa-arrow-right card-icon"></i>
            </div>
        </a>
        <a href="Common Services" class="card-item">
            <img src="img/cat_men_hairtreatment.PNG" alt="Card Image">
            <h3>Hair Treatment</h3>
            <div class="arrow">
                <i class="fas fa-arrow-right card-icon"></i>
            </div>
        </a>
        <a href="Common Services" class="card-item">
            <img src="img/cat_men_formingfixing.PNG" alt="Card Image">
            <h3>Forming and Fixing</h3>
            <div class="arrow">
                <i class="fas fa-arrow-right card-icon"></i>
            </div>
        </a>
    <script>
        // JavaScript to loop the video
        const videoPlayer = document.getElementById('videoPlayer');
        videoPlayer.addEventListener('ended', function() {
            this.currentTime = 0;
            this.play();
        }, false);
    </script>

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