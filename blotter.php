<?php
// 1. CONNECT
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. FETCH COUNTS FOR SUMMARY CARDS
$pending_count = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Pending'")->fetch_assoc()['total'];
$scheduled_count = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Scheduled'")->fetch_assoc()['total'];
$settled_count = $conn->query("SELECT COUNT(*) AS total FROM blotter WHERE status='Settled'")->fetch_assoc()['total'];

// 3. FETCH ALL CASES FOR THE TABLE
$sql = "SELECT * FROM blotter ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay San Rafael - Blotter Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- GLOBAL STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; }

        header { background-color: #0044cc; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 24px; font-weight: 600; }
        .user-icon { font-size: 22px; cursor: pointer; }

        .navbar { background-color: #003399; padding: 0 30px; display: flex; gap: 20px; }
        .nav-link { color: rgba(255, 255, 255, 0.8); text-decoration: none; padding: 15px 10px; font-size: 15px; font-weight: 500; border-bottom: 3px solid transparent; transition: all 0.3s; }
        .nav-link:hover { color: white; background-color: rgba(255,255,255,0.1); }
        .nav-link.active { color: white; border-bottom: 3px solid #ffbb00; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .page-title { font-size: 28px; font-weight: 700; color: #222; margin-bottom: 25px; }

        /* --- SUMMARY CARDS --- */
        .summary-cards { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { background: white; border: 1px solid #ccc; border-radius: 8px; padding: 20px; flex: 1; box-shadow: 0 2px 4px rgba(0,0,0,0.05); text-align: center; }
        .card h3 { font-size: 18px; font-weight: 700; margin-bottom: 10px; color: #555; }
        .card .number { font-size: 48px; font-weight: 800; color: #333; line-height: 1; }

        /* --- TABLE HEADER BAR --- */
        .table-header-bar {
            background-color: #0044cc; color: white; padding: 10px 20px;
            display: flex; justify-content: space-between; align-items: center;
            border: 1px solid #003399; border-top-left-radius: 8px; border-top-right-radius: 8px;
        }
        .table-header-title { font-weight: 600; font-size: 16px; }
        
        .btn-header-action {
            background-color: #ffbb00; color: white; border: 1px solid #e0a800;
            padding: 6px 15px; border-radius: 5px; font-weight: 600; font-size: 14px;
            cursor: pointer; text-decoration: none;
        }
        .btn-header-action:hover { background-color: #e6a800; }

        /* --- BLOTTER TABLE --- */
        .blotter-table { width: 100%; border-collapse: collapse; background-color: white; border: 1px solid #ccc; }
        .blotter-table td, .blotter-table th { border: 1px solid #ddd; padding: 15px; text-align: center; font-size: 15px; }
        .blotter-table th { background-color: #f8f9fa; font-weight: 700; }

        /* Status Indicators */
        .status-indicator { display: inline-flex; align-items: center; gap: 8px; font-weight: 500; }
        .dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; }
        .dot.Pending { background-color: #dc3545; }   /* Red */
        .dot.Scheduled { background-color: #ffc107; } /* Yellow */
        .dot.Settled { background-color: #28a745; }   /* Green */

        .action-link { color: #333; text-decoration: none; margin: 0 5px; font-size: 14px; font-weight: 500; cursor: pointer; }
        .action-link:hover { color: #0044cc; text-decoration: underline; }

        /* MODAL STYLES */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: #fefefe; margin: 5% auto; padding: 0; border: 1px solid #888; width: 50%; max-width: 600px; border-radius: 8px; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from {opacity: 0; transform: translateY(-20px);} to {opacity: 1; transform: translateY(0);} }
        .modal-header { padding: 15px 20px; background-color: #0044cc; color: white; display: flex; justify-content: space-between; align-items: center; border-top-left-radius: 8px; border-top-right-radius: 8px; }
        .close-modal { color: white; font-size: 24px; cursor: pointer; }
        .modal-body { padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .modal-footer { padding: 15px 20px; border-top: 1px solid #eee; text-align: right; }
        .btn-save { background-color: #0044cc; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

    <header>
        <h1>Barangay San Rafael</h1>
        <div class="user-icon"><i class="far fa-circle-user"></i></div>
    </header>

    <nav class="navbar">
        <a href="resident.php" class="nav-link">Resident Info</a>
        <a href="blotter.php" class="nav-link active">Blotter & Logging</a>
        <a href="cert.php" class="nav-link">Certificates</a>
        <a href="settings.php" class="nav-link">Settings</a>
    </nav>

    <div class="container">
        <h2 class="page-title">Blotter & Logging Report</h2>

        <!-- DYNAMIC SUMMARY CARDS -->
        <div class="summary-cards">
            <div class="card">
                <h3>Pending Cases:</h3>
                <div class="number"><?php echo $pending_count; ?></div>
            </div>
            <div class="card">
                <h3>Scheduled Hearings:</h3>
                <div class="number"><?php echo $scheduled_count; ?></div>
            </div>
            <div class="card">
                <h3>Settled/Closed:</h3>
                <div class="number"><?php echo $settled_count; ?></div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header-bar">
                <span class="table-header-title">Active Blotter List</span>
                <a href="#" class="btn-header-action" onclick="openModal('blotterModal')">New Blotter Entry</a>
            </div>

            <table class="blotter-table">
                <thead>
                    <tr>
                        <th>Case #</th>
                        <th>Date Filed</th>
                        <th>Complainant</th>
                        <th>Nature of Case</th>
                        <th>Status</th>
                        <th>Action</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Format ID like 2025-001
                            $case_id = "2025-" . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
                            
                            echo "<tr>";
                            echo "<td>" . $case_id . "</td>";
                            echo "<td>" . $row['date_filed'] . "</td>";
                            echo "<td>" . $row['complainant'] . "</td>";
                            echo "<td>" . $row['type'] . "</td>";
                            
                            echo "<td>
                                    <div class='status-indicator'>
                                        <span class='dot " . $row['status'] . "'></span> " . $row['status'] . "
                                    </div>
                                  </td>";
                            
                            // ACTION BUTTONS: Update and Delete
                            echo "<td>
                                    <span class='action-link' onclick='openUpdateModal(" . json_encode($row) . ")'>[Update]</span>
                                    <a href='php/delete_blotter.php?id=" . $row['id'] . "' class='action-link' style='color: red;' onclick='return confirm(\"Are you sure you want to delete this case? This cannot be undone.\")'>[Delete]</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No cases found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ADD BLOTTER MODAL -->
    <div id="blotterModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>New Blotter Entry</h3>
                <span class="close-modal" onclick="closeModal('blotterModal')">&times;</span>
            </div>
            <form action="php/add_blotter.php" method="POST">
                <div class="modal-body">
                    <div class="form-group"><label>Date Filed</label><input type="date" name="date_filed" required></div>
                    <div class="form-group"><label>Complainant Name</label><input type="text" name="complainant" placeholder="Person filing complaint" required></div>
                    <div class="form-group"><label>Respondent Name</label><input type="text" name="respondent" placeholder="Person being complained about" required></div>
                    <div class="form-group"><label>Nature of Case</label>
                        <select name="type">
                            <option>Noise Complaint</option><option>Property Dispute</option>
                            <option>Physical Injury</option><option>Theft/Robbery</option><option>Other</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Initial Status</label>
                        <select name="status">
                            <option value="Pending">Pending</option><option value="Scheduled">Scheduled for Hearing</option><option value="Settled">Settled</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Narrative / Details</label><textarea name="details" rows="3" placeholder="Brief description..."></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-save" style="background:#ccc; color:#333" onclick="closeModal('blotterModal')">Cancel</button>
                    <button type="submit" class="btn-save">Save Entry</button>
                </div>
            </form>
        </div>
    </div>

    <!-- UPDATE STATUS MODAL (RESOLVE) -->
    <div id="updateModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Case Status</h3>
                <span class="close-modal" onclick="closeModal('updateModal')">&times;</span>
            </div>
            <form action="php/update_blotter.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="update_id" name="id">
                    
                    <div class="form-group">
                        <label>Current Status</label>
                        <select id="update_status" name="status">
                            <option value="Pending">Pending</option>
                            <option value="Scheduled">Scheduled for Hearing</option>
                            <option value="Settled">Settled (Resolved)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Update Narrative / Resolution Details</label>
                        <textarea id="update_details" name="details" rows="5" placeholder="Enter resolution details or hearing updates..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-save" style="background:#ccc; color:#333" onclick="closeModal('updateModal')">Cancel</button>
                    <button type="submit" class="btn-save">Update Case</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
        }
        function openModal(modalId) {
            document.getElementById(modalId).style.display = "block";
        }

        function openUpdateModal(data) {
            document.getElementById('update_id').value = data.id;
            document.getElementById('update_status').value = data.status;
            document.getElementById('update_details').value = data.details;
            openModal('updateModal');
        }

        window.onclick = function(e) { 
            if(e.target.classList.contains('modal')) {
                e.target.style.display = "none";
            } 
        }
    </script>

</body>
</html>