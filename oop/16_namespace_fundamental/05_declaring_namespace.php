<?php
    namespace App\Models;

    class Product {
        public function getProduct () {
            return "Laptop\n";
        }
    }

    $product = new Product();

    echo $product->getProduct();
?>