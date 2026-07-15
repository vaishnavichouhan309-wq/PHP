<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>date apge</title>
</head>
<style>
  *{
    margin: 0; padding: 0; font-family: sans-serif ;
  }
  .box-image{
     width: 100%;
        height: 1200px;
        text-align: center;
        padding-top: 20vh;
        background-size: cover;
  }
  form {
  border: 4px solid #0c0000;
 max-width: 40%;
 margin-top: 20px;
 margin-left: 30%;
 margin-right: 30%;
 padding: 20px;
 color: #ddd;
}
.time-field{
  display: inline-block;
  padding-bottom: 8px;
}
label{
  padding-left: 20px;

}
.event-date h3{
  display: inline-block;
  padding-bottom: 10px;
}
.form-group{
align-items: center;
font-size: larger;
padding: 25px;

}
.form-group h3{
  padding-left: 1%;
}
.form-group:focus {
  background-color:black;
  outline: none;
  padding-left: 10%;
  
}
/*.time-input{
align-items: center;
font-size: larger;
padding: 2%;
text-align: center;
}*/
button {
  background-color: rgb(112, 3, 56);
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 15% 15% 15% 15%;
  cursor: pointer;
  width: auto;
  padding-top: 15px;
 }

/* Add a hover effect for buttons */
button:hover {
  opacity: 0.8;}

input{
  font-size: larger;
  
}
.event-ampm{
  
font-size: large;
  padding: 2px;
}
</style>
<body>
  <div class="box-image" style="background-image: url('img/pexels-markus-winkler-1430818-30885919.jpg')";>
    <form action="thank.php" method="POST">
        <div class="container">
            <h1>Event Availability Check</h1>
</br>
<h2> Select Time &amp; Schedulaed </h2>

<div class="form-group">
  <label for="event-date"><h3>When is the event start ?</h3></label>
</br>
   <input type="date" class="event-date" required>
</br>
   <label for="event-date"><h3>when is the event end ?</h3></label>
</br>
<input type="date" class="event-end" required>
     </div>

     <div class="form-group">

      <label><h3>Event Timeing Start</h3></label></br>

      <div class="time-inputs">

       <div class="time-field">
        <label for="event-hour" style="margin-bottom: 8px;">Hour</label> 
        <input type="number" class="event-hour" min="1" max="12" required placeholder="1-12">
       </div>

       <div class="time-field">
        <label for="event-minute" style="margin-bottom: 8px;">Minute</label>
         <input type="number" class="event-minute" min="0" max="59" required placeholder="0-59">
       </div>

       <div class="time-field">
        <label for="event-ampm" style="margin-bottom: 8px; ">AM/PM</label> 
        <select class="event-ampm" > <option value="">Select</option> <option value="AM">AM</option> <option value="PM">PM</option> </select>
       </div>
      
       <!--<div class="form-group">-->
    
      <label><h3>Event Timeing End</h3></label></br>

      <!--<div class="time-inputs">-->

       <div class="time-field">
        <label for="event-hour" style="margin-bottom: 8px; ">Hour</label> 
        <input type="number" class="event-hour" min="1" max="12" required placeholder="1-12">
       </div>

       <div class="time-field">
        <label for="event-minute" style="margin-bottom: 8px;">Minute</label>
         <input type="number" class="event-minute" min="0" max="59" required placeholder="0-59">
       </div>

       <div class="time-field">
        <label for="event-ampm" style="margin-bottom: 8px; ">AM/PM</label> 
        <select class="event-ampm" >
           <option value="">Select</option> 
           <option value="AM">AM</option> <option value="PM">PM</option> </select>
       </div>
</br>
</br>

     <button type="submit" class="next"> Next </button>

      </div>
    </div>

      </div>
     </div>
     
        </div></form>

  </div>
    
</body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $event_date   = $_POST["event-date"];
    $event_end = $_POST["event-end "]; 
    $start_hour   = $_POST["start_hour"];
    $start_minute = $_POST["start-minute"];
    $start_ampm   = $_POST["start-ampm"];
    $end_hour     = $_POST["end-hour"];
    $end_minute   = $_POST["end-minute"];
    $end_ampm     = $_POST["end-ampm"];

    $errors = [];

    // Validation
  if (empty($event_date) || empty($event_end)||empty($start_hour) || empty($start_minute) || empty($start_ampm) ||
        empty($end_hour) || empty($end_minute) || empty($end_ampm)) {
        $errors[] = "All fields are required.";
    }

    if ($start_hour < 1 || $start_hour > 12 || $end_hour < 1 || $end_hour > 12) {
        $errors[] = "Hour must be between 1 and 12.";
    }
    if ($start_minute < 0 || $start_minute > 59 || $end_minute < 0 || $end_minute > 59) {
        $errors[] = "Minute must be between 0 and 59.";
    }

    if (count($errors) > 0) {
        foreach ($errors as $err) {
            echo "<div class='alert'>$err</div>";
        }
    } else {
        // Connect to DB
        require_once "dbcon.php"; // make sure this defines $conn

        $sql = "INSERT INTO event_create (event_date, event_end, start_hour, start_minute, start_ampm, end_hour, end_minute, end_ampm) 
                VALUES (?, ?, ?, ?, ?, ?, ?,?)";
        $stmt = mysqli_stmt_init($con);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssississ", $event_date, $event_end,$start_hour, $start_minute, $start_ampm,
                                                   $end_hour, $end_minute, $end_ampm);
            if (mysqli_stmt_execute($stmt)) {
                echo "<div class='alert alert-success'>Event schedule saved successfully!</div>";
                // Optionally redirect to a final confirmation page
                 header("Location: budget.php");
                 exit();
            } else {
                echo "<div class='alert'>Error saving data.</div>";
            }
        } else {
            die("Database error: " . mysqli_error($con));
        }
    }
}
?>
