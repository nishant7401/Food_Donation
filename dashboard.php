<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Define statistics based on role
$statistics = [];

switch($role) {
    case 'admin':
        $statistics = [
            ['icon' => '👥', 'value' => '42', 'title' => 'Total Users', 'color' => '#4299E1'],
            ['icon' => '🍲', 'value' => '18', 'title' => 'Active Donations', 'color' => '#48BB78'],
            ['icon' => '📋', 'value' => '7', 'title' => 'Pending Requests', 'color' => '#ED8936'],
            ['icon' => '🚚', 'value' => '12', 'title' => 'Active Deliveries', 'color' => '#9F7AEA']
        ];
        break;
        
    case 'restaurant':
        $statistics = [
            ['icon' => '🍲', 'value' => '15', 'title' => 'Total Donations', 'color' => '#48BB78'],
            ['icon' => '✅', 'value' => '5', 'title' => 'Available Today', 'color' => '#4299E1'],
            ['icon' => '📦', 'value' => '28', 'title' => 'Completed', 'color' => '#ED8936'],
            ['icon' => '⭐', 'value' => '92%', 'title' => 'Rating', 'color' => '#ECC94B']
        ];
        break;
        
    case 'ngo':
        $statistics = [
            ['icon' => '📋', 'value' => '23', 'title' => 'Total Requests', 'color' => '#48BB78'],
            ['icon' => '⏳', 'value' => '3', 'title' => 'Pending', 'color' => '#ED8936'],
            ['icon' => '📦', 'value' => '56', 'title' => 'Received', 'color' => '#4299E1'],
            ['icon' => '👥', 'value' => '450', 'title' => 'People Helped', 'color' => '#9F7AEA']
        ];
        break;
        
    case 'delivery':
        $statistics = [
            ['icon' => '🚚', 'value' => '34', 'title' => 'Total Deliveries', 'color' => '#48BB78'],
            ['icon' => '📍', 'value' => '2', 'title' => 'In Progress', 'color' => '#4299E1'],
            ['icon' => '✅', 'value' => '89', 'title' => 'Completed', 'color' => '#ED8936'],
            ['icon' => '⭐', 'value' => '4.8', 'title' => 'Rating', 'color' => '#ECC94B']
        ];
        break;
}

// Define quick actions based on role
$quickActions = [];

