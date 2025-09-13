<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAR BOOKING</title>
    <!-- <link  rel="stylesheet" href=""> -->
    <script type="text/javascript">
        function preventBack() {
            window.history.forward(); 
        }
          
        setTimeout("preventBack()", 0);
          
        window.onunload = function () { null };
    </script>



</head>
<body  background="images/bg img/IMG_20240531_002038_359.jpg">
<style>
*{
    margin: 0;
    padding: 0;
    font-family:'times new roman';
}

div.main{
    width: 400px;
    margin: 100px auto 0px auto;
}
.btnn{
    width: 240px;
    height: 40px;
    background: #ff7200;
    border:none;
    margin-top: 30px;
    margin-left: 30px;
    font-size: 18px;
    border-radius: 10px;
    
    color:#fff;
    transition: 0.4s ease;
}

.btnn:hover{
    background: #fff;
    color:#ff7200;
}

.btnn a{
    text-decoration: none;
    color: black;
    font-weight: bold;
}

h2{
    text-align: center;
    padding: 20px;
    font-family:'times new roman';

}
div.register{
    background-color: rgba(0,0,0,0.6);
    width: 100%;
   
    font-size: 18px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 2px 2px 15px rgba(0,0,0,0.3);
    color: #fff;

}

form#register{
    margin: 40px;

}

label{
    font-family:'times new roman';
    font-size: 18px;
    font-style: italic;
    background:transparent;
}

input#name{
    width:300px;
    border:1px solid #ddd;
    border-radius: 3px;
    outline: 0;
    padding: 7px;
    background-color:transparent;
    box-shadow:inset 1px 1px 5px rgba(0,0,0,0.3);
}

input#dur{
    width:300px;
    border:1px solid #ddd;
    border-radius: 3px;
    outline: 0;
    padding: 7px;
    color:white;

    background-color:transparent;
    box-shadow:inset 1px 1px 5px rgba(0,0,0,0.3);
}

input#dfield{
    width:300px;
    border:1px solid #ddd;
    border-radius: 3px;
    outline: 0;
    padding: 7px;
    color:white;

    background-color: transparent;
    box-shadow:inset 1px 1px 5px rgba(0,0,0,0.3);
}

input#datefield{
    width:300px;
    color:white;
    border:1px solid #ddd;
    border-radius: 3px;
    outline: 0;
    padding: 7px;
    background-color:transparent;
    box-shadow:inset 1px 1px 5px rgba(0,0,0,0.3);
    color:white;
}

*{
    margin: 0;
    padding: 0;

}
.hai{
    width: 100%;
    height: 0px;
    
    
}
.main{
    width: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0)50%, rgba(0,0,0,0)50%);
    background-position: center;
    background-size: cover;
    
  
}
.navbar{
    width: 1200px;
    height: 75px;
    margin: auto;
    
}

.icon{
    width:auto;
    float: left;
    height : 70px;
}

.logo {
    color: white;
    font-style: italic;
    font-family: 'times new roman';
    font-size: 50px;
    font-weight: bold;
    padding-left: 0;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    margin-left: 0;
}
.menu{
    width: 400px;
    float: left;
    height: 70px;

}

ul{
    float: left;
    margin-left:140px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: black;
    font-style:18px;
}

ul li{
    list-style: none;
    margin-left: 80px;
    margin-top: 20px;
    font-size: 14px;
    color: black;

}

ul li a{
    text-decoration: none;
    color:white;
    width: 20px;
    font-family:'times new roman';
    font-weight: bold;
    transition: 0.4s ease-in-out;

}

ul li a:hover{
    color:orange;

}

.nn{
    width:100px;
    background: #ff7200;

    border:none;
    height: 40px;
    font-size: 18px;
    border-radius: 10px;
    cursor: pointer;
    color:white;
    transition: 0.4s ease;
    

}

.nn a{
    text-decoration: none;
    color: black;
    font-weight: bold;
    
}

.circle{
    border-radius:50%;
    width:55px;
}

.phello{
    width: 200px;
    margin-left: -50px;
    padding: 0px;
}




</style>


