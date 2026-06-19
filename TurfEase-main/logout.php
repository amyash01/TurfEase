<?php
session_start();
require_once 'includes/functions.php';

session_unset();
session_destroy();

// Start a new session for flash message
session_start();
setFlash('success', 'You have been logged out successfully.');
redirect('index.php');
