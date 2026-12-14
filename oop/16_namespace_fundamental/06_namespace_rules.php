<?php
/*
Rules for Namespace Declaration:

- The Namespace Declaration must come after the PHP Opening Tag (<?php).
- declare(strict_types=1); can be placed before the Namespace Declaration.
- As a best practice, use only one Namespace per file.
*/


    namespace App\Models;

    class Product {
        public function getProduct () {
            echo "Desktop\n";
        }
    }

    $product = new Product();

    $product->getProduct();

?>