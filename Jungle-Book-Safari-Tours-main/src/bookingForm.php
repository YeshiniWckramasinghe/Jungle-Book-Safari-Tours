
<!DOCTYPE html>
<html>
    <head>
        <title>Jungle Book Safari Tours - Home</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css\formCss.css">
        <link rel="stylesheet" href="css\main.css">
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
            <a href="#"> Home</a> <a href="#"> >Booking</a> <a href="#"> >Tour Packages</a> >Book a tour
        </div>
        <div class = "container">`
	        <form method="POST">
		        <h2 align="center">Book a tour</h2>
		        <h3>Personal Information</h3>
		        Name <input type="text" name="name" required><br><br>
		        Conatact Number <input type="tel" name="contact" maxlength="10" pattern="\d{10}"><br><br>
		        Email <input type="email" name="email" required><br>
	
		        <h3>Tour Information</h3>
		        Booking Date <input type="date" name="booking_date" required><br><br>
		        Package <input type="text" name="package_type" id="package" readonly><br><br>
		        No of Adults <input type="number" name-"no_of_adults" id="adults" min="0" required oninput="calculateJeeps()"><br><br>
		        No of Children<br>(Below 12) <input type="number" name-"no_of_children" id="children" min="0" oninput="calculateJeeps()"><br><br>
		        No of Jeeps <input type="text" id="jeeps" readonly><br><br>
		        <button type="button"  onclick="calcPayment()">Proceed request</button><br>

                <div id="popup" class="popup">
                <h3>Payment Details</h3>
                <p id="result"></p>
                <h5>Please confirm your payment.</h5>
                <button type="submit" name="confirm" onclick="confirmSubmission()">Confirm</button>
        
                </div>
               
	        </form>
            <br><br>
        </div>

        <script>
            const selectedPackage = localStorage.getItem('selectedPackage');
            document.getElementById('package').value = selectedPackage;
    
            function calculateJeeps() {
                const adults = parseInt(document.getElementById('adults').value) || 0;
                const children = parseInt(document.getElementById('children').value) || 0;
        
                const totalPeople = adults + children;
                const jeepsNeeded = Math.ceil(totalPeople / 6);
                document.getElementById('jeeps').value = jeepsNeeded;
            }

            const urlParams = new URLSearchParams(window.location.search);
            const adultPrice = parseFloat(urlParams.get('adults'));
            const childPrice = parseFloat(urlParams.get('children'));
        
            function calcPayment() {
                const adults = parseInt(document.getElementById('adults').value) || 0;
                const children = parseInt(document.getElementById('children').value) || 0;
    
                const total = (adults * adultPrice) + (children * childPrice);
                document.getElementById('result').innerText = `Your total payment: Rs.${total}.00`;
        
              openPopup();
            }
            function openPopup() {
                document.getElementById('popup').classList.add('active');
            }

            function closePopup() {
                document.getElementById('popup').classList.remove('active');
            }
           
            function confirmSubmission() {
                document.getElementById('bookingForm').submit();
                closePopup();
            }
            
        </script>
        <?php
            include 'connectDB.php';

            if(isset($_POST['confirm'])){
            $name = $_POST['name'];
            $contact = $_POST['contact'];
            $email = $_POST['email'];

            $query = "INSERT INTO customer( `name`, `contact`, `email`) VALUES ('$name', '$contact', '$email')";
            $query_run = mysqli_query($con,$query);

            if(!$query_run){
                 echo "Error";
            }
        }

 ?>

            <div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
            <img src="images\logo.png" style= "padding:20px; border:1 solid #c4b274" id="footerLogo" alt="logo" width="150px" height="100px">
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