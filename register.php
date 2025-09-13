<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>REGISTRATION</title>
   <link rel="stylesheet" href="css/regs.css" type="text/css">
</head>
<body>
    
<?php

require_once('connection.php');
if(isset($_POST['regs']))
{
    $fname=mysqli_real_escape_string($con,$_POST['fname']);
    $lname=mysqli_real_escape_string($con,$_POST['lname']);
    $email=mysqli_real_escape_string($con,$_POST['email']);
    $lic=mysqli_real_escape_string($con,$_POST['lic']);
    $ph=mysqli_real_escape_string($con,$_POST['ph']);
   
    $pass=mysqli_real_escape_string($con,$_POST['pass']);
    $cpass=mysqli_real_escape_string($con,$_POST['cpass']);
    $Pass=md5($pass);
    if(empty($fname)|| empty($lname)|| empty($email)|| empty($lic)|| empty($ph)|| empty($pass))
    {
        echo '<script>alert("please fill the place")</script>';
    }
    else{
        if($pass==$cpass){
        $sql2="SELECT *from users where EMAIL='$email'";
        $res=mysqli_query($con,$sql2);
        if(mysqli_num_rows($res)>0){
            echo '<script>alert("EMAIL ALREADY EXISTS PRESS OK FOR LOGIN!!")</script>';
            echo '<script> window.location.href = "index.php";</script>';

        }
        else{
        $sql="insert into users (FNAME,LNAME,EMAIL,LIC_NUM,PHONE_NUMBER,PASSWORD) values('$fname','$lname','$email','$lic',$ph,'$Pass')";
        $result = mysqli_query($con,$sql);
          

        
        if($result){
            echo '<script>alert("Registration Successful Press ok to login")</script>';
            echo '<script> window.location.href = "index.php";</script>';       
           }
        else{
            echo '<script>alert("please check the connection")</script>';
        }
    
        }

        }
        else{
            echo '<script>alert("PASSWORD DID NOT MATCH")</script>';
            echo '<script> window.location.href = "register.php";</script>';
        }
    }
}


?>



  <style>
         /*body{
        background-image:url('images/carbg5.jpg');
        background-size: auto;
        background-position:unset;
         /* background-repeat: ; */
        }
      input#psw{
    width:300px;
    border:1px solid #ddd;
    border-radius: 3px;
    outline: 0;
    padding: 7px;
    background-color:transparent;
    box-shadow:inset 1px 1px 5px blue;
}
input#cpsw{
  width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    margin-top: 6px;
    margin-bottom: 16px;
    background-color:transparent;
    color: #fff;
}
  

#message p {
  padding: 10px 35px;
  font-size: 18px;
}

/* Add a green text color and a checkmark when the requirements are right */
.valid {
  color: green;
}

.valid:before {
  position: relative;
  left: -35px;
  content: "✔";
}

/* Add a red text color and an "x" icon when the requirements are wrong */
.invalid {
  color: red;
}

.invalid:before {
  position: relative;
  left: -35px;
  content: "✖";
}
    /*-------------*/
 * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background: url("images/bg img/1.webp");
  background-size: 100% 100%;
  object-fit:cover;
  background-position: center;
  background-repeat:no-repeat;

  font-family: 'Times New Roman';
}

.main {
  width: 600px;
  
  margin: 100px auto;
  margin-top: 30px;
  padding: 20px;
  background:transparent;
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btnn {
  width: 100%;
  height: 50px;
  background: linear-gradient(135deg, #ff7200, #ff9500);
  border: none;
  margin-top: 30px;
  font-size: 18px;
  border-radius: 10px;
  cursor: pointer;
  color: #fff;
  transition: background 0.4s ease;
}

.btnn:hover {
  background: linear-gradient(135deg, #ff9500, #ff7200);
}

.btnn a {
  text-decoration: none;
  color: #fff;
  font-weight: bold;
  display: inline-block;
  width: 100%;
  height: 100%;
  line-height: 50px;
  text-align: center;
}

h2 {
  text-align: center;
  padding: 20px;
  font-family: 'Times New Roman', serif;
  color: white;
}

.register {
  background-color: rgba(0, 0, 0, 0.7);
  padding: 20px;
  border-radius: 10px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: 2px 2px 15px rgba(0, 0, 0, 0.3);
  color: #fff;
  text-align: center;
}

form#register {
  margin: 20px;
  background: transparent;
  padding: 20px;
  border-radius: 10px;
 transition: background 0.4s ease;
}


label {
  font-family: 'Times New Roman', serif;
  font-size: 18px;

  color: white;
  text-align: left;
  display: block;
  margin-top: 10px;
}

input#name {
  width: 100%;
  border: 1px solid white;
  border-radius: 5px;
  outline: 0;
  
  padding: 10px;
  background-color:transparent;
  box-shadow: blue;
  margin-top: 10px;
  color: #fff;
}

input#name:focus {
  background-color:transparent;;
}

#back {
  width: 300px;
  height: 40px;
  background: linear-gradient(135deg, #ff7200, #ff9500);
  border: none;
  margin-top: 10px;
  font-size: 18px;
  border-radius: 10px;
  cursor: pointer;
  transition: background 0.4s ease, color 0.4s ease;
}

