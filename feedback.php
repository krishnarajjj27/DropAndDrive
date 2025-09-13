<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Feedback Form HTML Template - reusable form</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" >
       
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" >
        
        <link rel="stylesheet" href="/css/form.css" >
        
    </head>

    <body >
        
        <div class="container">
            <div class="imagebg"></div>
            <div class="row " style="margin-top: 50px">
                <div class="col-md-6 col-md-offset-3 form-container">
                    <h2>Feedback</h2> 
                    <p> Please provide your valuable feedback below: </p>
                    <form id="reused_form" method="post" action="">
                        <div class="row">
                            <div class="col-sm-12 form-group">
                                <label>How do you rate your overall experience?</label>
                                <p>
                                <label class="radio-inline">
                                        <input type="radio" name="experience" id="radio_experience" value="good" >
                                        Good 
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="experience" id="radio_experience" value="average" >
                                        Average 
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="experience" id="radio_experience" value="bad" >
                                        Bad 
                                    </label>
                                 
                                    
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 form-group">
                                <label for="comments"> Comments:</label>
                                <textarea class="form-control" type="textarea" name="comments" id="comments" placeholder="Your Comments" maxlength="6000" rows="7"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 form-group">
                                <label for="name"> Your Name:</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-sm-6 form-group">
                                <label for="email"> Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 form-group">
                                <input type="submit"  class="btn btn-lg btn-warning btn-block" value="SUBMIT"></input>
                                <button  class="utton"><a href="cardetails.php">Back</a></button>
                            </div>
                        </div>
                    </form>
                    <div id="success_message" style="width:100%; height:100%; display:none; "> <h3>Posted your feedback successfully!</h3> </div>
                    <div id="error_message" style="width:100%; height:100%; display:none; "> <h3>Error</h3> Sorry there was an error sending your form. </div>
                </div>
            </div>
        </div>
        <style>
            .container {
    width: 100%;
    margin: 0 auto;
    padding: 0 15px;
    max-width: 1200px;
}

body {
    background-image:url("images/bg img/IMG_20240531_002052_217.jpg");
}

.form-container {
    background-color: lightgray;
    opacity: 0.9;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
}

.form-container h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form-container p {
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    font-weight: bold;
}

textarea {
    resize: vertical;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #fff;
}

.btn-warning:hover {
    background-color: #ff9800;
    border-color: #ff9800;
}

.error-message, .success-message {
    width: 100%;
    height: auto;
    margin-top: 20px;
    text-align: center;
    display: none;
}

.error-message h3, .success-message h3 {
    margin: 0;
    padding: 10px;
    background-color: #f44336;
    color: white;
    border-radius: 5px;
}

            .utton{
    width: 550px;
    height: 40px;
   
    background: transparent;
    border:none;
    font-size: 18px;
    border-radius: 5px;
    cursor: pointer;
    color:white;
    transition: 0.4s ease;
    margin-top: 10px;
    margin-left: 5px;
}
.utton a{
    text-decoration: none;
    color: black;
    font-weight: bold;
    </style>
        <?php
// Database connection parameters
$servername = "localhost"; // Change this if your MySQL server is on a different host
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "carproject"; // Your MySQL database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $experience = $_POST['experience'];
    $comments = $_POST['comments'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Prepare SQL statement to insert data into feedback table
    $sql = "INSERT INTO feedback (experience, comments, name, email) VALUES ('$experience', '$comments', '$name', '$email')";

    if ($conn->query($sql) === TRUE) {
        // Feedback inserted successfully
        echo "<script>alert('Feedback sent successfully!')</script>";
    } else {
        // Error inserting feedback
        echo "<script>alert('Error: " . $sql . "<br>" . $conn->error .")</script>";
    }
}
// Close connection
$conn->close();
?>

    </body>
</html>