<?php
require_once '../classes/SessionManager.php';

SessionManager::startSession();
SessionManager::destroySession();
SessionManager::deleteCookie('username');
SessionManager::deleteCookie('role');

header("Location: login.php");
?>