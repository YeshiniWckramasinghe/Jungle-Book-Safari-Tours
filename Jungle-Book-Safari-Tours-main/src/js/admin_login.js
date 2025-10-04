
      function validateForm() {
        
        var username = document.getElementById("username").value;
        var password = document.getElementById("password").value;
      
        // Check if any of the fields are empty
        if (username === "" || password === "") {

          //display an error message or prevent submission
          alert("Please fill in all required fields.");
          return false; 
        }
        
        else {
          //redirect to the admin home page
          window.location.href = "admin_home.php";
          return true; 
        }
      }





  