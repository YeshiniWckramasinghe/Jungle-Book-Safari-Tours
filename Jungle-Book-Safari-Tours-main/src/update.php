<?php
    include('dbconnection.php');
    $id=$_GET['updateid'];
    $sql="Select description from `jungle book safari tours` where id=$id";
    $result=mysqli_query($con,$sql);
    $row=mysqli_fetch_assoc($result);
    $description=$row['description'];

    if(isset($_POST['submit'])){
        $notice=$_POST['textarea'];
        
    
        $query= "update `jungle book safari tours` set id=$id, description='$notice' where id=$id";
        $result=mysqli_query($con,$sql);
    
        if($result){
            echo "<script>alert('Updated successfully!')</script>";
        }else{
            echo "<script>alert('Error')</script>";
        }
    
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Jungle Book Safari Tours - Edit Notice</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <link rel="stylesheet" href="css\main.css">
        <link rel="stylesheet" href="css\txtEditor.css">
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
        <div class="breadcrumb">
			<a href="#">Home</a> > <a href="#">View & Update</a> > Edit Notice
		 </div>

        <h4>Edit Notice</h4>

        <div class="section">
            <div class="row">
                <div class="columnn" style="background-color:whitesmoke;padding: 5px; width: 100%;box-shadow: #00000059 0px 5px 15px;border-radius: 4px;">
                    <div class="first box">
                        <input type="number" id="font-size" min="1" max="100" value="16" onchange="f1(this)">
                    </div>
                    <div class="second box">
                        <button type="button" onclick="f2(this)">
                            <i class="fa-solid fa-bold"></i></button>
                        <button type="button" onclick="f3(this)">
                            <i class="fa-solid fa-italic"></i></button>
                        <button type="button" onclick="f4(this)">
                            <i class="fa-solid fa-underline"></i></button>
                    </div>
                    <div class="third box">
                        <button type="button" onclick="f5(this)">
                            <i class="fa-solid fa-align-left"></i></button>
                        <button type="button" onclick="f6(this)">
                            <i class="fa-solid fa-align-center"></i></button>
                        <button type="button" onclick="f7(this)">
                            <i class="fa-solid fa-align-right"></i></button>
                    </div>
                </div>
                <br>
                <form method="post" class="column">
                    <textarea id="textarea" name="textarea" value=<?php echo $description;?>></textarea><br><br>
                    <button type="submit" name="submit" style="margin-left:470px;width:130px;">Save changes</button>
                </form>
            </div>
        </div>
        
        <br>
        <script src="js\editor.js"></script>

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