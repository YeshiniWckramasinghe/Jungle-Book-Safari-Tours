<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width = device-width, initial-scale = 1.0">
	<link rel = "stylesheet" href = "css\packagesCss.css">
	<link rel = "stylesheet" href = "css\main.css">
	<script src="js\main.js">
     </script>
</head>
<body>
    <header>
            <img src="images\logo.png" id="logo" alt="logo" width="100px" height="50px">
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Booking</a></li>
                    <li><a href="#">Gallery & Blogs</a></li>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Contact us</a></li>
                </ul>
            </nav>
            <a href="#"><img src="images\admin.jpg" id="admin" alt="admin login" width="20px" height="20px"></a>
        </header>
		<br>
        <div class="breadcrumb">
            <a href="#"> Home</a> <a href="#"> >Booking</a> >Tour Packages
        </div>
	<div class = "container">
	<br>
		<div class =  "box">
			<h2>Luxury Package</h2>
				<ul>
				<li>Stay in high-end lodges or luxury tents with all modern amenities.</li>
				<li>Personalized safari tours with experienced guides.</li>
				<li> Hot air balloon rides, private sundowners, and more.</li>
				</ul>
				<br>
				<p>Price per adult: Rs.2000<br>
				Price per child: Rs.1000<br></p>
				<button onclick = "bookNow('Luxury Package', 2000, 1000)">Book now </button>
		</div>
		<div class = "box">
			<h2>Premium Package</h2>
				<ul>
				<li>Stay in well-appointed lodges or tents with essential amenities.</li>
				<li>Join small group safaris with knowledgeable guides.</li>
				<li>Nature walks, bird watching, and more.</li>				
				</ul>
				<p>Price per adult: Rs.1600<br>
				Price per child: Rs.800<br></p>
				<button onclick = "bookNow('Premium Package', 1600, 800)">Book now </button>
		</div>
		<div class = "box">
			<h2>Adventure Package</h2>
				<ul>
				<li>Stay in basic tents or campsites close to nature.</li>
				<li> Experience safaris with a focus on wildlife tracking.</li>
				<li>Activities like canoeing, rock climbing, and more.</li>			
				</ul>
				<p>Price per adult: Rs.1000<br>
				Price per child: Rs.500<br></p>
				<button onclick = "bookNow('Adventure Package', 1000, 500)">Book now </button>
		</div>
		<div class = "box">
			<h2>Private Package</h2>
				<ul>
				<li>Entire safari vehicle and guide for your group only.</li>
				<li>Decide your own game drive times and activities.</li>
				<li> Accommodate dietary preferences, special occasions, etc.</li>
				</ul><br>
				<p>Price per adult: Rs.800<br>
				Price per child: Rs.400<br></p>
				<button onclick = "bookNow('Private Package', 800, 400)">Book now </button>
		</div>
		<div class = "box">
			<h2>Family Package</h2>
				<ul>
				<li>Stay in accommodations suitable for families with children.</li>
				<li>Safaris designed to be informative and engaging for kids.</li>
				<li>Special activities like nature walks, animal tracking lessons, and more.</li>
				</ul>
				<p>Price per adult: Rs.600<br>
				Price per child: Rs.300<br></p>
				<button onclick = "bookNow('Family Package', 600, 300)">Book now </button>
		</div>
		<br>
	</div>
	<script>
	function bookNow(packageName, adultPrice, childPrice) {
		localStorage.setItem('selectedPackage', packageName);
		window.location.href = `bookingForm.php?package=${packageName}&adults=${adultPrice}&children=${childPrice}`;
	}
	</script>

	<div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
            <img src="images\logo.png" style = "padding:20px; border:1 solid #c4b274" id="footerLogo" alt="logo" width="150px" height="100px">
            <h4 id="footerhead">Jungle Book Safari Tours</h4>

           
    
            <div class="links">
   
         <div class="imageLinks link1">
                <h6 class="h1">Contact us</h6>
                <a href="#"><img src="images\phone.png" alt="phone" width="20px" height="20px"></a>
                <a href="#"><img src="images\email.png" alt="email" width="20px" height="20px"></a>
                <a href="#"><img src="images\address.png" alt="address" width="20px" height="20px"></a>
                </div>

                <div class="imageLinks link2">
                <h6 class="h2">Follow us</h6>
                <a href="#"><img src="images\facebook.png" alt="facebook" width="20px" height="20px"></a>
                <a href="#"><img src="images\instagram.png" alt="instagram" width="20px" height="20px"></a>
                <a href="#"><img src="images\whatsapp.png" alt="whatsapp" width="20px" height="20px"></a>
                <a href="#"><img src="images\twitter.png" alt="twitter" width="18px" height="18px"></a>
                </div>

                <div class="imageLinks link3">
                <h6 class="h3">Learn More</h6>
                <a href="#">FAQs</a>
                </div>
        </div>
        <footer>
                Copyright@2024 All rights reserved
            </footer>
</body>
</html>