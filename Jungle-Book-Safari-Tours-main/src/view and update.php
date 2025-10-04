<!DOCTYPE html>
<html>
    <head>
        <title>Jungle Book Safari Tours - View and Update</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css\view and update.css">
        <script src="js\main.js">
        </script>
    </head>
    <body>
        <header>
            <img src="logo.png" style="padding:20px:border:1 solid #C4B274 id="logo" alt="logo" width="100px" height="50px">
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Booking</a></li>
                    <li><a href="#">Gallery & Blogs</a></li>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Contact us</a></li>
		    <li><a href="#">View & Update</a></li>
                </ul>
            </nav>
            <a href="#"><img src="images\admin.jpg" id="admin" alt="admin login" width="20px" height="20px"></a>
        </header>
<!--REMOVE MAIN TAG AND REPLACE WITH THE NEEDFUL. REMEMBER TO SAVE AS .PHP FILE-->
<main>

        <div class="breadcrumb">
			<a href="#">Home</a> ›View & Update
		</div>
		
		<br>
		<div class="container">
        <div class="bookings">
            <h1>Bookings</h1>
                <button><a href="view all.php">View all</a></button>
                <button><a href="admin cancel.php">Cancel a booking</a></button>
        </div>
        <div class="notices">
             <h1>Notices</h1>
             <button><a href="admin notices.php">View and edit notice</a></button>
             <button><a href="publishNotice.php">Publish notice</a></button>
        </div>
</div>
	
		<div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
		    <img src="images\logo.png" id="footerLogo" alt="logo" width="150px" height="100px"> 
           
		
           
    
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
		</div>
        </main>
    </body>
</html>
