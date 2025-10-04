<?php 
    include 'config.php'; 
 ?>

<!DOCTYPE html>
<html>
    <head>
        <title>Jungle Book Safari Tours - Home</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="css\admin notices.css">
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
		
		
        <div class="breadcrumb">
			<a href="#">Home</a> › <a href="#">View & Update</a> › Notices
		</div>
		
		<div class="header">
        <h2>Notices</h2> 
		<select id="filter">
            <option value="latest" selected>Latest</option>
            <option value="oldest">Oldest</option>
        </select>
        </div>

		<br>


        <div class="container">
            
        


        <table>
            <tr>
                <th>Notice ID</th>
                <th>Notice</th>
                <th>Created Date</th>
                <th></th>
                <th></th>
            </tr>
            <?php
               
                $sql = "SELECT * from `notices` ORDER BY createdDate DESC";
                $result = mysqli_query($conn,$sql);

                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['noticeID'];
                        $dis = $row['description'];
                        $date = $row['createdDate'];
                        echo '<tr>
                                <th scope="row">' . $id . '</th>
                                <td>' . $dis . '</td>
                                <td>' . $date . '</td>
                                     <td><button class="edit-button">Edit</button></td>
                                     <td><button class="delete-button">Delete</button></td>
                              </tr>';
                    }
                }
                $conn->close();
            ?>
        </table>

	
	 <script>
	 
		function editNotice(notice) {
            notice.classList.add("editing");
            notice.querySelector(".edit-form").style.display = "block";
        }

        function saveNotice(editForm) {
            const notice = editForm.parentNode;
            const newText = notice.querySelector("input").value;
            notice.querySelector("p").textContent = newText;
            notice.classList.remove("editing");
            editForm.style.display = "none";
        }

        function cancelEdit(editForm) {
            const notice = editForm.parentNode;
            notice.classList.remove("editing");
            editForm.style.display = "none";
        }
		
        function confirmDelete(button) {
            if (confirm("Are you sure you want to delete this notice?")) {
                button.parentNode.remove();
            }
        }
    </script>

        

	
<br>
        <div id="foot" style="background-color:#2b3a2dc4; height: 100%;">
		    <img src="images\logo.png" id="footerLogo" alt="logo" width="150px" height="100px"> 
           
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