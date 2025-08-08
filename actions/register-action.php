<?php

include "../classes/User.php";

//create object
$user = new User;

//call the register function
$user->store($_POST);

/**
 * $_post[ 'first_name' => 'john', 'last_name' => 'doh', 'username' => 'john.doh', 'password' => 'johndoh1234' ];
 */
?>