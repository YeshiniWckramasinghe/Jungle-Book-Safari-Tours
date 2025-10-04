
<!DOCTYPE html>
<html>
    <head>
        <title>Jungle Book Safari Tours - Home</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css\main.css">
        <link rel="stylesheet" href="css\home.css">
        <script src="js\main.js">
        </script>
        <script src="js\home.js">
        </script>
    </head>
    <body>
        <header>
            <img src="images\logo.png" id="logo" alt="logo" width="100px" height="50px">
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Booking</a></li>
                    <li><a href="gallery.php">Gallery & Blogs</a></li>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Contact us</a></li>
                </ul>
            </nav>
            <a href="#"><img src="images\admin.jpg" id="admin" alt="admin login" width="20px" height="20px"></a>
        </header>

        <section id="imageBg">
            <h1>Jungle Book Safari Tours</h1>
            <div class="mainbutton">
                <a href="#" class="btn">Book Now</a>
            </div>
        </section>

        <?php

include('dbconnection.php');

$sql = "SELECT description FROM notices ORDER BY noticeID DESC LIMIT 1";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    echo '<div style="display: block;
    background-color: #1f3022;
    color:#c2b06f;font-family:georgia; height: 100px; text-align:center; font-size:18px;">';
    while ($row = $result->fetch_assoc()) {
        echo "<br><br>NOTICE: <tr><td>" . $row["description"] . "</td></tr>";
    }
    echo '</div>';
} else {
    echo "Nothing new here! Check back in later!";
}

$con->close();
?>
    

        <div class="container">
        <div class="button-column">
            <button class="button" onclick="changeText('Route 1: Explore the lush Fern Canyon and venture into the Lost Forest, a thrilling jungle safari route teeming with majestic tigers, lions, hippos, and rhinos.')" style="position:relative;left:100px;">+</button>
            <button class="button" onclick="changeText('Route 2: Discover the wonders of Fern Canyon, Lost Forest, Monkey Trail, and Panda Canyon, where you\'ll have the opportunity to spot majestic tigers, lions, hippos, rhinos, playful monkeys, and adorable pandas')" style="position:relative;left:20px;">+</button>
            <button class="button" onclick="changeText('Route 3: Our safari adventure will take us through Fern Canyon, Lost Forest (where we might encounter tigers, lions, hippos, and rhinos), Monkey Trail, Panda Canyon, Birds World, and Elephant Odyssey.')" style="position:relative;left:400px;">+</button>
            <button class="button" onclick="changeText('Route 4: Embark on an epic jungle adventure through Fern Canyon, Lost Forest, Monkey Trail, Panda Canyon, Birds World, Elephant Odyssey, and Water World')" style="position:relative;left:250px;bottom:10px;">+</button>
            <button class="button" onclick="changeText('Route 5: Our safari adventure will take us through Fern Canyon, Lost Forest, Monkey Trail, Panda Canyon, Birds World, Elephant Odyssey, Water World, and Play Ground.')">+</button>
        </div>
        <div class="text-column">
            <h4 id="text">Explore the routes!</h4>
        </div>
    </div>

        <div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
            <img src="images\logo.png" style="padding:20px;border:1 solid #c4b274;" alt="logo" width="150px" height="100px">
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