switch($role) {
    case 'admin':
        $quickActions = [
            ['icon' => 'fas fa-users', 'title' => 'Manage Users'],
            ['icon' => 'fas fa-chart-bar', 'title' => 'View Reports'],
            ['icon' => 'fas fa-cog', 'title' => 'Settings'],
            ['icon' => 'fas fa-bell', 'title' => 'Notifications']
        ];
        break;
        
    case 'restaurant':
        $quickActions = [
            ['icon' => 'fas fa-plus-circle', 'title' => 'Add Donation'],
            ['icon' => 'fas fa-history', 'title' => 'View History'],
            ['icon' => 'fas fa-edit', 'title' => 'Update Menu'],
            ['icon' => 'fas fa-calendar', 'title' => 'Schedule']
        ];
        break;
        
    case 'ngo':
        $quickActions = [
            ['icon' => 'fas fa-search', 'title' => 'Browse Donations'],
            ['icon' => 'fas fa-hand-paper', 'title' => 'Make Request'],
            ['icon' => 'fas fa-history', 'title' => 'Request History'],
            ['icon' => 'fas fa-chart-line', 'title' => 'Analytics']
        ];
        break;
        
    case 'delivery':
        $quickActions = [
            ['icon' => 'fas fa-map-marker-alt', 'title' => 'View Routes'],
            ['icon' => 'fas fa-clipboard-check', 'title' => 'Accept Task'],
            ['icon' => 'fas fa-truck-loading', 'title' => 'Update Status'],
            ['icon' => 'fas fa-route', 'title' => 'My Routes']
        ];
        break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Food Donation System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Food Donation System</h1>
        <p>Making a difference, one meal at a time</p>
    </div>
    
    <div class="navbar">
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="#"><i class="fas fa-chart-line"></i> Analytics</a></li>
            <li><a href="#"><i class="fas fa-history"></i> History</a></li>
            <li><a href="#"><i class="fas fa-question-circle"></i> Help</a></li>
            <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-text">
                <h2>Welcome back, <?php echo $username; ?>!</h2>
                <p>Here's what's happening with your food donations today.</p>
            </div>
            <div class="user-info">
                <span class="role-badge 
                    <?php 
                    if($role == 'admin') echo 'admin-badge';
                    elseif($role == 'restaurant') echo 'restaurant-badge';
                    elseif($role == 'ngo') echo 'ngo-badge';
                    else echo 'delivery-badge';
                    ?>">
                    <i class="fas fa-user-tag"></i> <?php echo strtoupper($role); ?>
                </span>
            </div>
        </div>
        
        <!-- Statistics Grid -->
        <div class="stats-grid">
            <?php foreach($statistics as $stat): ?>
            <div class="stat-card">
                <div class="stat-icon" style="background-color: <?php echo $stat['color']; ?>20; color: <?php echo $stat['color']; ?>;">
                    <span style="font-size: 24px;"><?php echo $stat['icon']; ?></span>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stat['value']; ?></h3>
                    <p><?php echo $stat['title']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <h3><i class="fas fa-tachometer-alt"></i> Your Dashboard</h3>
            
            <!-- Role Specific Section -->
            <div class="role-section">
                <?php if ($role == 'restaurant'): ?>
                <h4><i class="fas fa-utensils"></i> Restaurant Management</h4>
                <ul>
                    <li><i class="fas fa-plus"></i> Add new food donation</li>
                    <li><i class="fas fa-list"></i> View donation history</li>
                    <li><i class="fas fa-edit"></i> Update availability status</li>
                    <li><i class="fas fa-chart-pie"></i> View donation analytics</li>
                    <li><i class="fas fa-calendar-alt"></i> Schedule donations</li>
                    <li><i class="fas fa-star"></i> View ratings & feedback</li>
                </ul>
                
                <?php elseif ($role == 'ngo'): ?>
                <h4><i class="fas fa-hands-helping"></i> NGO Operations</h4>
                <ul>
                    <li><i class="fas fa-search"></i> Browse available donations</li>
                    <li><i class="fas fa-hand-paper"></i> Request food donations</li>
                    <li><i class="fas fa-history"></i> View request history</li>
                    <li><i class="fas fa-users"></i> Manage beneficiaries</li>
                    <li><i class="fas fa-file-alt"></i> Generate reports</li>
                    <li><i class="fas fa-calendar-check"></i> Schedule pickups</li>
                </ul>
                
                <?php elseif ($role == 'delivery'): ?>
                <h4><i class="fas fa-truck"></i> Delivery Operations</h4>
                <ul>
                    <li><i class="fas fa-map-marked-alt"></i> View delivery routes</li>
                    <li><i class="fas fa-clipboard-check"></i> Accept delivery tasks</li>
                    <li><i class="fas fa-sync-alt"></i> Update delivery status</li>
                    <li><i class="fas fa-route"></i> Optimize delivery paths</li>
                    <li><i class="fas fa-clock"></i> Track delivery times</li>
                    <li><i class="fas fa-star"></i> View performance metrics</li>
                </ul>
                
                <?php elseif ($role == 'admin'): ?>
                <h4><i class="fas fa-cogs"></i> Admin Controls</h4>
                <ul>
                    <li><i class="fas fa-user-cog"></i> Manage user accounts</li>
                    <li><i class="fas fa-chart-bar"></i> View system analytics</li>
                    <li><i class="fas fa-cog"></i> System configuration</li>
                    <li><i class="fas fa-shield-alt"></i> Security settings</li>
                    <li><i class="fas fa-database"></i> Database management</li>
                    <li><i class="fas fa-bell"></i> Notification settings</li>
                </ul>
                <?php endif; ?>
            </div>
            
            <!-- Quick Actions -->
            <h3 style="margin-top: 40px;"><i class="fas fa-bolt"></i> Quick Actions</h3>
            <div class="quick-actions">
                <?php foreach($quickActions as $action): ?>
                <a href="#" class="action-btn">
                    <i class="<?php echo $action['icon']; ?>"></i>
                    <span><?php echo $action['title']; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
            
            <!-- Session Information -->
            <div class="session-info">
                <h4><i class="fas fa-info-circle"></i> Session Information</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>User ID</strong>
                        <span><?php echo $_SESSION['user_id']; ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Username</strong>
                        <span><?php echo $username; ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Role</strong>
                        <span><?php echo ucfirst($role); ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Login Time</strong>
                        <span><?php echo date("F j, Y, g:i a"); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Food Donation System © <?php echo date("Y"); ?> | Making the world a better place, one meal at a time</p>
        </div>
    </div>
</body>
</html>