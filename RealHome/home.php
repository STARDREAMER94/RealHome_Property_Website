<?php
session_start();

if(isset($_SESSION['id']) && isset($_SESSION['user_name'])) {
    ?>

    <!DOCTYPE html>
    <html>
    <head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>RealHome</title>
	<link  rel="stylesheet" type="text/css" href="styles.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://kit.fontawesome.com/87f8fded4c.js" crossorigin="anonymous"></script>
</head>
<body id="body1">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

        
        
        	
	<header>
	<p id="Webname">RealHome</p>

	<nav>
	<a href= "login/login.php">Login</a>
	<a href="About.php"> About Us </a>
	<a href="listings.php"> Listings </a>
	<a href="agents.php"> Agents</a>
	<a href="Contact Us.php"> Contact Us </a>
	</nav>
</header>

<!--heading picture-->
   <div id="head">
	   <p id="headp"> A Real Estate Listing Platform<br>
		Your trusted partner in property, Creating homes filled with love.  
		</p>
	</div>
	   <br> 
	   
	   <!-- Welcome Message -->
			<h1>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
			<a href="logout.php" class="logO">Logout</a>
			
			
<main>
	<section id="home">
		<h2>Find Your Dream Home</h2>
		<form id="search-form">
			<input type="text" id="location" placeholder="Enter location" required>
			<input type="number" id="price" placeholder="Max Price" required>
			<button type="submit">Search</button>
		</form>
	</section>

	<section id="featured-listings">
		<h2>Property Listings</h2>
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
</div>

	</section>
</main>


<footer>
			<div id="footerNav">
		  <ul id="ul2" >
			
		<li><a href= "login/login.php">Login</a></li>
		<li> <a href="testimonials.php">Testimonials</a></li>
		<li><a href="About.php"> About Us </a></li>
		<li><a href="agents.php"> Agents</a></li> 
		<li><a href="listings.php"> Listings </a></li> 
		<li><a href="Contact Us.php"> Contact Us</a></li>
		<br>
		  </ul>
		  	  
		<p><br>&copy;2024 RealHome
			<br>
		</p>
	</div>
</footer>
<script src="scripts.js"></script>
<br>

    </body>
    </html>

    <?php
}
else {
    header("Location: index.php");
    exit();
}
?>