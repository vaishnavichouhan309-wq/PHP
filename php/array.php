<?php
$names= array("vaish", "navi","david","raj");
echo"<pre>";
print_r($names);

//for adding new index
$names [4] ="chouhan";
print_r($names);

//for showing index name
echo$names[3]. "</br>";

//arraylength
$arraylenght = count($names);
echo$arraylenght. "</br>";

//array loop
for($i=0; $i<$arraylenght; $i++){
    echo$i."</br>";
}