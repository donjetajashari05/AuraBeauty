<?php
require_once '../classes/SessionManager.php';
SessionManager::startSession();

$isLoggedIn = isset($_SESSION['user']);
$isAdmin = $isLoggedIn && $_SESSION['user']->getRole() === 'admin';
?>

<header>
    <nav>
        <ul>
            <li><a href="homepage.php">Home</a></li>
            <?php if ($isLoggedIn): ?>
                <li><a href="logout.php">Logout</a></li>
                <?php if ($isAdmin): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><strong>Welcome, <?= $_SESSION['user']->getUsername(); ?>!</strong></li>
            <?php else: ?>
                <li><a href="login.php">Log In</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>