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
            header('Location: login.php');
            //echo "<script>window.location='login.php';alert('You have been Logged Out!'); </script>";
            exit;
        }
    
    $sql="SELECT * FROM womanServices where category='Hair Care'";
    $all_service=$conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services for Women</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="servicestyle.css">
</head>
<body>
  <main>
    <?php
      while($row2=mysqli_fetch_assoc($all_service)){

    ?>
    <div class="card">
      <div class="image">
        <img src="img/<?php echo $row2['image'];?>" alt="">
      </div>
      <div class="caption">
        <p class="rate"></p>
        <p class="product_name"><?php echo $row2['service_name'];?></p>
        <p class="price"><b><?php echo $row2['service_rate'];?></b></p>
        <p class="description"><?php echo $row2['service_description'];?></p>
      </div>
      <button class="add">Choose service</button>
    </div>
    <?php 
      }
    }
    mysqli_close(mysqli_connect($servername, $username, $password, $dbname));
    ?>
  </main>
</body>
</html>