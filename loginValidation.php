<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
$nameErr = $err = "";

function input_data($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = input_data($_POST['nm']);
    $pass = $_POST['pass'];

    $hasError = false; // Variable to check if there are errors

    // Name validation
    if (empty($name)) {
        $nameErr = "* Name is required";
        $hasError = true;
    } else {
		$name=input_data($_POST['nm']);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only characters are allowed";
            $hasError = true;
        }
    }

    if (!$hasError) {
        $conn = mysqli_connect($servername, $username, $password, $dbname);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        } else {
            session_start();
            // Query to retrieve user details
            $sql = "SELECT * FROM signupn WHERE username='$name'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $row= mysqli_fetch_assoc($result);
                $stored_password = $row['password'];
                $loginid = $row['user_id'];
                $email = $row['email'];

                // Check if password matches
                if (password_verify($pass,$stored_password)) {
                    // Insert login details into login table
                    $sql1 = "INSERT INTO login (LoginUsername, LoginPassword, emailid, user_id) VALUES ('$name', '$stored_password', '$email', '$loginid')";
                    if (mysqli_query($conn, $sql1)) {
                        echo "New record created successfully";
                        $sql2 = "SELECT * FROM signupn WHERE username = '$name' AND password = '$stored_password'";

                        $result1 = mysqli_query(mysqli_connect($servername, $username, $password, $dbname), $sql2);
                        if (mysqli_num_rows($result1) > 0) {
                            $row1= mysqli_fetch_assoc($result1);
                            $_SESSION['user_id'] = $row1['user_id'];
                            header("Location: home2.php");
                            exit();}
                    } else {
                        echo "Error: " . $sql1 . "<br>" . mysqli_error($conn);
                    }
                } else {
                    $err = "Invalid username or password. PLEASE SIGN UP FIRST";
                }
            } else {
                $err = "User not found. PLEASE SIGN UP FIRST";
            }
        }
    }
    mysqli_close(mysqli_connect($servername, $username, $password, $dbname));
}
?>
<!-- Add your HTML form here -->

<!-- JavaScript alert boxes for error messages -->
<script>
    <?php
    if (!empty($nameErr)) {
        echo "alert('Name Error: $nameErr');";
    }
    if (!empty($err)) {
        echo "alert('$err');";
    }
    ?>
</script>
</body>
</html>
