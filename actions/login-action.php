<?php

  include "../classes/User.php";

  /**
   * create object
   */
  $user = new User;

  /**
   * call the login functiion
   */
  $user->login($_POST);
  /**
   * Note:
   * &_POST = ['username'=> 'jhon.asmith', 'password' => 'vbukijknuabwle3458t7u...']
   */
?>
