<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset ="UTF-8">
        <meta http-equiv="X=UA-Compatible" content="IE=edge">
        <meta name="viewport" content ="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
        <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
        <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>
        <link rel="stylesheet" href="aboutstyle.css">
        <link rel="stylesheet" href="MediaQuery.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <title> Beauty Saloon</title>
        <link rel="stylesheet" href="aboutstyle.css">
        <link rel="stylesheet" type="text/css" href="style.css">
        <link rel="stylesheet" href="contactcss.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
    </style>
</head>
<body>

         <!--start navbar-->
         <p id="para" style="background-color: black;">
        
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
                        <li><a href="directmenservices.php">For Men</a></li>
                        <li><a href="directwomenservices.php">For Women</a></li>
                        <li><a href="#">Common Services</a></li>
                    </ul>
                </li>
                <li><a href="productsdisplay.php">Products</a></li>
                <li><a href="#">Feedback & Contact</a></li>
                <li>
        <form method="post" action="home.php">
            <button class="btnlogout" type="submit" name="logout">Logout</button>
        </form>
    </li>
    
            </ul>
        </div>
    </div>
    
            </div>
            <!--end navbar-->
    <div class="container">
        <div class="item">
            <div class="contact">
            <div class="first-text">Let's get in touch</div>
            <img src="https://img.freepik.com/premium-vector/vector-logo-design-beauty-salon-hair-salon-cosmetic-design-abstract-woman-portrait-female-silhouettes-vector-illustration_501705-200.jpg" alt="" class="image">
            <div class="social-Links">
                <span class="secnd-text">Connect with us:</span>
                <ul class="social-media">
                   <li><a href="#"><i class='bx bxl-facebook'></i></a></li> 
                   <li><a href="#"><i class='bx bxl-instagram'></i></a></li>
                </ul>
            </div>
        </div>
        <div class="submit-form">
            <h4 class="third-text text">Contact Us</h4>
            <form action="">
                <div class="input-box">
                    <input type="text" class="input" requred>
                    <label for="">Name</label>
                </div> 
                <div class="input-box">
                    <input type="email" class="input" required>
                    <label for="">Email</label>
                </div>
                <div class="input-box">
                    <input type="tel" class="input" required>
                    <label for="">Phone</label>
                </div> 
                <div class="input-box">
                    <textarea name="" class="input" required id="" cols="30" rows="10"></textarea>
                    <label for="">Message</label>
                </div> 
                <input type="submit" class="btn" value="Submit">
            </form>
        </div>
        </div>
    </div>
    <!--chatgpt mobile view!-->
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