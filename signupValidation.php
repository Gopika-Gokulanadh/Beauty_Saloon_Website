<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>login</title>
	<link rel="stylesheet" href="style2.css">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
	<?php
	$servername = "localhost";
	$username = "root";
	$password = "";
	$dbname = "k&q";

	// Define variables and error messages
	$conn = $name = $email = $pass = $nameErr = $emailErr = $mobileErr = $loginid="";

	function input_data($data)
	{
		$data = trim($data);
		$data = stripslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}

	if (isset($_POST['signup'])) {
		$name = $_POST['nm'];
		$email = $_POST['mail'];
		$pass = $_POST['pass'];
		$mob = $_POST['mob'];
		$loc = $_POST['loc'];
		$hashed_password = password_hash($pass, PASSWORD_DEFAULT);
		$hasError = false; // Variable to check if there are errors

		// Name validation
		if (empty($_POST["nm"])) {
			$nameErr = "* Name is required";
			$hasError = true;
		} else {
			$name = input_data($_POST["nm"]);
			if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
				$nameErr = "Only characters are allowed";
				$hasError = true;
			}
		}

		// Email validation
		if (empty($_POST["mail"])) {
			$emailErr = "* Email is required";
			$hasError = true;
		} else {
			$email = input_data($_POST["mail"]);
			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$emailErr = "Invalid email format";
				$hasError = true;
			}
		}
		//mobileno
		if(empty($_POST["mob"])){
			$mobileErr="*mobile no is required";
			$hasError = true;
			}
		else{
			$mobileno=input_data($_POST["mob"]);
			if(!preg_match("/^[0-9]*$/",$mobileno)){
				$mobileErr="only numbers are allowed";
				$hasError = true;
				}
			}
		//for checking if a user already exists.
		$sql2 = "SELECT * FROM signupn WHERE username = '$name'";
    	$result = mysqli_query(mysqli_connect($servername, $username, $password, $dbname), $sql2);
		if ($result) {
        	// Check if any row was returned (username exists)
        	if (mysqli_num_rows($result) > 0) {
				$nameErr = "Username exists in the signup table. You can proceed with login option.";
				$hasError = true;
        	} 

		if (!$hasError) {
			$conn = mysqli_connect($servername, $username, $password, $dbname);
			if (!mysqli_connect($servername, $username, $password, $dbname)) {
				die("Connection failed: " . mysqli_connect_error());
			} else {
				echo "Connection successful!" . "<br>";
				$sql1 = "insert into signupn (username, email, password, mobileno, location ,role) values('$name', '$email', '$hashed_password', '$mob', '$loc','user')";
				$loginid = mysqli_insert_id(mysqli_connect($servername, $username, $password, $dbname));
				if (mysqli_query(mysqli_connect($servername, $username, $password, $dbname), $sql1)) {
					echo "New record created successfully";
					header("Location: login.php");
					exit();
				} else {
					echo "Error: " . $sql1 . "<br>" . mysqli_error(mysqli_connect($servername, $username, $password, $dbname));
				}
			}
		}
		if ($hasError== true){
			echo "NO DATA SAVED";
			
		}
	}
}
	mysqli_close(mysqli_connect($servername, $username, $password, $dbname));
	?>

	<!-- Add JavaScript alert boxes for error messages -->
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
		?>
	</script>

	<!-- Rest of your HTML code -->
	
	
	<!-- This code will display JavaScript alert boxes for name and email validation errors. If there are errors, it will show the appropriate error message in an alert box. Make sure to include the JavaScript code within <script></script> tags in your HTML. -->

</body>

</html>