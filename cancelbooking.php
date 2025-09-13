<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>CANCEL BOOKING</title>
</head>
<body>
<style>
   /* Center the form */

.form {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 100px;
}

/* Style the heading */
h2 {
    text-align: center;
    font-size: 24px;
    color: #333;
    margin-bottom: 30px;
}

/* Style the buttons */
.no {
    margin-left:180px;
}
.hai{
    margin-left:50px;
}
.hai, .no {
    width: 200px;
    height: 40px;
    background: gray;
    border: none;
    font-size: 18px;
    border-radius: 5px;
    cursor: pointer;
    color: #fff;
    margin-top: 20px;
    transition: background 0.3s ease;
}

.hai:hover, .no:hover {
    background: red;
}

/* Style the anchor link */
.no a {
    text-decoration: none;
    color: white;
}

/* Responsive adjustments */
@media screen and (max-width: 600px) {
    .form {
        margin-left: 10px;
    }
    .hai, .no {
        width: 150px;
        height: 30px;
        font-size: 14px;
    }
}

</style>
<?php
	
    require_once('connection.php');
    session_start();
    $bid = $_SESSION['bid'];
    if(isset($_POST['cancelnow'])){
        $del = mysqli_query($con,"delete from booking where BOOK_ID = '$bid' order by BOOK_ID DESC limit 1");
        echo "<script>window.location.href='cardetails.php';</script>";
        
    }


?>
 <form class="form"  method="POST" >
    <div>
        <h2>ARE YOU SURE YOU WANT TO CANCEL YOUR BOOKING?</h2>
        <input  type="submit" class="hai" value="CANCEL NOW" name="cancelnow">
        <button class="no"><a href="payment.php" >GO TO PAYMENT</a></button>
</div>
    </form>
</body>
</html>
