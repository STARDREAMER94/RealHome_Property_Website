<?php
// Database connection
$server = "localhost";
$username = "root";
$password = "";
$db = "realhome"; // Make sure this matches your actual database name

$conn = new mysqli($server, $username, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';

if (isset($_POST['submit'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $messageText = $conn->real_escape_string($_POST['message']);

    $query = "INSERT INTO contact (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$messageText')";

    if ($conn->query($query) === TRUE) {
        $message = "<div class='message'><p>Message sent successfully ✨</p></div>";
    } else {
        $message = "<div class='message'><p>Message sending failed 😔: " . $conn->error . "</p></div>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Us</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
        body{
    background: url(images/contact.jpg); 
 		background-repeat: no-repeat;
 	 		background-size: cover;
            margin: 0;
            padding: 0;
 		}
    </style>

</head>
<body>
   
<!-- header section starts  -->

<header class="header">

   <nav class="navbar nav-1">
      <section class="flex">
         <a href="index.php" class="logo"><i class="fas fa-house"></i>RealHome</a>

         <ul>
            <li><a href="#">post property<i class="fas fa-paper-plane"></i></a></li>
         </ul>
      </section>
   </nav>

   <nav class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>

         <div class="menu">
            <ul>
            <li><a href="login/login.php">Login</a></li>
            <li><a href="About.php"> About Us </a></li>
            <li><a href="listings.php"> Listings </a></li>
            <li><a href="agents.php"> Agents</a></li>
               
            <li><a href="Contact Us.php"> Contact Us </a></li>
               
            </ul>
         </div>

         <ul>
            
            <li><a href="#">account <i class="fas fa-angle-down"></i></a>
               <ul>
                  <li><a href="login/login.php">login</a></li>
                  <li><a href="login/signup.php">register</a></li>
               </ul>
            </li>
         </ul>
      </section>
   </nav>

</header>

<!-- header section ends -->
  
 
<!-- contact section starts  -->

<section class="contact">

   <div class="row">
      <div class="image">
         <img src="Images/images/contact-img.svg" alt="">
      </div>

      <?php echo $message; ?>

      <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" id="contact-form">
         <h3>get in touch</h3>
         <input type="text" id="name" name="name" required maxlength="50" placeholder="enter your name" class="box">
         <input type="email" id="email"name="email" required maxlength="50" placeholder="enter your email" class="box">
         <input type="text" id="subject" name="subject" required maxlength="50" placeholder="enter your query subject" class="box">
         <input type="number" id="number"name="number" required maxlength="10" max="9999999999" min="0" placeholder="enter your number" class="box">
         <textarea name="message" id="message" placeholder="enter your message" required maxlength="1000" cols="30" rows="10" class="box"></textarea>
         <input type="submit" value="send message" name="send" class="btn">
      </form>
   </div>

</section>

<!-- contact section ends -->

<!-- Location starts -->
<section class="map-location">
<h1 class="heading" style= "color: #FF9800;">Find Our Offices Near You</h1><br>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/d/embed?mid=1mdn6GM_cz24TMGqU1yyOig3rmUSmc6dX&hl=en&ehbc=2E312F" width="100%" height="480">
                    <p>Your browser does not support iframes</p>

                  </iframe>
            </div>
        </section>
<!-- Location ends -->

<!-- faq section starts  -->

<section class="faq" id="faq">

   <h1 class="heading" style= "color: #FF9800;">FAQ</h1>

   <div class="box-container">

      <div class="box active">
         <h3><span>how to cancel a booking?</span><i class="fas fa-angle-down"></i></h3>
         <p>Need to cancel a property booking? Navigate to the “My Bookings” section in your account, select the booking you’d like to cancel, and follow the on-screen instructions. Be sure to review any cancellation policies or fees that may apply before confirming the cancellation.</p>
      </div>

      <div class="box active">
         <h3><span>when will I get the keys to my new house?</span><i class="fas fa-angle-down"></i></h3>
         <p>Wondering when you’ll receive the keys to your new property? Check the possession timeline provided by the seller or developer, including any required paperwork or legal formalities. We also provide guidance on tracking the status of your property handover through your account.</p>
      </div>

      <div class="box">
         <h3><span>how to login and register?</span><i class="fas fa-angle-down"></i></h3>
         <p>New here? Registering is simple—click on the “Sign Up” button, fill in your details, and verify your account. If you’re already a user, log in with your registered email and password. In case you face any issues, we also provide a “Forgot Password” option to regain access easily.</p>
      </div>

      <div class="box">
         <h3><span>how can I contact the buyers?</span><i class="fas fa-angle-down"></i></h3>
         <p>Easily connect with potential buyers through our secure messaging system. You can view buyer inquiries and reply directly from your dashboard. For added convenience, we ensure all communications are private and spam-free, making it easy for you to finalize deals.</p>
      </div>

      <div class="box">
         <h3><span>why is my listing not showing up?</span><i class="fas fa-angle-down"></i></h3>
         <p>If your listing isn’t visible, there could be a few reasons—such as incomplete details, missing approvals, or expired listings. Visit the “My Listings” section to check the status, edit the information, and ensure all mandatory fields are filled out. Our support team is also available to assist with any technical issues.</p>
      </div>

      <div class="box">
         <h3><span>how to promote my listing?</span><i class="fas fa-angle-down"></i></h3>
         <p>Want to attract more attention to your property? Use our advanced promotional tools like featured listings, targeted ads, or enhanced photos. We also share tips on optimizing your property description, adding high-quality images, and using keywords to reach the right audience.</p>
      </div>

   </div>

</section>

<!-- faq section ends -->










<!-- footer section starts  -->

<footer class="footer">

   <section class="flex">

      <div class="box">
         <a href="tel:0128910012"><i class="fas fa-phone"></i><span>(012) 891 0012</span></a>
         <a href="tel:0121234567"><i class="fas fa-phone"></i><span>(012) 123 4567</span></a>
         <a href="mailto:RealHomeListings@gmail.com"><i class="fas fa-envelope"></i><span>RealHomeListings@gmail.com</span></a>
         <a href="#"><i class="fas fa-map-marker-alt"></i><span>Pretoria, South Africa</span></a>
      </div>

      <div class="box">
         <a href="index.php"><span>home</span></a>
         <a href="login/login.php"><span>Login</span></a>
         <a href="about.php"><span>about us</span></a>
         <a href="contact.php"><span>contact</span></a>
         <a href="agents.php"><span>agents</span></a>
         <a href="listings.php"><span>all listings</span></a>
         
      </div>

      <div class="box">
         <a href="#"><span>facebook</span><i class="fab fa-facebook-f"></i></a>
         <a href="#"><span>twitter</span><i class="fab fa-twitter"></i></a>
         <a href="#"><span>linkedin</span><i class="fab fa-linkedin"></i></a>
         <a href="#"><span>instagram</span><i class="fab fa-instagram"></i></a>

      </div>

   </section>

   <div class="credit">&copy; copyright @ 2024 by <span>Onthatile Mashego</span> | For CTU WIL project | all rights reserved!</div>

</footer>

<!-- footer section ends -->


<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>

<?php
$conn->close();
?>