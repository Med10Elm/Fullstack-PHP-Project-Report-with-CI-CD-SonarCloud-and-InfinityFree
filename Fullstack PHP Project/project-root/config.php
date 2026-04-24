<?php


if ($_SERVER['HTTP_HOST'] === 'localhost') {

    $db_host = "localhost";
    $db_name = "contacts_db";
    $db_user = "root";
    $db_pass = "";

} else {
    
    $db_host = "sql113.infinityfree.com";
    $db_name = "if0_40631870_contacts_db";
    $db_user = "if0_40631870";
    $db_pass = "Mohamed2003Elm";
}

?>
