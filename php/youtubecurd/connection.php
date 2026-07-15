<?php
 $username = "root";
 $password ="";
 $_SERVER ="localhost:8080";
 $db = "curdyoutube";

 $con = mysqli_connect("localhost:8080","root","","curdyoutube");
 if($con){
    echo("connection succefully");
 }else{
    echo("no connection");
 }
 ?>