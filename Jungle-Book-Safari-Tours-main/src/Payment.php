

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Jungle Book Safari Tours - Home</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/main.css">
        <link rel="stylesheet" href="css/payment.css">
        <script src="js/main.js" defer></script>
        <script src="js/Payment.js" defer></script>
    </head>
    <body>
        <header>
            <img src="images/Logo.JPG" id="logo" alt="logo" width="100" height="50">
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Booking</a></li>
                    <li><a href="#">Gallery & Blogs</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </nav>
            <a href="#"><img src="images/admin.jpg" id="admin" alt="Admin Login" width="20" height="20"></a>
        </header>

        <main>
		
		 <div class="breadcrumb">
			<a href="#">Home</a> ›<a href="#">Tour Packages</a> ›<a href="#">Book a Tour</a> ›Credit & Debit Cards
		 </div>

        <div class="container">
            <h1>Credit & Debit Cards</h1>
            <form id="paymentForm" action="process_payment.php" method="post" onsubmit="return validateForm()">
                <label for="cardholderName">Cardholder Name:</label>
                <input type="text" id="cardholderName" name="cardholderName" placeholder="Enter Name" required>

               
                

                
                
                <label for="cardNumber">Card Number:</label>
                <div class="card-input">
                    <input type="text" id="cardNumber" name="cardNumber" placeholder="Enter Card Number" required>
                    <img src="images/visa.png" alt="Visa Logo" class="card-logo">
                </div>

                <label for="expiryDate">Expiry Date:</label>
                <input type="month" id="expiryDate" name="expiryDate" required>

                <label for="cvv">CVV:</label>
                <input type="text" id="cvv" name="cvv" placeholder="* 3 digits" required>

                <div class="checkbox">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I have read and accept the terms of use, rules of flight, and privacy policy</label>
                </div>

                <div id="errorMessage" style="color: red; display: none;">Please fill in the form correctly.</div>

                <button type="submit" name="submit">Pay Now</button>
            </form>
        </div>

        <footer id="foot" style="background-color: #2b3a2dc4;">
            <img src="images/Logo.JPG" id="footerLogo" alt="logo" width="150" height="100">
            <h4 id="footerhead">Jungle Book Safari Tours</h4>

            <div class="links">
                <div class="imageLinks link1">
                    <h6>Contact Us</h6>
                    <a href="#"><img src="images/phone.png" alt="phone" width="20" height="20"></a>
                    <a href="#"><img src="images/email.png" alt="email" width="20" height="20"></a>
                    <a href="#"><img src="images/address.png" alt="address" width="20" height="20"></a>
                </div>

                <div class="imageLinks link2">
                    <h6>Follow Us</h6>
                    <a href="#"><img src="images/facebook.png" alt="Facebook" width="20" height="20"></a>
                    <a href="#"><img src="images/instagram.png" alt="Instagram" width="20" height="20"></a>
                    <a href="#"><img src="images/whatsapp.png" alt="WhatsApp" width="20" height="20"></a>
                    <a href="#"><img src="images/twitter.png" alt="Twitter" width="18" height="18"></a>
                </div>

                <div class="imageLinks link3">
                    <h6>Learn More</h6>
                    <a href="#">FAQs</a>
                </div>
            </div>
            <p>&copy; 2024 Jungle Book Safari Tours. All rights reserved.</p>
        </footer>
    </body>
</html>