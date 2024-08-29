<?php
// Start a session
session_start();

// Destroy the session and redirect to the login page
session_destroy();
echo '<html><body><script>alert("logged out")</script></body></html>';
header("Location: /compstore");
exit();
?>
