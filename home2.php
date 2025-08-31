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
    <link rel="stylesheet" href="aboutstyle.css">
        <link rel="stylesheet" href="MediaQuery.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Home page</title>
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
    
    <!--header navbar-->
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
            <li><a href="#" class="active">About</a></li>
            <!-- Move the dropdown content inside the dropdown item -->
            <li class="dropdown">
                <a href="#" class="dropbtn">Services <i class='bx bx-caret-down'></i></a>
                <ul id="services-dropdown" class="dropdown-content">
                    <li><a href="directmenservices.php">For Men</a></li>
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
        <form method="post" action="directservices.php">
            <button type="submit" name="book">BOOK NOW</button>
        </form>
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
        <div class="heading">
            <h1>About Us</h1>
        </div>

        <section class="sectionSecond">
            <div class="fourIMG">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2Hed-zRre9MPg0zR4jWhHRRwTAEINT2leepN9v2VrpJCkuj-d4OYBaUtFsvyqHaJO9yM&usqp=CAU" alt="">
                <img src="https://img.freepik.com/free-photo/beautiul-woman-with-green-make-up-creative-color-nails_186202-7072.jpg" alt="">
                <img src="https://www.galaxybeautysalon.net/wp-content/uploads/2020/05/ladies-beauty-parlour-hair-style-png-1.png" alt="">
                <img src="https://lh3.googleusercontent.com/p/AF1QipMQlhssBal-ivMdHPy2RFTjKz7xb1FDsPAOH2Ke=w768-h768-n-o-v1" alt="">
            </div>

            <div class="textInfo">
                <div class="greet">Welcome To</div>
                <h2 class="title">K&Q Family Saloon</h2>
                <p class="para"><i>Immerse yourself in the epitome of luxury and refinement at K and Q Saloon. Here, we're dedicated to elevating your beauty experience to new heights. With an unwavering commitment to using only the finest products and state-of-the-art techniques, we guarantee results that exceed your wildest dreams. Your satisfaction is our top priority, and our passionate team strives to create an atmosphere where you can indulge, relax, and emerge feeling more exquisite than ever before. Join us for a journey of pampering and rejuvenation, where every moment is an opportunity to embrace your inner and outer radiance. Experience the difference at K and Q Saloon – book your appointment today and discover a world of unparalleled beauty.</i></p>

                <a href="#" class="btn">Know More</a>
            </div>
        </section>
        </div>
</body>
</html>