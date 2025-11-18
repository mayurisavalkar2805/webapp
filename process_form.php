<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = htmlspecialchars($_POST['name']);
  $message = htmlspecialchars($_POST['message']);
  
  // Here you could add database or email logic
  echo "<h3>Thank you, $name!</h3>";
  echo "<p>Your message has been received:</p>";
  echo "<blockquote>$message</blockquote>";
} else {
  echo "Invalid access!";
}
?>
