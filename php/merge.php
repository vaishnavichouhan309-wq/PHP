<?php
function arrayunion($arr1,$arr2){
    $merge= array_merge($arr1,$arr2);
    echo"<pre>";
    print_r($merge);
    $res= array_unique($merge);
    echo"<pre>";
    print_r($res);
}
$arr1= array('red','blue','green' ,'black');
$arr2 = array('blue', 'green','beigi','ornage');
arrayunion($arr1,$arr2);