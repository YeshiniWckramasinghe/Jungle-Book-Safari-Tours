
<!DOCTYPE html>
<html>
    <head>
        <title>Jungle Book Safari Tours - Admin Cancel</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css\admin cancel.css">
        <script src="js\main.js">
        </script>
        

    </head>
    <body>
        <header>
            <img src="images\logo.png" style="padding:20px:border:1 solid #C4B274;" id="logo" alt="logo" width="100px" height="50px">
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
<!--REMOVE MAIN TAG AND REPLACE WITH THE NEEDFUL. REMEMBER TO SAVE AS .PHP FILE-->
<main>

        <div class="breadcrumb">
			<a href="#">Home</a> › <a href="#">View & Update</a> › Cancel a Booking
		</div>
			<form style="border: 2px solid black;" method="post" >
			<h1>Cancel a Booking</h1>
            <label for="date">Select the date:</label>
            <input type="date" id="date" name="date" style= "width: 200px;" >
            <button type="submit" style ="float: right;" >Go</button>
			<br>
			<br>
            <label for="bookings">Choose which bookings to cancel:</label>
			
            <?php
include('dbconnection.php');

if (isset($_POST['date'])) {
    $selectedDate = $_POST['date'];
    $sql = "SELECT bookingID, customerID, packageID FROM safari_booking WHERE booking_date = '$selectedDate'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo '<table class="table table-striped">';
        echo '<thead><tr><th>    BookingID  </th><th> CustomerID </th><th> PackageID </th></tr></thead>';
        echo '<tbody>';

        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr><td><input type="checkbox" name="bookingID[]" value="' . $row['bookingID'] . '"></td><td>' . $row['bookingID'] . '</td><td>' . $row['customerID'] . '</td><td>' . $row['packageID'] . '</td></tr>';
        }

        echo '</tbody></table>';

        // Add a button to trigger the deletion
        echo '<button id="deleteButton">Delete Selected</button>';
    } else {
        echo "No results found for the selected date.";
    }
}

// Handle the deletion request
if (isset($_POST['deleteButton'])) {
    $bookingIDs = $_POST['bookingID'];

    foreach ($bookingIDs as $bookingID) {
        $deleteSql = "DELETE FROM safari_booking WHERE bookingID = '$bookingID'";

        if (mysqli_query($con, $deleteSql)) {
            echo "Booking ID $bookingID deleted successfully.<br>";
        } else {
            echo "Error deleting booking ID $bookingID: " . mysqli_error($con);
        }
    }
}

mysqli_close($con);
?>
			<br>
			
        </form>
        

<br>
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
		
        </main>
    </body>
</html>