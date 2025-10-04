<?php
// Include the database connection file
include 'dbConnection.php';

// Initialize a variable to hold any feedback message
$message = '';
$message_display = 'none'; // Flag to control visibility of the message

// Function to generate new customer ID
function generateCustomerID($conn) {
    // Initialize a variable for the new customer ID
    $customerID = 'cus0000001'; // Default value if no records exist

    // Get the current highest customerID in the desired format
    $result = $conn->query("SELECT customerID FROM Cancellation_Request WHERE customerID LIKE 'cus%' ORDER BY customerID DESC LIMIT 1");

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastID = $row['customerID'];

        // Extract the numeric part and increment it
        $number = intval(substr($lastID, 3)) + 1; // Convert to int and increment

        // Format the new customer ID
        $customerID = 'cus' . str_pad($number, 7, '0', STR_PAD_LEFT); // e.g., cus0000002
    }

    return $customerID; // Return the generated customer ID
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $bookingRef = $_POST['ReferenceNumber'];
    $name = $_POST['Name'];
    $contactNumber = $_POST['ContactNumber'];
    $reason = $_POST['ReasonToCancel'];

    // Check if any required fields are empty
    if(empty($bookingRef) || empty($name) || empty($contactNumber) || empty($reason)) {
        $message = "All fields are required!";
        $message_display = 'block'; // Show message if there's an error
    } else {
        // Generate a new customer ID
        $customerID = generateCustomerID($conn);  // Use the function to retrieve a new customerID

        // Prepare the SQL query
        $stmt = $conn->prepare("INSERT INTO Cancellation_Request (customerID, bookingID, name, contactNumber, reason) VALUES (?, ?, ?, ?, ?)");

        // Check if the statement is prepared successfully
        if ($stmt) {
            // Bind parameters
            $stmt->bind_param("sssss", $customerID, $bookingRef, $name, $contactNumber, $reason); // customerID as string

            // Execute the query
            if ($stmt->execute()) {
                // Redirect after successful submission
                header("Location: cancel_tour.php?success=1"); // Redirect with success parameter
                exit; // Make sure to exit to prevent further execution
            } else {
                $message = "Error submitting cancellation request: " . htmlspecialchars($stmt->error);
                $message_display = 'block'; // Show message if there's an error
            }

            // Close the prepared statement
            $stmt->close();
        } else {
            $message = 'Prepare failed: ' . htmlspecialchars($conn->error);
            $message_display = 'block'; // Show message if there's an error
        }
    }
}

// Close the connection after all operations are done
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cancel Tour</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/cancel_tour.css">
    <script src="js/main.js"></script>
</head>

<body>
<header>
    <img src="images/Logo.JPG" id="logo" alt="logo" width="100px" height="50px">
    <nav>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Booking</a></li>
            <li><a href="#">Gallery & Blogs</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Contact us</a></li>
        </ul>
    </nav>
    <a href="#"><img src="images/admin.jpg" id="admin" alt="admin login" width="20px" height="20px"></a>
</header>

<div class="breadcrumb">
    <a href="#">Home</a> ›<a href="#">Booking</a> ›Cancel a Tour
</div>

<div class="container">
    <form action="cancel_tour.php" method="POST">
        <h1>Cancel a Tour</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert" style="display: block;">
                Cancellation request submitted successfully.
            </div>
        <?php elseif ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-25">
                <label for="ReferenceNumber">Booking Reference Number:</label>
            </div>
            <div class="col-75">
                <input type="text" id="ReferenceNumber" name="ReferenceNumber" required>
            </div>
        </div>

        <div class="row">
            <div class="col-25">
                <label for="Name">Name:</label>
            </div>
            <div class="col-75">
                <input type="text" id="Name" name="Name" required>
            </div>
        </div>

        <div class="row">
            <div class="col-25">
                <label for="ContactNumber">Contact Number:</label>
            </div>
            <div class="col-75">
                <input type="text" id="ContactNumber" name="ContactNumber" required 
                       pattern="[0-9]{10}" title="Please enter a valid 10-digit contact number">
            </div>
        </div>

        <div class="row">
            <div class="col-25">
                <label for="ReasonToCancel">Reason to Cancel:</label>
            </div>
            <div class="col-75">
                <textarea id="ReasonToCancel" name="ReasonToCancel" rows="4" cols="50" required></textarea>
            </div>
        </div>

        <br>

        <div class="row">
            <input type="submit" value="Submit" class="submit-btn">
        </div>
    </form>
</div>

<script>
    window.onload = function() {
        // Check if there's a success message
        const messageDiv = document.querySelector('.alert');
        if (messageDiv && messageDiv.style.display === 'block') {
            // Hide the message after 5 seconds (5000 milliseconds)
            setTimeout(function() {
                messageDiv.style.display = 'none';
            }, 5000);
        }
    };
</script>

<div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
    <img src="images/Logo.JPG" id="footerLogo" alt="logo" width="150px" height="100px">
    <h4 id="footerhead">Jungle Book Safari Tours</h4>

    <div class="links">
        <div class="imageLinks link1">
            <h6 class="h1">Contact us</h6>
            <a href="#"><img src="images/phone.png" alt="phone" width="20px" height="20px"></a>
            <a href="#"><img src="images/email.png" alt="email" width="20px" height="20px"></a>
            <a href="#"><img src="images/address.png" alt="address" width="20px" height="20px"></a>
        </div>

        <div class="imageLinks link2">
            <h6 class="h2">Follow us</h6>
            <a href="#"><img src="images/facebook.png" alt="facebook" width="20px" height="20px"></a>
            <a href="#"><img src="images/instagram.png" alt="instagram" width="20px" height="20px"></a>
            <a href="#"><img src="images/whatsapp.png" alt="whatsapp" width="20px" height="20px"></a>
            <a href="#"><img src="images/twitter.png" alt="twitter" width="18px" height="18px"></a>
        </div>

        <div class="imageLinks link3">
            <h6 class="h3">Learn More</h6>
            <a href="#">FAQs</a>
        </div>
    </div>
</div>

<footer>
    Copyright@2024 All rights reserved
</footer>

</body>
</html>
