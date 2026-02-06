<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="css/style1.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
      body {
    background: url(../images/img.jpg);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center; 
    height: 115vh; 
    margin: 0; 
    padding: 0;
}
.box{
  background : #fdfdfd69
}

#submit{
    margin-top: 1rem;
    padding: 0.33rem 1rem;
    background-color: #ff9800;
    border-radius: 10px;
    color: #fff;
    cursor: pointer;
    text-align: center;
    font-size: 1rem;
    text-transform: capitalize;

}
/* Error message styling */
.error-message {
    background-color: rgb(183, 197, 223);
    color: rgb(0, 0, 0);
    font-weight: bold;
    padding: 10px;
    text-align: center;
    border: 2px solid rgb(47, 4, 104);
    border-radius: 5px;
    width: 50%;
    margin: 20px auto;
}

</style>

</head>

<body>

  <div class="container">
    <div class="form-box box">

      <?php
      include "connection.php";

      if (isset($_POST['login'])) {

        $email = $_POST['email'];
        $pass = $_POST['password'];

        $sql = "select * from login_users where email='$email'";

        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) > 0) {

          $row = mysqli_fetch_assoc($res);

          $password = $row['password'];

          $decrypt = password_verify($pass, $password);


          if ($decrypt) {
            $_SESSION['id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("location: home.php");


          } else {
            echo "<div class='message'>
                    <p>Wrong Password</p>
                    </div><br>";

            echo "<a href='login.php'><button class='btn'>Go Back</button></a>";
          }

        } else {
          echo "<div class='message'>
                    <p>Wrong Email or Password</p>
                    </div><br>";

          echo "<a href='login.php'><button class='btn'>Go Back</button></a>";

        }


      } else {
      


        ?>

        <header style="color: #ff9800;">Login</header>
        <hr style="color: #ff9800;">
        <form action="#" method="POST">

          <div class="form-box">


            <div class="input-container">
              <i class="fa fa-envelope icon"></i>
              <input class="input-field" type="email" placeholder="Email Address" name="email">
            </div>

            <div class="input-container">
              <i class="fa fa-lock icon"></i>
              <input class="input-field password" type="password" placeholder="Password" name="password">
              <i class="fa fa-eye toggle icon"></i>
            </div>

            <div class="remember">
              <input type="checkbox" class="check" name="remember_me">
              <label for="remember" >Remember me</label>
              <span><a href="../ForgotPage.php">Forgot password</a></span>
            </div>

          </div>


          <center>
          <input type="submit" name="login" id="submit" value="Login" class="button">
        </center>

          <div class="links">
            Don't have an account? <a href="signup.php">Signup Now</a><br>
            Want to go back home? <a href="../index.php">HOME</a>
          </div>

        </form>
      </div>
      <?php
      }
      ?>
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