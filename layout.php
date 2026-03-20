<?php
/**
 * Shared layout functions for Admin Panel
 */

function admin_header($title = "Admin Dashboard") {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
    
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $title; ?> - GoldWorku Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap');
            
            :root {
                --primary-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
                --sidebar-width: 280px;
                --sidebar-bg: #1e293b;
            }
            
            body { 
                font-family: 'Outfit', sans-serif;
                background: #f8fafc;
                min-height: 100vh;
            }
            
            .sidebar { 
                width: var(--sidebar-width); 
                height: 100vh; 
                position: fixed; 
                background: var(--sidebar-bg); 
                color: white; 
                padding: 30px;
                transition: transform 0.3s ease;
                z-index: 1000;
            }
            
            .main-content { 
                margin-left: var(--sidebar-width); 
                padding: 40px; 
                min-height: 100vh;
            }
            
            .nav-link { 
                color: #94a3b8; 
                padding: 12px 15px; 
                border-radius: 10px; 
                margin-bottom: 5px;
                font-weight: 500;
                transition: all 0.3s;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            
            .nav-link i { font-size: 1.1rem; }
            .nav-link:hover, .nav-link.active { 
                color: white; 
                background: rgba(255, 255, 255, 0.1); 
            }
            .nav-link.active { background: var(--primary-gradient); }
            
            .sidebar-logo {
                font-size: 1.5rem;
                font-weight: 800;
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 40px;
                display: block;
            }
            
            .stats-card {
                background: white;
                border-radius: 20px;
                border: none;
                box-shadow: 0 4px 6px rgba(0,0,0,0.02);
                padding: 25px;
                transition: all 0.3s;
            }
            .stats-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
            .stats-card h3 { font-weight: 700; font-size: 1.8rem; margin: 0; }
            .stats-card p { color: #64748b; margin: 0; font-weight: 500; }
            .stats-icon {
                width: 50px;
                height: 50px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                margin-bottom: 15px;
            }
            
            .table-container {
                background: white;
                border-radius: 20px;
                padding: 30px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            }
            .table thead th { border-bottom: none; color: #64748b; text-transform: uppercase; font-size: 0.8rem; font-weight: 700; }
            .badge-status { padding: 6px 12px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; }
            
            @media (max-width: 991px) {
                .sidebar { transform: translateX(-100%); width: 100%; }
                .main-content { margin-left: 0; }
            }
        </style>
    </head>
    <body>
        <div class="sidebar">
            <span class="sidebar-logo">GoldWorku Admin</span>
            <div class="nav flex-column">
                <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Overview
                </a>
                <a href="messages.php" class="nav-link <?php echo ($current_page == 'messages.php') ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Contact Messages
                </a>
                <a href="orders.php" class="nav-link <?php echo ($current_page == 'orders.php') ? 'active' : ''; ?>">
                    <i class="fas fa-receipt"></i> Web Orders
                </a>
                <a href="projects.php" class="nav-link <?php echo ($current_page == 'projects.php') ? 'active' : ''; ?>">
                    <i class="fas fa-project-diagram"></i> Portfolio Projects
                </a>
                <div class="mt-auto pt-5">
                    <p class="text-muted small ps-3">Account</p>
                    <a href="logout.php" class="nav-link text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        <div class="main-content">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h1 class="h3 mb-1" style="font-weight: 700;">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
                    <p class="text-muted mb-0">Here's what's happening on your website today.</p>
                </div>
                <div class="user-profile d-flex align-items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=6366f1&color=fff" 
                         class="rounded-circle" width="45" height="45">
                </div>
            </header>
    <?php
}

function admin_footer() {
    ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}
?>
