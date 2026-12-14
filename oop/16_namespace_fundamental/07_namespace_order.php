<?php
/*
Namespace Ordering

Ordering Rules:

1. PHP Opening Tag (<?php).
2. Declare Statement (declare(strict_types=1);) — Optional.
3. Namespace Declaration (namespace App\Models;).
4. Use Statements (use).
5. Class, Interface, or Trait Declaration.
6. Method and Property Declarations.
*/

    namespace App\Models;
    
    class User {
        public function getName() {
            echo "Asif Raiyan\n";
        }
    }

    $user = new User();

    $user->getName();

?>