<?php
session_start();
include "connection.php";

if (isset($_POST['register'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $cpassword = $conn->real_escape_string($_POST['cpassword']);

    // Check if email already exists
    $check_email = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        echo "<div class='message'><p>This email is already registered. Please use a different email.</p></div>";
    } else {
        if ($password === $cpassword) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
            
            if ($conn->query($query) === TRUE) {
                echo "<div class='message'><p>Registration successful! You can now log in.</p></div>";
            } else {
                echo "<div class='message'><p>Registration failed: " . $conn->error . "</p></div>";
            }
        } else {
            echo "<div class='message'><p>Passwords do not match.</p></div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="logStyle.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body>
<center>
	<div class="box">
		<fieldset>
			<legend> 
				<p id="para1">SignUp Form</p>
			</legend>

			<!-- Display error message if present -->
			<?php if(isset($_GET['error'])) { ?>
				<p class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></p>
			<?php } ?>

			<form action="SignUp.php" method="post"> 
				<label for="uname">Sign Up</label><br/>
				<input type="text" id="uname" name="uname" placeholder="Username/Email"><br/><br/>
				
				<label for="pass">Password</label><br/>
				<input type="Password" id="pass" name="pass" placeholder="Password"><br/><br/>
				
				<input id="check" type="checkbox" name="Remember">
				<label for="Remember"> Remember </label><br/><br/>
				
				<button type="submit"> SignUp </button>
			</form>

			<p id="links">
				Forgot Password? <a href="ForgotPage.php">Click Here</a><br/>
				Already have an account?? <a href="logPage.php"> Sign Up </a><br/><br/>
				Wanna go back? <a href="index.php">HOME</a>
			</p>
		</fieldset>
	</div>
</center>


          <div class="links">
            Already have an account? <a href="logPage.php">Signin Now</a>
          </div>

        </form>
      </div>
  </div>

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
</body>

</html>