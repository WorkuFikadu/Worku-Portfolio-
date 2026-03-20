<?php
/**
 * Unified Header for GoldWorku Professional
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " - Worku Fikadu" : "Worku Fikadu - Full Stack Developer"; ?></title>
    
    <!-- Unified Fonts & Styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/main-v2.css">
    
    <!-- Page Specific Styles (Fallback) -->
    <?php if ($current_page == 'index.php') echo '<link rel="stylesheet" href="css/home.css">'; ?>
    <?php if ($current_page == 'contact.php') echo '<link rel="stylesheet" href="css/contact.css">'; ?>
    <?php if ($current_page == 'services.php') echo '<link rel="stylesheet" href="css/services.css">'; ?>
    <?php if ($current_page == 'about.php') echo '<link rel="stylesheet" href="css/about.css">'; ?>
    <?php if ($current_page == 'weborder.php') echo '<link rel="stylesheet" href="css/weborder.css">'; ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-brand">
            <img src="Image/photo_2026-01-28_21-28-26.jpg" alt="Logo">
            <span class="brand-text">Worku Fikadu</span>
        </div>
        <ul class="nav-menu" id="navMenu">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
            </li>
            <li class="nav-item">
                <a href="about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
            </li>
            <li class="nav-item">
                <a href="services.php" class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a>
            </li>
            <li class="nav-item">
                <a href="weborder.php" class="nav-link <?php echo ($current_page == 'weborder.php') ? 'active' : ''; ?>">Web Order</a>
            </li>
            <li class="nav-item">
                <a href="contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
            </li>
            <li class="nav-item">
                <a href="chatbot.php" class="nav-link <?php echo ($current_page == 'chatbot.php') ? 'active' : ''; ?>">AI Assistant</a>
            </li>
        </ul>
        <div class="nav-actions">
            <a href="contact.php" class="btn btn-primary d-none d-md-inline-block">Hire Me</a>
            <div class="hamburger d-md-none" id="navToggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>
