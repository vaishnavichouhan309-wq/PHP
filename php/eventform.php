<?php
session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>event form contact</title>
</head>
<style>
    *{margin: 0; padding: 0;box-sizing: border-box; font-family: sans-serif;}
    .box-image{
        width: 100%;
        height: 800px;
        text-align: center;
        padding-top: 20vh;
        background-size: cover;
}
        /* Full-width input fields */
  input[type=text] {
  width: 20%;
  padding: 12px 20px;
  margin: 5px 0 22px 0;
  display: block;
  border: 1px solid #ccc;
  background: #f1f1f1;
  box-sizing: border-box;
  text-align: center;
  
}

input[type=text]:focus{
  background-color: #ddd;
  outline: none;
  padding-left: 10%;
  width: 60%;
}

.container{
    padding-top: 5px;
    }
 
 button {
  background-color: rgb(112, 3, 56);
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 15% 15% 15% 15%;
  cursor: pointer;
  width: auto;
  
 }

/* Add a hover effect for buttons */
button:hover {
  opacity: 0.8;}

  form {
  border: 4px solid #0c0000;
 max-width: 60%;
 margin-top: 3%;
 margin-left: 20%;
 margin-right: 20%;
 padding-top: 20px;
 
}
label{
    float: left;
    padding-left: 5%;
    padding-top: 2%;
    padding-right: 2%;
}


</style>
<body>
    <div class="body">
  <div class="box-image" style="background-image: url('img/saved_resource(17).jpg')";>
   <form action="" method="post" >
    <div class="container">
    <h1>Event Availability Check</h1>
</br>
     <label for="text"><b>Full Name  </b></label>
   <input type="text" placeholder="UserName" name="Username" required>

    <label for="email"><b>Email    </b></label>
    <input type="text" placeholder="Enter Email" name="email" required>

     <label for="mobileNumber"><b>Mobile No.    </b></label>
    <input type="text" placeholder="Mobile Number " name="mobilenumber" required>
    
    <a href="host.php" >
          <button type="button" name="submit" class="next">Next</button>
        </a>
    </div>
   </form>   
    
</div>
    </div>

    
</body>
</html>

<?php

if(isset($_POST['submit'])) {
    // Collect form data
    $name   = trim($_POST["Username"]);
    $email  = trim($_POST["email"]);
    $mobile = trim($_POST["mobilenumber"]);

    $errors = [];

    // Validation
    if (empty($name) || empty($email) || empty($mobile)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (!ctype_digit($mobile) || strlen($mobile) != 10) {
        $errors[] = "Mobile number must be 10 digits.";
    }

    if (count($errors) > 0) {
        foreach ($errors as $err) {
            echo "<div class='alert'>$err</div>";
        }
    } else {
        // Connect to DB
        require_once "dbcon.php"; 

        $sql = "INSERT INTO events (name, email, mobile) VALUES (?, ?, ?)";
        $stmt = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $mobile);
            if (mysqli_stmt_execute($stmt)) {
               // echo "<div class='alert'>Error saving data: " . mysqli_error($conn) . "</div>";

                echo "<div class='alert alert-success'>Details saved successfully. Proceed to next step.</div>";
              //   Optionally redirect to occasion.php
                 header("Location: host.php");
                 exit();
            } else {
                echo "<div class='alert'>Error saving data: " . mysqli_error($conn) . "</div>";

               // echo "<div class='alert'>Error saving data.</div>";
            }
        } else {
            die("Database error: " . mysqli_error($conn));
        }
    }
}
?>