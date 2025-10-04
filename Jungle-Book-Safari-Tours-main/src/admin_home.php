<!DOCTYPE html>

<?php 
    include 'config.php';
?>

<html>
    <head>
        <title>Jungle Book Safari Tours - Admin Home</title>
        <meta charset="utf-8">
        <link rel = "stylesheet" href = "css\main.css">
        <link rel = "stylesheet" href = "css\admin_home.css">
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
                    <li><a href="#">View & Update</a></li>
                </ul>
                </ul>
            </nav>
            <a href="#"><img src="images\admin.jpg" id="admin" alt="admin login" width="20px" height="20px"></a>
        </header>

        <main class = "container">
            <div class = "hello">
                <h2> Hello (Name) </h2>
            </div> <hr>
            
            <div>
                <h3 class = "booking_heading"> Latest Bookings </h3>
                <p> Get a quick overview of all the bookings! </p>

                <div class = "main" id = "main">
                <table>
                    <tr>
                        <th> Booking ID </th>
                        <th> Booking Date </th>
                        <th> Customer ID </th>
                        <th> Package ID </th>
                    </tr>

                <?php 
                    $sql = "SELECT * FROM safari_booking; ";
                    $result = mysqli_query($conn, $sql);
                    $checkResult = mysqli_num_rows($result);

                    if ($checkResult > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr><td>" . $row['bookingID'] . "</td><td>" . $row['booking_date'] . "</td><td>" . $row['customerID'] . "</td><td>" . $row['packageID'] . "</td></tr>";
                        }

                        echo "</table>";
                    }
                ?>

                </table>
                </div>
                
                <button onclick = "hideShow()" class = "btn"> View More </button>
                
                <script>
                    var div = document.getElementById('main');
                    var display = 0;

                    function hideShow() {
                        
                        if (display == 1)
                        {
                            div.style.display = 'none';
                            display = 0;
                        }

                        else 
                        {
                            div.style.display = 'block';
                            display = 1;
                        }
                    }
                </script>
            </div>  <hr>

            <div>
                <h3 class = "notice_heading"> Latest Notices </h3>
                <p> Stay up-to-date with important notices! </p>

                <div class = "main1" id = "main1">

                <?php 
                    $sql = "SELECT * FROM notices; ";
                    $result = mysqli_query($conn, $sql);
                    $checkResult = mysqli_num_rows($result);

                    if ($checkResult > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<p>";
                                echo $row['description'];
                            echo "</p>";
                        }
                    }
                ?>
                </div>

                <button onclick = "hideShow1()" class = "btn"> View More </button> 

                <script>
                    var div1 = document.getElementById('main1');
                    var display = 0;

                    function hideShow1() {
                        if (display == 1)
                        {
                            div1.style.display = 'none';
                            display = 0;
                        }

                        else 
                        {
                            div1.style.display = 'block';
                            display = 1;
                        }
                    }

                </script>

            </div> <hr>

            <div>
                <h3 class = "heading"> Not what you are looking for? </h3>
                <div class = section1>
                    <h5 class = "bookTour"> Book a tour? </h5>
                    <button class = "btn1" > <a href = "home.php"> Log out </a> </button>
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