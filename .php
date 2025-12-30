<?php
// Session start karna zaroori hai taake usay khatam kiya ja sakay
session_start();

// Saare session variables ko khatam kar dein (user_id, user_name waghaira)
session_unset();

// Session ko mukammal taur par destroy kar dein
session_destroy();

// Homepage (index.php) par redirect kar dein
header("Location: index.php");
exit();
?>