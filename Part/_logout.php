<?php
session_start();
session_unset();
session_destroy();
header("Location: /Fourm/index.php");
exit();


?>