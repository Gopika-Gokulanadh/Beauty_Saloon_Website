<?php
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "k&q";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

$id = $_GET['edit'];

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['update_service'])) {
    $service_name = $_POST['service_name'];
    $service_rate = $_POST['service_price'];
    $description = $_POST['s_description'];
    $category=$_POST['category'];
    $product_image = $_FILES['product_image']['name'];
    $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
    $product_image_folder = 'img/' . $product_image;

    if (empty($service_name) || empty($service_rate) || empty($description) || empty($product_image)) {
        $message[] = 'Please fill out all fields!';
    } else {
        // Use prepared statement to prevent SQL injection
        $update_data = $conn->prepare("UPDATE commonServices SET service_name=?, service_description=?,service_rate=?,image=?,category=? WHERE sc_id = ?");
        
        if (!$update_data) {
            die("Error preparing update statement: " . $conn->error);
        }

        $update_data->bind_param("ssissi", $service_name, $description,$service_rate, $product_image,$category,$id);

        if (!$update_data->execute()) {
            $message[] = 'Failed to update product: ' . $conn->error; // Include the specific error in the message
        } else {
            move_uploaded_file($product_image_tmp_name, $product_image_folder);
            header('location: addCservices.php');
        }

        $update_data->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="addservicesstyle.css">
</head>
<body>

<?php
   if(isset($message)){
      foreach($message as $message){
         echo '<span class="message">'.$message.'</span>';
      }
   }
?>

<div class="container">

<div class="admin-product-form-container centered">

   <?php
      $select = $conn->prepare("SELECT * FROM commonServices WHERE sc_id = ?");
      
      if (!$select) {
         die("Error preparing select statement: " . $conn->error);
      }

      $select->bind_param("i", $id);

      if (!$select->execute()) {
         die("Error executing select statement: " . $select->error);
      }

      $result = $select->get_result();

      while($row = $result->fetch_assoc()){
   ?>
   
   <form action="" method="post" enctype="multipart/form-data">
      <h3 class="title">Update the Services</h3>
      <input type="text" class="box" name="service_name" value="<?php echo $row['service_name']; ?>" placeholder="Enter the product name">
      <textarea placeholder="Description" name="s_description" class="box"><?php echo $row['service_description']; ?></textarea>
      <input type="number" min="0" class="box" name="service_price" value="<?php echo $row['service_rate']; ?>" placeholder="Enter the product price">
      <input type="text" class="box" name="category" value="<?php echo $row['category']; ?>" placeholder="Enter the category">
      <input type="file" class="box" name="product_image" accept="image/png, image/jpeg, image/jpg">
      <input type="submit" value="Update Service" name="update_service" class="btn">
      <a href="addCservices.php" class="btn">Go back!</a>
   </form>

   <?php }; ?>

</div>

</div>

</body>
</html>
