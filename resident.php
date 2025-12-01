<?php
// 1. CONNECT TO DATABASE
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. FETCH RESIDENTS logic (Search & Filter)
$search = "";
$purok_filter = "";
$status_filter = "";
$where_clauses = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    // Search across First or Last name
    $where_clauses[] = "(lastname LIKE '%$search%' OR firstname LIKE '%$search%')";
}

if (isset($_GET['purok']) && !empty($_GET['purok'])) {
    $purok_filter = $conn->real_escape_string($_GET['purok']);
    $where_clauses[] = "purok = '$purok_filter'";
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $status_filter = $conn->real_escape_string($_GET['status']);
    $where_clauses[] = "status = '$status_filter'";
}

$sql = "SELECT * FROM residents";
if (count($where_clauses) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}
$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay San Rafael - Resident Information</title>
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
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-title { font-size: 28px; font-weight: 700; color: #222; }
        
        .btn-yellow { background-color: #ffbb00; color: white; border: 1px solid #e0a800; padding: 10px 20px; border-radius: 6px; font-size: 15px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-yellow:hover { background-color: #e6a800; }

        .controls-section { margin-bottom: 25px; }
        .label-text { display: block; font-size: 16px; margin-bottom: 8px; font-weight: 600; color: #444; }
        .search-wrapper { position: relative; max-width: 500px; margin-bottom: 20px; }
        .search-wrapper input { width: 100%; padding: 10px 40px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; outline: none; }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #666; pointer-events: none; }
        .close-icon-btn { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #666; cursor: pointer; text-decoration: none; }
        
        .filters-row { display: flex; gap: 20px; }
        .filter-group select { width: 200px; padding: 8px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; background: white; }

        .data-table { width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 2px solid #333; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 12px 15px; text-align: center; }
        .data-table th { background-color: #f8f9fa; font-weight: 700; border-bottom: 2px solid #333; }
        
        .action-link { color: #333; text-decoration: none; margin: 0 5px; font-size: 14px; font-weight: 500; cursor: pointer; }
        .action-link:hover { color: #0044cc; text-decoration: underline; }

        /* MODAL STYLES */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: #fefefe; margin: 5% auto; padding: 0; border: 1px solid #888; width: 50%; max-width: 600px; border-radius: 8px; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from {opacity: 0; transform: translateY(-20px);} to {opacity: 1; transform: translateY(0);} }
        .modal-header { padding: 15px 20px; background-color: #0044cc; color: white; border-top-left-radius: 8px; border-top-right-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
        .close-modal { color: white; font-size: 24px; font-weight: bold; cursor: pointer; }
        .modal-body { padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .modal-footer { padding: 15px 20px; border-top: 1px solid #eee; text-align: right; }
        .btn-cancel { background-color: #ccc; color: #333; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        .btn-save { background-color: #0044cc; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }

        .view-field { background-color: #eee; cursor: not-allowed; }
    </style>
</head>
<body>

    <header>
        <h1>Barangay San Rafael</h1>
        <div class="user-icon"><i class="far fa-circle-user"></i></div>
    </header>

    <nav class="navbar">
        <a href="resident.php" class="nav-link active">Resident Info</a>
        <a href="blotter.php" class="nav-link">Blotter & Logging</a>
        <a href="cert.php" class="nav-link">Certificates</a>
        <a href="settings.php" class="nav-link">Settings</a>
    </nav>

    <div class="container">
        
        <div class="page-header">
            <h2 class="page-title">Resident Information & Household</h2>
            <a href="#" class="btn-yellow" onclick="openModal('addModal')"><i class="fas fa-plus"></i> New Resident</a>
        </div>

        <form action="resident.php" method="GET">
            <div class="controls-section">
                <label class="label-text">Search Resident</label>
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" placeholder="Enter name..." value="<?php echo htmlspecialchars($search); ?>">
                    <a href="resident.php" class="close-icon-btn"><i class="fas fa-times"></i></a>
                </div>

                <div class="filters-row">
                    <div class="filter-group">
                        <label class="label-text">Purok</label>
                        <select name="purok" onchange="this.form.submit()">
                            <option value="">Select Purok</option>
                            <option value="Purok 1" <?php if($purok_filter == 'Purok 1') echo 'selected'; ?>>Purok 1</option>
                            <option value="Purok 2" <?php if($purok_filter == 'Purok 2') echo 'selected'; ?>>Purok 2</option>
                            <option value="Purok 3" <?php if($purok_filter == 'Purok 3') echo 'selected'; ?>>Purok 3</option>
                            <option value="Purok 4" <?php if($purok_filter == 'Purok 4') echo 'selected'; ?>>Purok 4</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="label-text">Voter Status</label>
                        <select name="status" onchange="this.form.submit()">
                            <option value="">Select Status</option>
                            <option value="Voter" <?php if($status_filter == 'Voter') echo 'selected'; ?>>Voter</option>
                            <option value="Non-Voter" <?php if($status_filter == 'Non-Voter') echo 'selected'; ?>>Non-Voter</option>
                            <option value="Pending" <?php if($status_filter == 'Pending') echo 'selected'; ?>>Pending</option>
                        </select>
                    </div>
                </div>
            </div>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Purok</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        // Concatenate name for display
                        $full_display_name = $row['lastname'] . ", " . $row['firstname'] . " " . $row['middle'];
                        
                        echo "<tr>";
                        echo "<td>" . $full_display_name . "</td>";
                        echo "<td>" . $row['age'] . "</td>";
                        echo "<td>" . $row['purok'] . "</td>";
                        echo "<td>" . $row['status'] . "</td>";
                        // ACTION COLUMN: ADDED DELETE BUTTON HERE
                        echo "<td>
                                <span class='action-link' onclick='openEditModal(" . json_encode($row) . ")'>[Edit]</span> 
                                <span class='action-link' onclick='openViewModal(" . json_encode($row) . ")'>[View]</span>
                                <a href='php/delete_resident.php?id=" . $row['id'] . "' class='action-link' style='color: red;' onclick='return confirm(\"Are you sure you want to delete this resident?\")'>[Delete]</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No residents found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- ADD MODAL -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Resident</h3>
                <span class="close-modal" onclick="closeModal('addModal')">&times;</span>
            </div>
            <form action="php/add_resident.php" method="POST">
                <div class="modal-body">
                    <div class="form-group"><label>Last Name</label><input type="text" name="lastname" required></div>
                    <div class="form-group"><label>First Name</label><input type="text" name="firstname" required></div>
                    <div class="form-group"><label>Middle Initial</label><input type="text" name="middle"></div>
                    <div class="form-group"><label>Age</label><input type="number" name="age" required></div>
                    <div class="form-group"><label>Purok</label>
                        <select name="purok">
                            <option>Purok 1</option><option>Purok 2</option><option>Purok 3</option><option>Purok 4</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Voter Status</label>
                        <select name="status"><option>Voter</option><option>Non-Voter</option><option>Pending</option></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn-save">Save Resident</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Resident Details</h3>
                <span class="close-modal" onclick="closeModal('editModal')">&times;</span>
            </div>
            <form action="php/edit_resident.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="resident_id">
                    <div class="form-group"><label>Last Name</label><input type="text" id="edit_lastname" name="lastname" required></div>
                    <div class="form-group"><label>First Name</label><input type="text" id="edit_firstname" name="firstname" required></div>
                    <div class="form-group"><label>Middle Initial</label><input type="text" id="edit_middle" name="middle"></div>
                    <div class="form-group"><label>Age</label><input type="number" id="edit_age" name="age" required></div>
                    <div class="form-group"><label>Purok</label>
                        <select id="edit_purok" name="purok">
                            <option>Purok 1</option><option>Purok 2</option><option>Purok 3</option><option>Purok 4</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Voter Status</label>
                        <select id="edit_status" name="status"><option>Voter</option><option>Non-Voter</option><option>Pending</option></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="btn-save">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- VIEW MODAL -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>View Resident Details</h3>
                <span class="close-modal" onclick="closeModal('viewModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group"><label>Last Name</label><input type="text" id="view_lastname" class="view-field" readonly></div>
                <div class="form-group"><label>First Name</label><input type="text" id="view_firstname" class="view-field" readonly></div>
                <div class="form-group"><label>Middle Initial</label><input type="text" id="view_middle" class="view-field" readonly></div>
                <div class="form-group"><label>Age</label><input type="text" id="view_age" class="view-field" readonly></div>
                <div class="form-group"><label>Purok</label><input type="text" id="view_purok" class="view-field" readonly></div>
                <div class="form-group"><label>Status</label><input type="text" id="view_status" class="view-field" readonly></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-save" onclick="closeModal('viewModal')">Close</button>
            </div>
        </div>
    </div>

    <script>
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
        }
        function openModal(modalId) {
            document.getElementById(modalId).style.display = "block";
        }

        function openEditModal(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_lastname').value = data.lastname;
            document.getElementById('edit_firstname').value = data.firstname;
            document.getElementById('edit_middle').value = data.middle;
            document.getElementById('edit_age').value = data.age;
            document.getElementById('edit_purok').value = data.purok;
            document.getElementById('edit_status').value = data.status;
            openModal('editModal');
        }

        function openViewModal(data) {
            document.getElementById('view_lastname').value = data.lastname;
            document.getElementById('view_firstname').value = data.firstname;
            document.getElementById('view_middle').value = data.middle;
            document.getElementById('view_age').value = data.age;
            document.getElementById('view_purok').value = data.purok;
            document.getElementById('view_status').value = data.status;
            openModal('viewModal');
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = "none";
            }
        }
    </script>

</body>
</html>