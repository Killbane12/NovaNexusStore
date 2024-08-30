

<?php

// Get username and password from the form
header("Location: ./login.php?email=" . $_POST['email'] . "&password=" . $_POST['password']);
?>
