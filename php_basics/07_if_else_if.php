<?php
    $x = 18;
    if($x < 18 && $x >= 0) {
        echo "You are not eligible to vote.";
    } else if($x >= 18){
        echo "You are eligible to vote.";
    } else{
        echo "Please enter a valid age.";
    }
?>