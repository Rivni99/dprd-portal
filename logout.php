<?php
session_start();
session_unset();
session_destroy();
header('Location: /dprd-portal/index.php');
exit;
