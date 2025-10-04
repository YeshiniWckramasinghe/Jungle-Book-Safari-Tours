<!DOCTYPE html>
<html lang="en">

    <head>
        <title> User Notices </title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css\main.css">
        <link rel="stylesheet" href="css\User_notices.css">
        <script src="js\main.js">
        </script>
        <script src="js\User_notices.js">
        </script>
       
    </head>

    <body>
    <header>
            <img src="images\Logo.JPG" id="logo" alt="logo" width="100px" height="50px">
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

        <div class="breadcrumb">
			<a href="#">Home</a> ›Notices
		 </div>

    
    
    <main>
       
        <h1>Notices</h1>
        
        <div class="notices">
            <div class="notice">
                <div class="notice-header" onclick="toggleNotice(this)">
                    <span>Notice 1: Safari Booking Update</span>
                    <span>▼</span>
                </div>
                <div class="notice-content">
                Due to high demand, we recommend booking your safari experience at least two weeks in advance. This will ensure your preferred date and time are available. For group bookings, please contact our support team for assistance.
                </div>
            </div>
            <div class="notice">
                <div class="notice-header" onclick="toggleNotice(this)">
                    <span>Notice 2: Wildlife Safety Guidelines</span>
                    <span>▼</span>
                </div>
                <div class="notice-content">
                For your safety and the protection of wildlife, all visitors are required to follow our safety guidelines during the safari. Please remain in the designated vehicles at all times and avoid feeding or interacting with the animals. Your cooperation is crucial in preserving the natural habitat.
                </div>
            </div>
            <div class="notice">
                <div class="notice-header" onclick="toggleNotice(this)">
                    <span>Notice 3: Safari Timings Change</span>
                    <span>▼</span>
                </div>
                <div class="notice-content">
                Please note that starting next month, the safari timings will be adjusted. Morning safaris will run from 6:00 AM to 9:00 AM, and evening safaris from 4:00 PM to 7:00 PM. We recommend arriving 15 minutes before your scheduled departure.
                </div>
            </div>
            <div class="notice">
                <div class="notice-header" onclick="toggleNotice(this)">
                    <span>Notice 4: Temporary Park Closure</span>
                    <span>▼</span>
                </div>
                <div class="notice-content">
                The Wild Forest Safari Park will be closed for maintenance from October 10th to October 15th. During this period, all safari activities will be paused. We apologize for any inconvenience and appreciate your understanding as we work to improve your experience.
                </div>
            </div>
        </div>
    </main>
    
   
   

<div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
            <img src="images\Logo.JPG" id="footerLogo" alt="logo" width="150px" height="100px">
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