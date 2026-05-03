<?php
include "../config/session.php";
session_unset();
session_destroy();
header("Location: /revo-couture/index.php");
exit;
?>
