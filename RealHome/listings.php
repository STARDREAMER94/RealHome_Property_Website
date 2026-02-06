<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>RealHome</title>
	<link  rel="stylesheet" type="text/css" href="Liststyles.css">
    <link rel="stylesheet" href="css/style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://kit.fontawesome.com/87f8fded4c.js" crossorigin="anonymous"></script>

    <style>
        a{
            text-decoration: none;
        }
    </style>
</head>

<body>

        <!-- header section starts  -->

        <header class="header" style="padding:0px; margin-top: 0px;">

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

    <div id="body1">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    
        <br>
        <main>
            <section id="home">
                <h2 style="font-size: 25px;"><b>Find Your Dream Home</b></h2>
                <form id="search-form">
                    <input type="text" id="location" placeholder="Enter location" style="font-size: 15px;" required>
                    <input type="number" id="price" placeholder="Max Price" style="font-size: 15px;" required>
                    <button type="submit" style="font-size: 20px; background-color: #ff9800;"><b>Search</b></button>
                </form>
            </section>
       
            <section id="featured-listings">
                <h2 style="font-size: 30px;"><b>Property Listings</b></h2>
                <br>
                <div id="div-container"> 
                <div id="property-card">
                    <img src="Images/property1.jpg" alt="Property 1">
                    <h3>Luxury Home</h3>
                    <p>Location: Queenswood, PTA</p>
                    <p>Price: R2,600,000</p>
                    <a href="property1.php" target="_blank">View Details</a>
                </div>
                <br>
                      
                <div id="property-card">
                    <img src="Images/property2.jpg" alt="Property 2">
                    <h3>Modern Home</h3>
                    <p>Location: Rietondale, PTA</p>
                    <p>Price: R2,500,000</p>
                    <a href="property2.php" target="_blank">View Details</a>
                </div>
                <br>
        
                <div id="property-card">
                    <img src="Images/property3.jpg" alt="Property 3">
                    <h3>Luxury Home</h3>
                    <p>Location: Sumerset, JBG</p>
                    <p>Price: R2,500,000</p>
                    <a href="property3.php" target="_blank">View Details</a>
                </div>
                <br>

                <div id="property-card">
                    <img src="Images/property4.jpg" alt="Property 4">
                    <h3>Modern Cabin</h3>
                    <p>Location: Sibasa, LP</p>
                    <p>Price: R1,850,000</p>
                    <a href="property4.php" target="_blank">View Details</a>
                </div>
                <br>

            <div id="property-card">
                <img src="Images/property5.jpg" alt="Property 5">
                <h3>Modern Cabin</h3>
                <p>Location: Cape Town, WC</p>
                <p>Price: R2,850,000</p>
                <a href="property5.php" target="_blank">View Details</a>
            </div>

            <br>
            <div id="property-card">
                <img src="Images/property6.jpg" alt="Property 6">
                <h3>Modern Villa</h3>
                <p>Location: Alice, EC</p>
                <p>Price: R6,850,000</p>
                <a href="property6.php" target="_blank">View Details</a>
            </div>
            <br>
            <div id="property-card">
                <img src="Images/apartment1.jpg" alt="Property 1">
                <h3>Modern Apartment</h3>
                <p>Location: Cape Town, WC</p>
                <p>Price: R1,010,000</p>
                <a href="apartment1.php" target="_blank">View Details</a>
            </div>
            <br>

            <div id="property-card">
                <img src="Images/apartment2.jpg" alt="Apartment 2">
                <h3>Modern Apartment</h3>
                <p>Location: Springs, GP</p>
                <p>Price: R1,150,000</p>
                <a href="apartment2.php" target="_blank">View Details</a>
            </div>
            <br>
            <div id="property-card">
                <img src="Images/apartment3.jpg" alt="Apartment 3">
                <h3>Modern Apartment</h3>
                <p>Location: Pretoria, GP</p>
                <p>Price: R1,200,000</p>
                <a href="apartment3.php" target="_blank">View Details</a>
            </div>
            <br>
            <div id="property-card">
                <img src="Images/property7.jpg" alt="Property 7">
                <h3>Modern Home</h3>
                <p>Location: Queenswood, PTA</p>
                <p>Price: R2,600,000</p>
                <a href="property7.php" target="_blank">View Details</a>
            </div>
            <br>
            <div id="property-card">
                <img src="Images/property8.jpg" alt="Property 8">
                <h3>Luxury Villa</h3>
                <p>Location: Sandton, JHB</p>
                <p>Price: R8,500,000</p>
                <a href="property8.php" target="_blank">View Details</a>
            </div>
            <br>
            <div id="property-card">
                <img src="Images/property9.jpg" alt="Property 9">
                <h3>Luxury Home</h3>
                <p>Location: Queenswood, PTA</p>
                <p>Price: R4,500,000</p>
                <a href="property9.php" target="_blank">View Details</a>
            </div>
            <br>
            </div>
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
       <a href="testimonials.php"><span>Testimonials</span></a>
      <a href="index.php"><span>home</span></a>
      <a href="login/login.php"><span>Login</span></a>
      <a href="about.php"><span>about us</span></a>
      <a href="Contact Us.php"><span>contact</span></a>
      <a href="agents.php"><span>agents</span></a>
      <a href="listings.php"><span>all listings</span></a>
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
        <br>
</div>
        
                
        
        </body>
        </html>