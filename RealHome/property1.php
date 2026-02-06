<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Detail</title>
    <link rel="stylesheet" type="text/css" href="propertyStyle.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://kit.fontawesome.com/87f8fded4c.js" crossorigin="anonymous"></script>

    <style>
        a{
            text-decoration: none;
        }
    </style>

</head>
<body id="body1">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

	
<!-- header section starts  -->

<header class="header">

<nav class="navbar nav-1">
   <section class="flex">
      <a href="index.php" class="logo"><i class="fas fa-house"></i>RealHome</a>

      <ul>
         <li><a href="l#">post property<i class="fas fa-paper-plane"></i></a></li>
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
         <li><a href="#">Contact Us <i class="fas fa-angle-down"></i></a>
            <ul>  
                <li><a href="Contact Us.php"> Contact Agency </a></li>
                <li><a href="https://form.jotform.com/242364040138549" target="_blank"> Fill in Contact Form</a></li>
            </ul>
            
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

    <main>
        <section id="property-card">
            <h2>Luxury Home</h2>
            <img src="Images/property1.jpg" alt="Property 1">
            <p>Location: Queenswood, PTA</p>
            <p>Price: R2,600,000</p>
            <p>
                This sleek, contemporary home combines minimalist design with functional elegance.<br>
               </p> 
               
             <p> 
               <br>                 
                Features Include:<br>
                <ul id="features">
                <li>An open floor plan with expansive windows<br></li> 
                <li>A living area that seamlessly<br></li> 
                <li>An outdoor space <br></li> 
                <li>A gourmet kitchend <br></li>
                <li>The master suite includes a luxurious en-suite bathroom <br></li> 
                <li>3 additional bedrooms <br></li> 
                <li>2.5 bathrooms<br></li> 
                <li> A media room and more</li><br><br>
                </ul>
            </p> 

            <button id="contact-agent"><a href="agent4.php">Contact Agent</a></button>
        </section>
    </main>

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
      <a href="Contact Us.php"><span>contact</span></a>
      <a href="agents.php"><span>agents</span></a>
      <a href="listings.php"><span>all listings</span></a>
      <a href="https://form.jotform.com/242364040138549" target="_blank"><span>Contact Form</span></a>
      <a href="#"><span>saved properties</span></a>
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
    
    <script src="scripts.js"></script>
</body>
</html>
