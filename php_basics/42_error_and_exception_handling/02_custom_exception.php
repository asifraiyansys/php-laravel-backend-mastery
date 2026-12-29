<?php
    class AppException extends Exception {}

    function validDateVoter(int $age) {
        if($age<18) {

            throw new AppException("Age must be 18+, got: $age");
        
            }

        echo "Welcome! Age $age is valid.\n";
    }


    try{

        validDateVoter(50);

    } catch(Exception $e) {

        echo "Error: " . $e->getMessage() . "\n";

    } finally {

       echo "Done Checking.\n";

    }
?>