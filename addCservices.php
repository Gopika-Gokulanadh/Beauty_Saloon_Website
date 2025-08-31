<?php

// @include 'config.php';

// Perform database query to check credentials
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "k&q";

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if(isset($_POST['add_service'])){

   $service_name = $_POST['service_name'];
   $service_rate = $_POST['service_price'];
   $description = $_POST['s_description'];
   $category=$_POST['category'];
   $product_image = $_FILES['product_image']['name'];
   $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
   $product_image_folder = 'img/'.$product_image;

   if(empty($service_name) ||  empty($service_rate) || empty($product_image) || empty($description)){
      $message[] = 'Please fill out all fields.';
   } else {
      $insert = "INSERT INTO commonServices(service_name, service_description,service_rate,image,category) VALUES('$service_name', '$description','$service_rate', '$product_image','$category')";
      $upload = mysqli_query($conn, $insert);

      if($upload){
         move_uploaded_file($product_image_tmp_name, $product_image_folder);
         $message[] = 'New Service added successfully';
      } else {
         $message[] = 'Could not add the Service';
      }
   }
}

if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM commonServices WHERE sc_id = $id");
   header('location:addCservices.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Product adding page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="addservicesstyle.css">
   <link rel="stylesheet" href="adminpanelstyle.css">
   <!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>

</head>
<body>

<!-- SIDEBAR -->
<section id="sidebar">
		<a href="#" class="brand">
			<i class='bx bxs-crown' ></i>
			<span class="text">K&Q Family Saloon</span>
		</a>
		<ul class="side-menu top">
			<li>
				<a href="admin.html">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>
			<li>
				<a href="addproduct.php">
					<i class='bx bxs-shopping-bag-alt' ></i>
					<span class="text">My Store</span>
				</a>
			</li>
			<li>
				<a href="addWservices.php">
					<i class='bx bxs-doughnut-chart' ></i>
					<span class="text">Women Services</span>
				</a>
			</li>
			<li >
				<a href="addMservices.php">
					<i class='bx bxs-message-dots' ></i>
					<span class="text">Men Services</span>
				</a>
			</li>
			<li class="active">
				<a href="#">
					<i class='bx bxs-group' ></i>
					<span class="text">Common Services</span>
				</a>
			</li>
		</ul>
		<ul class="side-menu">
			<li>
				<a href="#">
					<i class='bx bxs-cog' ></i>
					<span class="text">Settings</span>
				</a>
			</li>
			<li>
				<a href="login.php" class="logout">
					<i class='bx bxs-log-out-circle' ></i>
					<span class="text">Logout</span>
				</a>
			</li>
		</ul>
	</section>
	<!-- SIDEBAR -->
   <!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu' ></i>
			<a href="#" class="nav-link">My Store</a>
			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="#" class="notification">
				<i class='bx bxs-bell' ></i>
				<span class="num">8</span>
			</a>
			<a href="#" class="profile">
				<img src="img/people.png">
			</a>
		</nav>
		<!-- NAVBAR -->
      <script src="adminscript.js"></script>
<?php

if(isset($message)){
   foreach($message as $message){
      echo '<span class="message">'.$message.'</span>';
   }
}

?>
   
<div class="container">

   <div class="admin-product-form-container">

      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
         <h3>add a new service</h3>
         <input type="text" placeholder="enter service name" name="service_name" class="box">
         <input type="number" placeholder="enter service rate" name="service_price" class="box">
         <textarea placeholder="description" name="s_description" class="box"></textarea>
         <input type="text" placeholder="enter category" name="category" class="box">
         <input type="file" accept="image/png, image/jpeg, image/jpg" name="product_image" class="box">
         <input type="submit" class="btn" name="add_service" value="add service">
      </form>

   </div>

   <?php

   $select = mysqli_query($conn, "SELECT * FROM commonServices");
   
   ?>
   <div class="product-display">
      <table class="product-display-table">
         <thead>
         <tr>
            <th>service image</th>
            <th>service name</th>
            <th>service description</th>
            <th>service rate</th>
            <th>category</th>
            <th>action</th>
         </tr>
         </thead>
         <?php while($row = mysqli_fetch_assoc($select)){ ?>
         <tr>
            <td><img src="img/<?php echo $row['image']; ?>" height="100" alt=""></td>
            <td><?php echo $row['service_name']; ?></td>
            <td><?php echo $row['service_description']; ?></td>
            <td><?php echo $row['service_rate']; ?></td>
            <td><?php echo $row['category']; ?></td>
            
           <!-- ... -->

<td>
    <a href="servicesCupdate.php?edit=<?php echo $row['sc_id']; ?>" class="btn edit-btn">
        <i class="fas fa-edit"></i> Edit
    </a>
    <a href="addCservices.php?delete=<?php echo $row['sc_id']; ?>" class="btn delete-btn">
        <i class="fas fa-trash"></i> Delete
    </a>
</td>

<!-- ... -->

         </tr>
      <?php } ?>
      </table>
   </div>

</div>

</body>
</html>
