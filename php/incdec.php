<?php
 $a = 3;
 $b =5;
  $c = $a++ + $b++;
    // 3+ 5 = 8
  echo"</br>";
 $d = $a++ + ++$b;
   // 3+ 6= 9
    echo"</br>";
   $e = --$b - ++$a;
    //4- 4= 2 

 $f= $a-- - --$b;
  // 3- 4= 1
   echo "{$c}";
   echo"</br>";
   echo"{$d}";
   echo"</br>";
    echo"{$e}";
   echo"</br>";
    echo"{$f}";
