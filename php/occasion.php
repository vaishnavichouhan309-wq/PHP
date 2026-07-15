<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>occassion page</title>
</head>
<style>
  *{margin: 0;padding: 0; font-family: Arial, Helvetica, sans-serif;}
  .box-image{
     width: 100%;
        height: 800px;
        text-align: center;
        padding-top: 20vh;
        background-size: cover;
  }
  .container{
    padding-top: 5px;
    
  }
  form {
  border: 4px solid #0c0000;
 max-width: 40%;
 margin-top: 1%;
 margin-left: 30%;
 margin-right: 30%;
 padding-top: 20px;
}
 .form-group {
  width: 80%;
  padding: 12px 20px;
  margin: 5px 0 22px 0;
  display: block;
  height: 65px;
  
  box-sizing: border-box;
  text-align: center;
  
}

.form-group:focus {
  background-color: #ddd;
  outline: none;
  padding-left: 10%;
  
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
label{
    text-align: center;
    padding-left: 15%;
    padding-top: 2%;
    padding-right: 2%;
  
}

#occasion{
align-items: center;
font-size: larger;
padding: 2%;

}
#place{
align-items: center;
font-size: larger;
padding: 2%;
text-align: center;
}
.container h2{
  padding-bottom: 10px ;
}
</style>
<body>
  <div class="box-image" style="background-image: url('img/pexels-karen-f-1376469-34476625.jpg')";>
    <form action="date.php" method="post">
        <div class="container">
            <h1>Event Availability Check</h1>
</br>
        <h2>Select Occasion &amp; Place</h2>
   
    <div class="form-group"><label for="occasion"><b>Occasion</b></label> 
    <select id="occasion" name="occasion" required> 
      <option value="">Choose an occasion</option> 
      <option>Workshop & training</option> <option>Spiritual & Wellness</option> <option>Exhibition & Tradeshows</option> 
      <option>Tracking & Activities </option> <option>College Party</option> 
      <option>College & campus</option> <option>Music concert</option> <option>Dj Night</option> </select>
    </div>
    <div class="form-group"><label for="place"><b>Place</b></label> 
    <select id="place" name="place" required>
       <option value="">Choose a place</option>
        <option>Restaurant</option> <option>Beach</option> 
        <option>Park</option> <option>Hotel</option>
         <option>Home</option> <option>Office</option> 
         <option>Rooftop</option> <option>Garden</option> </select>
    </div>
    <a href="date.php">
    <button type="submit" class="next">Next</button></a>
   </form>
        </div>
    </form>
  </div>
</body>
</html>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $occasion = trim($_POST["occasion"]);
    $place    = trim($_POST["place"]);

    $errors = [];

    // Validation
    if (empty($occasion) || empty($place)) {
        $errors[] = "Both Occasion and Place are required.";
    }

    if (count($errors) > 0) {
        foreach ($errors as $err) {
            echo "<div class='alert'>$err</div>";
        }
    } else {
        // Connect to DB
        require_once "dbcon.php"; // make sure this defines $conn

        $sql = "INSERT INTO event_create (occasion, place) VALUES (?, ?)";
        $stmt = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $occasion, $place);
            if (mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>Selection saved successfully. Proceed to next step.</div>";
                // Optionally redirect to next page
                 header("Location: date.php");
                 exit();
            } else {
                echo "<div class='alert'>Error saving data.</div>";
            }
        } else {
            die("Database error: " . mysqli_error($conn));
        }
    }
}
?>
