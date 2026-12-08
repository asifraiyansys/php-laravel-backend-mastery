<?php
    $text = "PHP Developer";

    // str_replace()
    echo str_replace("PHP", "Rust", $text) . "\n";

    // Multiple Replace
    echo str_replace(["a", "b"], ["x", "y"], "aabb") . "\n";

    // str_contains()
    var_dump(str_contains($text, "PHP")) ;
    var_dump(str_contains($text, "Rust")) ;

    // str_starts_with() / str_ends_with()
    var_dump(str_starts_with($text, "PHP"));
    var_dump(str_ends_with($text, "Developer"));
  
?>