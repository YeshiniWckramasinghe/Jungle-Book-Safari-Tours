function validateForm() {
    let isValid = true;
    
    // Validate Cardholder Name (no numbers or special characters allowed)
    const cardholderName = document.getElementById('cardholderName').value;
    const nameError = document.getElementById('nameError');
    if (!/^[a-zA-Z\s]+$/.test(cardholderName)) {
        nameError.textContent = 'Cardholder Name should only contain letters.';
        isValid = false;
    } else {
        nameError.textContent = ''; // Clear error message
    }

    // Validate Card Number (numbers only and minimum 8 digits)
    const cardNumber = document.getElementById('cardNumber').value;
    const cardNumberError = document.getElementById('cardNumberError');
    if (cardNumber.length < 8 || cardNumber.length > 16 || !/^\d+$/.test(cardNumber)) {
        document.getElementById('errorMessage').textContent = 'Card Number must be 8-16 digits.';
        document.getElementById('errorMessage').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('errorMessage').style.display = 'none';
    }

    // Validate CVV (exactly 3 digits)
    const cvv = document.getElementById('cvv').value;
    if (!/^\d{3}$/.test(cvv)) {
        document.getElementById('errorMessage').textContent = 'CVV must be 3 digits.';
        document.getElementById('errorMessage').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('errorMessage').style.display = 'none';
    }

    return isValid; // Allow form submission if everything is valid
}