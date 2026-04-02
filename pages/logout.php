<?php
// pages/logout.php
require_once '../includes/functions.php';
startSession();
session_destroy();
header('Location: ' . SITE_URL);
exit;
