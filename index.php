<?php
require_once('connection.php');
session_start(); // Start the session at the beginning before any output

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    
    if(empty($email) || empty($pass)) {
        echo '<script>alert("please fill the blanks")</script>';
    } else {
        $query = "SELECT * FROM users WHERE EMAIL='$email'";
        $res = mysqli_query($con, $query);
        if($row = mysqli_fetch_assoc($res)) {
            $db_password = $row['PASSWORD'];
            if(md5($pass) == $db_password) {
                $_SESSION['email'] = $email;
                header("Location: cardetails.php");
                exit(); // Always call exit after header redirection
            } else {
                echo '<script>alert("Enter a proper password")</script>';
            }
        } else {
            echo '<script>alert("Enter a proper email")</script>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <title>Drop & Drive</title>
    <script type="text/javascript">
        window.history.forward();
        function noBack() {
            window.history.forward();
        }
    </script>
    
    <script type="text/javascript">
        function preventBack() {
            window.history.forward(); 
        }
          
        setTimeout("preventBack()", 0);
          
        window.onunload = function () { null };
    </script>
</head>
<body>
<style>
    /* CSS Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* CSS Variables */
:root {
    --main-bg-color: #ff7200;
    --secondary-bg-color: rgba(0, 0, 0, 0.8);
    --font-color: #000;
    --font-hover-color: #ff7200;
    --input-bg-color: transparent;
    --input-border-color: #000;
    --button-bg-color: #ff7200;
    --button-font-color: #fff;
    --button-hover-bg-color: #fff;
    --button-hover-font-color: #ff7200;
}

/* Universal Styles */
body {
    font-family: Arial, sans-serif;
    background: url("images/bg img/slade-lapusnak-z-3lZfFdsj0-unsplash.jpg");
    width: 100%;
    height: 100%;
    background-size:cover;
    background-repeat:no-repeat;
    background-attachment:fixed;
}

/* Background Styles */
.hai, .main {
    width: 100%;
    height: 100%;
   
    animation: infiniteScrollBg 50s linear infinite;
}
/* Navbar Styles */
.navbar {
    max-width: 1200px;
    height: 75px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.icon, .menu, .search {
    height: 70px;
    display: flex;
    align-items: center;
}

.icon {
    width: auto;
}

.logo {
    color:darkorange;
    font-style:italic;
    font-family:'times new roman';
    font-size: 60px;
    font-weight: bold;
    padding-left: 10px;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
}

.menu {
    width: 400px;
    margin-right:40px;
}

.menu ul {
    display: flex;
    justify-content: center;
    align-items: center;
    list-style: none;
  
}

.menu ul li {
    margin-left: 62px;
    font-size: 14px;
}

.menu ul li a {
    text-decoration: none;
    color:White;
    font-family:'times new roman';
    font-weight: bold;
    font-size:23px;
    transition: color 0.6s ease-in-out;
}

.menu ul li a:hover {
    color: orange;
}

.search {
    width: 330px;
    margin-left: auto;
}

.srch, .btn {
    height: 40px;
    margin-top: 13px;
    font-size: 15px;
}

.srch {
    width: 200px;
    background: var(--input-bg-color);
    border: 2px solid var(--input-border-color);
    color: var(--font-color);
    border-right: none;
    border-radius: 5px 0 0 5px;
    padding: 0 10px;
}

.btn {
    width: 100px;
    background: var(--button-bg-color);
    color: var(--button-font-color);
    border: 2px solid var(--input-border-color);
    border-left: none;
    border-radius: 0 5px 5px 0;
}

.srch:focus, .btn:focus {
    outline: none;
}

/* Content Styles */
.content {
    max-width: 1200px;
    margin: 0 auto;
    color:white;
    font-weight: 30px;
    position: relative;
}

.content .par {
    padding: 0 20px 25px;
    letter-spacing: 1.2px;
    line-height: 30px;
    font-style:40px;
    font-weight: 400;
}

.content h1 {
    font-family: 'Times New Roman';
    font-size: 60px;
    padding-left: 10px;
    margin-top: 9%;
    padding-right: 100px;
    letter-spacing: 2px;

}

.content .cn {
    font-family: 'Times New Roman';
    font-size: 20px;
    width: 160px;
    height: 40px;
    background: var(--button-bg-color);
    border: none;
    margin: 10px 0 10px 20px;
   
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.4s ease;
}

.content .cn a {
    text-decoration: none;
    color: var(--font-color);
    transition: color 0.3s ease;
}

.cn:hover {
    background: var(--button-hover-bg-color);
}

.content span {
    color:;
    font-size: 60px;
}

/* Form Styles */
.form {
    width: 300px;
    height: auto;
    background: linear-gradient(to top, var(--secondary-bg-color) 50%, var(--secondary-bg-color) 50%);
    position: absolute;
    top: -20px;
    left: 850px;
    border-radius: 30px;
    padding: 20px;
    color: #f0f0f0;
}

.form h2 {
    width: 220px;
    margin: 2px auto 0;
    padding: 8px;
    font-size: 18px;
    background-color:transparent;
    border-radius: 10px;
    color: var(--main-bg-color);
    text-align: center;
}

.form input {
    width: 240px;
    height: 35px;
    background-color:black;
    border: none;
    border-bottom: blue;
    color: #fff;
    font-size: 15px;
    letter-spacing: 1px;
    margin-top: 30px;
    border-radius:10px;
}

.form input:focus {
    outline: none;
}

::placeholder {
    color: #fff;
}

.btnn {
    width: 240px;
    height: 40px;
    background: transparent;
    border: none;
    margin-top: 30px;
    font-size: 18px;
    cursor: pointer;
    font-weight:10px;
        color: #fff;
    transition:  0.4s ease;
}

.btnn:hover {
    background:lightblue;
    color:black;
}

.btnn a {
    text-decoration: none;
    color: black;
    font-weight: bold;
}

.form .link {
    font-size: 17px;
    padding-top: 20px;
    text-align: center;
}

.form .link a {
    text-decoration: none;
    color: var(--main-bg-color);
}

.liw {
    padding: 15px 0 10px;
    text-align: center;
    color: #fff;
}

.icon a {
    text-decoration: none;
    color: #fff;
}

.icon ion-icon {
    color: #fff;
    font-size: 30px;
    padding: 5px;
    transition: color 0.3s ease;
}

.icon ion-icon:hover {
    color: var(--main-bg-color);
}

/* Admin Button Styles */
.adminbtn {
    width: 150px;
    height: 40px;
    background: var(--button-bg-color);
    border: none;

    border-radius: 10px;
    cursor: pointer;
    color: #fff;
    margin-left:100px;
    transition: background 0.4s ease;
    font-family: 'Times New Roman';
    font-size: 20px;
}

.adminbtn a {
    text-decoration: none;
    color: black;
}
.adminbtn:hover{
    background: var(--button-hover-bg-color);
}



</style>


    <div class="hai">
        <div class="navbar">
            <div class="icon">
                <h2 class="logo">Drop & Drive</h2>
            </div>
            <div class="menu">
                <ul>
                    <li><a href="#">HOME</a></li>
                    <li><a href="aboutus.html">ABOUT</a></li>
                    <li><a href="contactus.html">CONTACT</a></li>
                 
                </ul>
            </div>
            
          
        </div>
        <div class="content">
            <h1>Rent Your <br><span>Dream Car</span></h1>
        
            <p class="par">Live the life of Luxury.<br>
                Just rent a car of your wish from our vast collection.<br>Enjoy every moment with your family<br>
                 Join us to make this family vast.  </p>
            <button class="cn"><a href="register.php">JOIN US</a></button>
            <button class="adminbtn"><a href="adminlogin.php">ADMIN LOGIN</a></button>
            <div class="form">
                <h2>Login Here</h2>
                <form method="POST"> 
                <input type="email" name="email" placeholder="Enter Email Here"  maxlength="25">
                <input type="password" name="pass" placeholder="Enter Password Here"  maxlength="15">
                <input class="btnn" type="submit" value="Login" name="login"></input><br>
               
                </form>
                <p class="link">Don't have an account?<br>
                <a href="register.php">Sign up</a> here</a></p>
                <!-- <p class="liw">or<br>Log in with</p>
                <div class="icon">
                    &emsp;&emsp;&emsp;&ensp;<a href="https://www.facebook.com/"><ion-icon name="logo-facebook"></ion-icon> </a>&nbsp;&nbsp;
                    <a href="https://www.instagram.com/"><ion-icon name="logo-instagram"></ion-icon> </a>&ensp;
                    <a href="https://myaccount.google.com/"><ion-icon name="logo-google"></ion-icon> </a>&ensp;
                    
                </div> -->
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
</body>
</html>
