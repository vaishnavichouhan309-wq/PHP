<?php
//implod:- convert array to string

$color = array('red', 'blue', 'green','black');
echo"<pre>";
print_r($color);
$res= implode(" ",$color);
echo"<pre>";
echo"my fav color is ". $res;

//explod :- change string to array

$name = "my name is vaishnavi";
$res= explode(" ", $name);
echo"<pre>";
print_r($res);
foreach($res as $val){
 echo$val;
}


