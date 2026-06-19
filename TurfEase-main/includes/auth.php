<?php
/**
 * TurfEase - Authentication Handler
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