#back:hover {
  background: black;
  color: #ff7200;
}

#back a {
  text-decoration: none;
  color: inherit;
  font-weight: bold;
  display: inline-block;
  width: 100%;
  height: 100%;
  line-height: 40px;
  text-align: center;
}

#fam {
  color:white;
  font-family: 'Times New Roman';
  font-size: 30px;
  padding-left: 250px;
  margin-top: 10px;
  text-align: center;
  letter-spacing: 2px;
  display: inline-block;
}

.reg {
  width: 100%;
}

input {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
  margin-top: 6px;
  margin-bottom: 16px;
  background-color: transparent;
  color: #fff;
}

input:focus {
  background: rgba(255, 255, 255, 0.7);
}

.container {
  background-color: #f1f1f1;
  padding: 20px;
}

#message {
  display: none;
  background: #f1f1f1;
  color: #000;
  position: relative;
  padding: 20px;
  margin-top: 10px;
  border-radius: 5px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

#message p {
  padding: 10px 35px;
  font-size: 18px;
}

.valid {
  color: green;
}

.valid:before {
  position: relative;
  left: -35px;
  content: "✔";
}

.invalid {
  color: red;
}

.invalid:before {
  position: relative;
  left: -35px;
  content: "✖";
}
</style>

    
    <h1 id="fam" style="margin-left:650px;"></h1>
 <div class="main">
        
        <div class="register">
       
        
        <form id="register" action="register.php" method="POST"> 
        <h2>Register Here</h2>
        <br>   
        <label>First Name:</label>
<br>
<input type="text" name="fname" id="name" placeholder="Enter Your First Name" required pattern="[A-Za-z]+" 
title="Please enter alphabetic characters only." maxlength="20">

            <br>

            <label>Last Name : </label>
            <br>
            <input type="text" name="lname" id="name" placeholder="Enter Your Second Name" required pattern="[A-Za-z]+" maxlength="20"
>

            <label>Email : </label>
            <br>
            <input type="email" name="email"
            id="name" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="ex: example@gmail.com"placeholder="Enter Valid Email" required>
            <br>
            
            <label>License number : </label>
            <br>
            <input type="text" name="lic"
            id="name" placeholder="Enter Your License number"  maxlength="15"required>
            <br>

            <label>Phone Number : </label>
            <br>
            <input type="tel" name="ph" maxlength="10" onkeypress="return onlyNumberKey(event)"
            id="name" placeholder="Enter Your Phone Number" required>
            <br>

            

            <label>Password : </label>
            <br>
            <input type="password" name="pass" maxlength="12"
            id="psw" placeholder="Enter Password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required>
            <br><br>
            <label>Confirm Password : </label>
            <br>
            <input type="password" name="cpass" 
            id="cpsw" placeholder="Renter the password" required>
            <br><br>
           

            <input type="submit" class="btnn"  value="REGISTER" name="regs" style="background-color: #ff7200;color: white">
            <button id="back"><a href="index.php">HOME</a></button>
        
        
        </input>
            
        </form>
        </div> 
    </div>
    <div id="message">
  <h3>Password must contain the following:</h3>
  <p id="letter" class="invalid">A <b>lowercase</b> letter</p>
  <p id="capital" class="invalid">A <b>capital (uppercase)</b> letter</p>
  <p id="number" class="invalid">A <b>number</b></p>
  <p id="length" class="invalid">Minimum <b>8 characters</b></p>
</div>
<script>
var myInput = document.getElementById("psw");
var letter = document.getElementById("letter");
var capital = document.getElementById("capital");
var number = document.getElementById("number");
var length = document.getElementById("length");

// When the user clicks on the password field, show the message box
myInput.onfocus = function() {
  document.getElementById("message").style.display = "block";
}

// When the user clicks outside of the password field, hide the message box
myInput.onblur = function() {
  document.getElementById("message").style.display = "none";
}

// When the user starts to type something inside the password field
myInput.onkeyup = function() {
  // Validate lowercase letters
  var lowerCaseLetters = /[a-z]/g;
  if(myInput.value.match(lowerCaseLetters)) {
    letter.classList.remove("invalid");
    letter.classList.add("valid");
  } else {
    letter.classList.remove("valid");
    letter.classList.add("invalid");
}

  // Validate capital letters
  var upperCaseLetters = /[A-Z]/g;
  if(myInput.value.match(upperCaseLetters)) {
    capital.classList.remove("invalid");
    capital.classList.add("valid");
  } else {
    capital.classList.remove("valid");
    capital.classList.add("invalid");
  }

  // Validate numbers
  var numbers = /[0-9]/g;
  if(myInput.value.match(numbers)) {
    number.classList.remove("invalid");
    number.classList.add("valid");
  } else {
    number.classList.remove("valid");
    number.classList.add("invalid");
  }

  // Validate length
  if(myInput.value.length >= 8) {
    length.classList.remove("invalid");
    length.classList.add("valid");
  } else {
    length.classList.remove("valid");
    length.classList.add("invalid");
  }
}
</script>  
<script>
    function onlyNumberKey(evt) {
          
        // Only ASCII character in that range allowed
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
</script>
</body>
</html>