<?php
$name= array('vaish', 'navi', 'raj','chouhan',"");
echo"<pre>";
print_r($name);//array print

array_pop($name);//end elemnt is remove
echo"<pre>";
print_r($name);

array_push($name,"david");//add element in the end
echo"<pre>"; 
print_r($name);

array_shift($name);// start elemnt remove
echo"<pre>";
print_r($name);

array_unshift($name,"miss");// add elemnet in start
echo"<pre>";
print_r($name);