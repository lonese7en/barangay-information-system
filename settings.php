<?php
// --- STEP 1: CONNECT TO DATABASE ---
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- STEP 2: FETCH OFFICIALS ---
$result = $conn->query("SELECT * FROM settings WHERE id=1");
if ($result->num_rows > 0) {
    $data = $result->fetch_assoc(); 
} else {
    $data = ['captain' => '', 'secretary' => '', 'treasurer' => '', 'address' => ''];
}

// --- STEP 3: FETCH USERS ---
$user_result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay San Rafael - Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; }
        header { background-color: #0044cc; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 24px; font-weight: 600; }
        .user-icon { font-size: 22px; cursor: pointer; }
        
        .navbar { background-color: #003399; padding: 0 30px; display: flex; gap: 20px; }
        .nav-link { color: rgba(255, 255, 255, 0.8); text-decoration: none; padding: 15px 10px; font-size: 15px; font-weight: 500; border-bottom: 3px solid transparent; transition: all 0.3s; }
        .nav-link:hover { color: white; background-color: rgba(255,255,255,0.1); }
        .nav-link.active { color: white; border-bottom: 3px solid #ffbb00; }
        
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .page-title { font-size: 28px; font-weight: 700; color: #222; margin-bottom: 25px; }
        
        .settings-panel { background: white; border: 1px solid #ccc; border-radius: 8px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .panel-header { border-bottom: 2px solid #f4f6f9; padding-bottom: 15px; margin-bottom: 20px; font-size: 18px; font-weight: 700; color: #0044cc; display: flex; align-items: center; gap: 10px; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        
        .user-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .user-table th, .user-table td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        .user-table th { color: #666; font-size: 14px; }
        .status-badge { background-color: #d1fae5; color: #065f46; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        
        .btn-save { background-color: #0044cc; color: white; border: none; padding: 10px 20px; border-radius: 5px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background-color: #003399; }

        .btn-backup { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .btn-backup:hover { background-color: #218838; }
    </style>
</head>
<body>

    <header>
        <h1>Barangay San Rafael</h1>
        <div class="user-icon"><i class="far fa-circle-user"></i></div>
    </header>

    <nav class="navbar">
        <a href="resident.php" class="nav-link">Resident Info</a>
        <a href="blotter.php" class="nav-link">Blotter & Logging</a>
        <a href="cert.php" class="nav-link">Certificates</a>
        <a href="settings.php" class="nav-link active">Settings</a>
    </nav>

    <div class="container">
        <h2 class="page-title">System Settings</h2>

        <!-- OFFICIALS SECTION -->
        <div class="settings-panel">
            <div class="panel-header">
                <i class="fas fa-users-cog"></i> Barangay Officials Configuration
            </div>
            <!-- Path: php/update_officials.php -->
            <form action="php/update_officials.php" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Barangay Captain</label>
                        <input type="text" name="captain_name" value="<?php echo $data['captain']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Barangay Secretary</label>
                        <input type="text" name="sec_name" value="<?php echo $data['secretary']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Barangay Treasurer</label>
                        <input type="text" name="treas_name" value="<?php echo $data['treasurer']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Barangay Address</label>
                        <input type="text" name="brgy_address" value="<?php echo $data['address']; ?>">
                    </div>
                </div>
                <button type="submit" class="btn-save">Save Configuration</button>
            </form>
        </div>

        <!-- USER MANAGEMENT SECTION -->
        <div class="settings-panel">
            <div class="panel-header">
                <i class="fas fa-user-shield"></i> User Account Management
            </div>
            
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($user_result->num_rows > 0) {
                        while($user = $user_result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $user['fullname']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['role']; ?></td>
                        <td><span class="status-badge">Active</span></td>
                        <!-- Path: php/delete_user.php -->
                        <td>
                            <a href="php/delete_user.php?id=<?php echo $user['id']; ?>" 
                               style="color: red;" 
                               onclick="return confirm('Are you sure you want to delete this user?');">
                               Remove
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    } else {
                        echo "<tr><td colspan='5'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <div style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px;">
                <h4 style="margin-bottom: 10px;">Add New User</h4>
                <!-- Path: php/add_user.php -->
                <form action="php/add_user.php" method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr auto; gap: 10px;">
                    <input type="text" name="fullname" placeholder="Full Name" required>
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <select name="role">
                        <option value="Administrator">Administrator</option>
                        <option value="Secretary">Secretary</option>
                        <option value="Clerk">Clerk</option>
                    </select>
                    <button type="submit" class="btn-save" style="margin-top: 0; padding: 8px 15px;">Add</button>
                </form>
            </div>
        </div>

        <!-- DATABASE MAINTENANCE SECTION (RESTORED) -->
        <div class="settings-panel">
            <div class="panel-header">
                <i class="fas fa-database"></i> Database Maintenance
            </div>
            <p style="margin-bottom: 15px; color: #555;">
                Regularly download a backup of your resident and blotter records to ensure data safety.
            </p>
            <!-- Path: php/backup_db.php -->
            <form action="php/backup_db.php" method="POST">
                <button type="submit" class="btn-backup">
                    <i class="fas fa-download"></i> Download SQL Backup
                </button>
            </form>
        </div>

    </div>

</body>
</html>