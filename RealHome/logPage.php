<?php
session_start();
include "connection.php";

if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: home.php"); // Redirect to home page after successful login
            exit();
        } else {
            echo "<div class='message'><p>Incorrect password.</p></div>";
        }
    } else {
        echo "<div class='message'><p>No account found with this email.</p></div>";
    }
}
?>

<!-- HTML form goes here -->
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>RealHome</title>
	<link rel="stylesheet" type="text/css" href="logStyle.css">
</head>
<body id="body2">
<center>
	<div class="box">
		<fieldset>
			<legend> 
				<p id="para1">LOGIN FORM</p>
			</legend>

			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post"> 
				<label for="uname">Login</label><br/>
				<input type="text" id="uname" name="uname" placeholder="Username/Email"><br/><br/>
				
				<label for="pass">Password</label><br/>
				<input type="Password" id="pass" name="pass" placeholder="Password"><br/><br/>
				
				<input id="check" type="checkbox" name="Remember">
				<label for="Remember"> Remember </label><br/><br/>
				
				<input type="submit" name="login" id="submit" value="Login" class="button">
			</form>

			<p id="links">
				Forgot Password? <a href="ForgotPage.php">Click Here</a><br/>
				Don't have an account? <a href="SignUp.php"> Sign Up </a><br/><br/>
				Wanna go back? <a href="index.php">HOME</a>
			</p>
		</fieldset>
	</div>
</center>
</body>
</html>
<script>
    const toggle = document.querySelector(".toggle"),
      input = document.querySelector(".password");
    toggle.addEventListener("click", () => {
      if (input.type === "password") {
        input.type = "text";
        toggle.classList.replace("fa-eye-slash", "fa-eye");
      } else {
        input.type = "password";
      }
    })
  </script>