var emailError = document.getElementById("error");
var emailField = document.getElementById("field");

function validateEmail() {
    if (!emailField.value.match(/^[A-Za-z\._\-0-9]*[@][A-Za-z]*[\.][a-z]{2,4}$/)) {
        emailError.innerHTML = "Please enter a valid email";
        emailError.style.color = "red";
        emailField.style.borderColor = "red";
        return false;
    }

    else {
        emailError.innerHTML = "";
        emailField.style.borderColor = "green";
        return true;
    }
        
}