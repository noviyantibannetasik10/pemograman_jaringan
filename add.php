<?php
    //password
    $password = "223611017";

    //mengkripsi password
    $hash =password_hash($password, PASSWORD_DEFAULT);

    echo "$hash";
?>