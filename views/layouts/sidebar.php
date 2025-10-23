<?php
require_once 'controllers/AdminController.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bartle&family=Bebas+Neue&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="resources/css/sidebar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script defer src="resources/js/sidebar.js"></script>
    <title>KNS EXAM</title>
</head>
<body>
<div class="sidebar">
    <nav class="nav flex-column">
        <div class="headers">
            <div class="logos">
                <img src="resources/images/csd_logo_bw.png" alt="CSD Logo">
                <!-- <img src="resources/images/kns_logo_bw1.png" alt="KNS Logo" id="kns-logo"> -->
            </div>
            <div class="texts">
                <p>KOLEHIYO NG SUBIC</p>
                <p>ENTRANCE EXAM</p>
            </div>
        </div>

    <!-- Dashboard -->

    <a href="../dashboard/dashboard.php" class="nav-link nav-1">
        <span class="icon"><i class="bi bi-grid"></i></span>
        <span class="description">Dashboard</span>
    </a>

    

    
    <!-- Employee Information Section -->
    <a href="#" class="nav-link nav-1" data-bs-toggle="collapse" data-bs-target="#submenu-employee" aria-expanded="false">
        <span class="icon"><i class="bi bi-file-text"></i></span>
        <span class="description">
            Exam <i class="bi bi-caret-down" id="caret"></i>
        </span>
    </a>
    <div class="sub-menu collapse" id="submenu-employee">

        <!-- subjects -->
        <a href="index.php?action=subjects" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-files"></i></span>
            <span class="description">Subjects</span>
        </a>

        <!-- subject questions -->
        <!-- <a href="../employees/employee.php" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-file-text"></i></span>
            <span class="description">Subject Questions</span>
        </a> -->

        <!-- exam takers history list -->
        <a href="index.php?action=history" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-hourglass-split"></i></span>
            <span class="description">History</span>
        </a>

    </div>

    
    <!-- Reports Section -->
    <a href="#" class="nav-link nav-1" data-bs-toggle="collapse" data-bs-target="#submenu-reports" aria-expanded="false">
        <span class="icon"><i class="bi bi-receipt"></i></span>
        <span class="description">
            Reports <i class="bi bi-caret-down" id="caret"></i>
        </span>
    </a>
    <div class="sub-menu collapse" id="submenu-reports">
        <a href="../reports/sales_reports.php" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-reception-4"></i></span>
            <span class="description">Exam Report</span>
        </a>
        
    </div>

    
    <!-- Utilities Section -->
    <a href="#" class="nav-link nav-1" data-bs-toggle="collapse" data-bs-target="#submenu-utilities" aria-expanded="false">
        <span class="icon"><i class="bi bi-stack"></i></span>
        <span class="description">
            Utilities <i class="bi bi-caret-down" id="caret"></i>
        </span>
    </a>
    <div class="sub-menu collapse" id="submenu-utilities">
        <a href="index.php?action=accounts" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-people"></i></span>
            <span class="description">Accounts</span>
        </a>
        
        <a href="../utilities/activity_logs.php" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-patch-check"></i></span>
            <span class="description">Activity Logs</span>
        </a>
        
        <a href="../utilities/archives.php" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-file-lock"></i></span>
            <span class="description">Archive</span>
        </a>
        
        <a href="../utilities/backup_and_restore.php" class="nav-link nav-2">
            <span class="icon"><i class="bi bi-clouds"></i></span>
            <span class="description">Backup and Restore</span>
        </a>
    </div>

    <!-- User Account/Logout Section - Made Collapsible -->
    <a href="#" class="nav-link nav-1" data-bs-toggle="collapse" data-bs-target="#submenu-user" aria-expanded="false">
        <span class="icon"><i class="bi bi-person-circle"></i></span>
        <span class="description">
            <?php echo htmlspecialchars($_SESSION["username"] ?? 'User'); ?> <i class="bi bi-caret-down"></i>
        </span>
    </a>
    <div class="sub-menu collapse" id="submenu-user">
        <a href="#" class="nav-link nav-2">
            <form action="index.php?action=logout" method="POST">
                <span class="icon"><i class="bi bi-box-arrow-right"></i></span>
                <span class="description">
                    <button type="submit" id="logout-btn">Logout</button>
                </span>
            </form>
        </a>
    </div>
    </nav>
</div>
</body>
</html>