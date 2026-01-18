<?php
  $name = "harry is a good and intelligent boy";
  echo $name;
  echo "<br>";

  echo " The length of " . "my string is " .strlen($name);
  echo "<br>";
  echo str_word_count($name);
  echo "<br>";
  echo strrev($name);
  echo "<br>";
  echo strpos($name, "good");
  echo "<br>";
  echo str_replace("harry","rohan",$name);
  echo "<br>";
  echo str_repeat($name, 4);
  echo "<br>";
  echo "<pre>";
  echo rtrim ("      this is a good boy      ");
  echo ltrim ("      this is a good boy      ");
  echo "</pre>";

?>