process_payment.php

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture form data
    $cardholder_name = htmlspecialchars($_POST['cardholderName']);
    $card_number = htmlspecialchars($_POST['cardNumber']);
    $expiry_date = htmlspecialchars($_POST['expiryDate']);
    $cvv = htmlspecialchars($_POST['cvv']);

    // Validate card number (dummy validation for length, more can be added as needed)
    if (strlen($card_number) < 13 || strlen($card_number) > 19) {
        echo "Invalid card number.";
        exit;
    }

    // Validate CVV (dummy validation, actual validation should follow the card type rules)
    if (strlen($cvv) !== 3) {
        echo "Invalid CVV.";
        exit;
    }

    // Example of displaying the received data
    echo "<h2>Payment Details Received</h2>";
    
    echo "<h3>Card Information</h3>";
    echo "Cardholder Name: " . $cardholder_name . "<br>";
    echo "Card Number: " . str_repeat('*', strlen($card_number) - 4) . substr($card_number, -4) . "<br>"; // Mask card number
    echo "Expiry Date: " . $expiry_date . "<br>";
    echo "CVV: *<br>"; // Mask CVV
    
    // Additional processing logic (e.g., sending data to payment gateway) should go here
    
    echo "<h3>Thank you for your payment.</h3>";
}
else {
    echo "Invalid request.";
}
?>