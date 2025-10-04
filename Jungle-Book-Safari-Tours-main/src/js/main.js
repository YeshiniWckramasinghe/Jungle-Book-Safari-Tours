//js to  make the navbar change color on SCROLL
document.addEventListener('scroll', () => {
    const header = document.querySelector('header');

    if(window.scrollY > 0){
        header.classList.add('scrolled');
    }else{
        header.classList.remove('scrolled');
    }
})

//js to make the admin icon load the login form
/*const adminIcon = document.getElementById('admin');

adminIcon.addEventListener('click', () => {
    alert('LOGIN FORM FOR ADMIN SHOULD LOAD');
  // Redirect to the login page
  window.location.href = 'test.php'; // Replace 'login.html' with the actual path to your login page
});*/

// change name to admin login form!!!!!!!
function loadAdminLogin(){
    alert('LOGIN FORM FOR ADMIN SHOULD LOAD');
    window.location.href = 'test.php';
}
