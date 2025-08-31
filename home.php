<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>
    <title>Home page</title>
</head>
<body>
    <!--header navbar-->
    <p id="para" style="background-color: black;">
        <a href="login.php"><i class="fa-solid fa-user"></i>Login/Sign Up</a>
        <br><br>
    </p>
    <div class="aboutbg">
        <div class="header">
            <img src="img/kqlogowhite.png"><p class="logo"></p>
            <div class="navbar">
    <div class="menu-icon" id="menu-icon"><i class="bx bx-menu"></i></div>
    <div class="menu-items">
        <ul>
            <li><a href="home.html" class="active">Home</a></li>
            <li><a href="home2.php">About</a></li>
            <!-- Move the dropdown content inside the dropdown item -->
            <li class="dropdown">
                <a href="directservices.php" class="dropbtn">Services <i class='bx bx-caret-down'></i></a>
                <ul id="services-dropdown" class="dropdown-content">
                    <li><a href="directmenservices.php">For Men</a></li>
                    <li><a href="directwomenservices.php">For Women</a></li>
                    <li><a href="#">Common Services</a></li>
                </ul>
            </li>

            <li><a href="#">Products</a></li>
            <li><a href="contact.php">Feedback & Contact</a></li>
        </ul>
        <div class="service-button">
        <form method="post" action="directservices.php">
            <button type="submit" name="book">BOOK NOW</button>
        </form>
        </div>
    </div>
</div>

        </div>
    </div>
    <!--image slides-->
    <!--image slides-->
<div class="w3-content w3-section" style="max-width:100%; position: relative;">
    <p id="p1" class="slide-text"><b>Unlock your beauty within</b></p>
    <p id="p2" class="slide-text">with the artistry of our cosmetology.</p>
    <p id="p3" class="slide-text-tagline"><b><i>RAISE YOUR BEAUTY STANDARDS</i></b></p>
    <img class="mySlides" src="img/pic1.PNG" style="width:100%">
    <img class="mySlides" src="img/pic2.PNG" style="width:100%">
    <img class="mySlides" src="img/pic3.PNG" style="width:100%">
    <li><div class="readmore-button">
    <form method="post" action="directservices.php">
        <button type="submit" name="read">Read More</button>
    </form>
    </div></li>
</div>

     <script>
        var myIndex = 0;
        carousel();
        
        function carousel() {
          var i;
          var x = document.getElementsByClassName("mySlides");
          for (i = 0; i < x.length; i++) {
            x[i].style.display = "none";  
          }
          myIndex++;
          if (myIndex > x.length) {myIndex = 1}    
          x[myIndex-1].style.display = "block";  
          setTimeout(carousel, 2000); // Change image every 2 seconds
        }
        </script>
        <!--custom js-->
        <script src="js/script.js"></script>
        <!--custom js end-->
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
        
</body>
</html>