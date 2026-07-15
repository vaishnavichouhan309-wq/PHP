<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        Enter your fav color <input type="text " name ="favcolor">
        <input type="submit" name="submit" value ="check now">
    </form>
    <p> 
        <?php
          if(isset($_POST['submit'])){
            $favcolor = $_POST['favcolor'];
            
          
    switch($favcolor ){
    case "blue": 
        echo"your fav color is blue";
        break;
    case "orange":
        echo"your fav colur is orange";
        break;
    case"black":
        echo "your fav color is black";
        break;
    default:
        echo "sorry, i am not sur your fav color";
}

          }
        ?>
    </p>
    
</body>
</html>