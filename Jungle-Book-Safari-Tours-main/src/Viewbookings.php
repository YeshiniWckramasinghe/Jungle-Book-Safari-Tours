<?php
     include 'connectDB.php';
?>


<!DOCTYPE html>
<html>
    <head>
        <title>Jungle Book Safari Tours - Home</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css\ViewbookingCss.css">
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
            <a href="#"> Home</a> <a href="#"> >View & Update</a> >View Bookings
        </div>

        <div class="content">
        <h2>View Bookings</h2><br>
        <table>
            <tr>
                <th>Booking type</th>
                <th>Date</th>
            </tr>
        <?php
                $sql = "SELECT safari_booking.booking_date, package.type AS package_name
                 FROM safari_booking
                 JOIN package ON safari_booking.packageID = package.packageID
                 ORDER BY safari_booking.booking_date DESC";
                $result = mysqli_query($con, $sql);

                if ($result) {
                    while($row = mysqli_fetch_assoc($result)){
                        $package_name = $row['package_name'];
                        $date = $row['booking_date'];
                        echo '<tr>
                        <td scope="row">'.$package_name.'</td>
                        <td>'.$date.'</td>
                        </tr>';
                    }
                } 
         $con->close();
         ?>
        </table>
        </div>
        
        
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