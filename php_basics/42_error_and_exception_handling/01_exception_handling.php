<?php
    try {
      
    echo "Program Started\n";
       
        throw new Exception("Error: Something went wrong.");
   
        } catch(Exception $e) {
       
    echo $e->getMessage() . "\n";
   
    } finally {
       
    echo "Program Finished\n";
   
    }

?>