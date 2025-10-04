<!DOCTYPE html>

<?php 
    include 'config.php';

    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];

        $query = mysqli_query($conn, " INSERT INTO contact_us (name, email, message) VALUES ('$name', '$email', '$message') ");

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
        <title>Jungle Book Safari Tours - Home</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css\main.css">
        <link rel="stylesheet" href="css\contact_us.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	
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
		    <a href="#">Home</a> › Contact Us
		</div>

        <main>
            <div class = "container">
                <div class = "left">
                    <h3 class = "heading"> GET IN TOUCH </h3>
                    <p class = "text"> We are here for you! How can we help? </p>
                    <form method = "POST">
                        <div class = "inputBox">
                            <input type = "text" name = "name" class = "name" placeholder = "Enter your name" required>
                        </div>

                        <div class = "inputBox">
                            <input type = "email" name = "email" class = "email" id = "field" placeholder = "Enter your email" onkeyup = "validateEmail()" required>
                            <span id = "error"></span>
                        </div>

                        <div class = "inputBox">
                            <textarea name = "message" class = "message" placeholder = "Enter your message..." required></textarea>
                        </div>

                        <button class = "btn" name = "submit">Submit</button>
                    </form>

                    <script src="js\contact_us.js"></script>
                    
                </div>
                <div class = "right">
                    <div class = "picture">
                        <img src = "images\contact1.jpeg" alt = "contact_us">
                    </div>
                    <div class = "contactInfo">
                        <div class = "infoBox">
                            <div class = "icon">
                                <i class="fa-solid fa-phone"> </i>
                            </div>
                            <div class = "text">
                                <p> 011-2282288 </p>
                            </div>
                        </div>
                        <div class = "infoBox">
                            <div class = "icon">
                                <i class="fa-solid fa-location-dot"> </i>
                            </div>
                            <div class = "text">
                                <p> 482A, Gamunupura, Sri Lanka </p>
                            </div>
                        </div>
                        <div class = "infoBox">
                            <div class = "icon">
                                <i class="fa-solid fa-envelope"> </i>
                            </div>
                            <div class = "text">
                                <p> info@jungle_book_safari.lk </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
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