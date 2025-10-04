<!DOCTYPE html>

<?php 
    include 'config.php';

    if (isset($_POST['submit'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $query = mysqli_query($conn, " INSERT INTO admin_login (username, password) VALUES ('$username', '$password') ");

        if ($query) {
            echo "<script> alert ('Record inserted successfully!') </script>";
        }

        else {
            echo "<script> alert ('Error in inserting record!') </script>";
        }
    }
?>

<html>
	<head>
		<title> Admin Login </title>
		<link rel = "stylesheet" href = "css\main.css">
		<link rel = "stylesheet" href = "css\admin_login.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<script src = "js\main.js">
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
		
		<div class = "container">
			<form method = "POST">
				<!-- <i class="fa-solid fa-xmark" id = "icon"></i> -->
                <div class = "card">
				    <h3> Admin Login </h3>
				
				    <div class = "input_box">
					    <label for = "username"> Username </label>
					    <input type = "text" name = "username" id = "username" required> <br> <br>
			    	</div>
				
				    <div class = "input_box">
					    <label for = "password"> Password </label>
					    <input type = "password" name = "password" id = "password" pattern="(?=.+\d)(?=.+[a-z])(?=.+[A-Z]).{8}" required> <br> <br>
				    </div>
				
				    <p class = "acc"> Do not have an account? Please contact your Administrator </p> <br>
				
				    <button type = "submit" class = "btn" id = "submit" name = "submit"  onclick = "validateForm()">
                    Login </button></a><br> <br>
                </div>
            </form>

            <script src = "js\admin_login.js"></script>
		</div>
		
		<div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
            <img src="images\logo.png" id="footerLogo" alt="logo" width="150px" height="100px">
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
		</div>
	</body>
</html>
