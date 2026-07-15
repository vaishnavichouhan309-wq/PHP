<?php
//function arguments and parameters
function sum($a, $b){//parameter
    $sum= $a+$b ;
    echo $sum."<br>";
}
sum(25,10);//arguments

// function
function saymyname(){
    echo"my name is vaishnavi"." </br>";
}
saymyname();
 
//return function 
function mult($a,$b){
    $multresv = $a *$b;
    return$multresv;
}
$output= mult(12,4);
echo "the mult of 2 no. is " .$output." </br>";;




?>
