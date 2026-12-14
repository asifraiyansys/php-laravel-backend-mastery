<?php

namespace App\Models {

    class User {

        public function getRole() {
            echo "Admin User.\n";
        }
    }
}

namespace Vendor\Package {

    class User {

        public function getRole() {
            echo "Customer User.\n";
        }
    }
}

namespace App\Controllers {

    $user1 = new \App\Models\User();

    $user1->getRole();

    $user2 = new \Vendor\Package\User();

    $user2->getRole();
}