<?php 

    require_once('connection.php');
    session_start();
 
    $carid=$_GET['id'];
    
    $sql="select *from cars where CAR_ID='$carid'";
    $cname = mysqli_query($con,$sql);
    $email = mysqli_fetch_assoc($cname);
    
    $value = $_SESSION['email'];
    $sql="select * from users where EMAIL='$value'";
    $name = mysqli_query($con,$sql);
    $rows=mysqli_fetch_assoc($name);
    $uemail=$rows['EMAIL'];
    $carprice=$email['PRICE'];
    if(isset($_POST['book'])){
       
        $bplace=mysqli_real_escape_string($con,$_POST['place']);
        $bdate=date('Y-m-d',strtotime($_POST['date']));;
        $dur=mysqli_real_escape_string($con,$_POST['dur']);
        $des=mysqli_real_escape_string($con,$_POST['des']);
        $rdate=date('Y-m-d',strtotime($_POST['rdate']));
         
        if(empty($bplace)|| empty($bdate)|| empty($dur)|| empty($des)|| empty($rdate)){
            echo '<script>alert("please fill the place")</script>';

        }
        else{
            if($bdate<$rdate){
            $price=($dur*$carprice);
            $sql="insert into booking (CAR_ID,EMAIL,BOOK_PLACE,FROM_DATE,DURATION,DESTINATION,PRICE,RETURN_DATE)
             values($carid,'$uemail','$bplace','$bdate',$dur,'$des',$price,'$rdate')";
            $result = mysqli_query($con,$sql);
            
            if($result){
                
                $_SESSION['email'] =$uemail;
                header("Location: payment.php");
            }
            else{
                echo '<script>alert("please check the connection")</script>';
            }
        }
        else{
            echo  '<script>alert("please enter a correct rturn date")</script>';
        }
    
        }
    }
    
    ?>





<div class="hai">
    <div class="navbar">
        <div class="icon">
            <h2 class="logo">Drop & Drive</h2>
        </div>
        <div class="menu">
            <ul>
                <li><a href="cardetails.php">HOME</a></li>
                <li><a href="aboutus2.html">ABOUT</a></li>
                <li><a href="contactus2.html">CONTACT</a></li>
                <li></li>
                <li> </li>
                <li><img src="images/profile.png" class="circle" alt="Alps"></li>
                <li><p class="phello"><b>HELLO!</b> &nbsp;<a id="pname"><br>
                    <?php echo $rows['FNAME']." ".$rows['LNAME']?></a></p></li>
            </ul>
        </div>
    </div>
</div>
<div class="main"> 
    <div class="register">
      
        <form id="register" method="POST">
        <h2>BOOKING</h2>
            <h2>CAR NAME : <?php echo $email['CAR_NAME']?></h2>
            <br>
            <label>BOOKING PLACE : </label>
<br>
<input type="text" name="place" id="name" maxlength="20" title="Please enter only alphabets" placeholder="Enter the Place">
<br><br>

            <label>DESTINATION : </label>
            <br>
            <input type="text" name="des" id="name"  maxlength="20" pattern="[A-Za-z]+" placeholder="Enter Your Destination">
            <br><br>

            <label>BOOKING DATE : </label>
            <br>
            <input type="date" name="date" id="datefield" placeholder="ENTER THE DATE FOR BOOKING" min="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
            <br><br>

            <label>DURATION : </label>
            <br>
            <input type="number" name="dur" id="dur" min="1" max="30" placeholder="Enter Rent Period (in days)">
            <br><br>

            <label>Return date : </label>
            <br>
            <input type="date" name="rdate" id="dfield" placeholder="Enter The Return Date">
            <br><br>
            <input type="submit" class="btnn" value="BOOK" name="book"><br>
           
        </form>
    </div>
</div>

<script>
    var today = new Date().toISOString().split('T')[0];
    var maxDate = new Date();
    maxDate.setDate(maxDate.getDate() + 60); // Changed from 30 to 60 days
    var maxDateString = maxDate.toISOString().split('T')[0];

    document.getElementById("datefield").setAttribute("min", today);
    document.getElementById("datefield").setAttribute("max", maxDateString);

    document.getElementById("dfield").setAttribute("min", today);
    document.getElementById("dfield").setAttribute("max", maxDateString);

    document.getElementById("datefield").addEventListener("change", calculateReturnDate);
    document.getElementById("dur").addEventListener("input", calculateReturnDate);

    function calculateReturnDate() {
        var bookingDate = document.getElementById("datefield").value;
        var duration = parseInt(document.getElementById("dur").value);

        if (bookingDate && duration > 0) {
            var bookingDateObj = new Date(bookingDate);
            bookingDateObj.setDate(bookingDateObj.getDate() + duration);

            var dd = bookingDateObj.getDate();
            var mm = bookingDateObj.getMonth() + 1; // Months are zero-indexed
            var yyyy = bookingDateObj.getFullYear();

            if (dd < 10) dd = '0' + dd;
            if (mm < 10) mm = '0' + mm;

            var returnDate = yyyy + '-' + mm + '-' + dd;
            document.getElementById("dfield").value = returnDate;
        }
    }
</script>
