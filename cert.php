<?php
// 1. CONNECT TO DATABASE
$conn = new mysqli('localhost', 'root', '', 'barangay_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. FETCH SETTINGS (For the Captain's Signature)
$settings_result = $conn->query("SELECT * FROM settings WHERE id=1");
$captain_name = ($settings_result->num_rows > 0) ? $settings_result->fetch_assoc()['captain'] : "Hon. Juan Dela Cruz";

// 3. FETCH RESIDENTS (For the Dropdown)
$res_sql = "SELECT * FROM residents ORDER BY lastname ASC";
$res_result = $conn->query($res_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay San Rafael - Certificates</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- GLOBAL STYLES --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; color: #333; }

        header {
            background-color: #0044cc; color: white; padding: 15px 30px;
            display: flex; justify-content: space-between; align-items: center;
        }
        header h1 { font-size: 24px; font-weight: 600; }
        .user-icon { font-size: 22px; cursor: pointer; }

        /* --- NAVBAR --- */
        .navbar { background-color: #003399; padding: 0 30px; display: flex; gap: 20px; }
        .nav-link {
            color: rgba(255, 255, 255, 0.8); text-decoration: none; padding: 15px 10px;
            font-size: 15px; font-weight: 500; border-bottom: 3px solid transparent; transition: all 0.3s;
        }
        .nav-link:hover { color: white; background-color: rgba(255,255,255,0.1); }
        .nav-link.active { color: white; border-bottom: 3px solid #ffbb00; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .page-title { font-size: 28px; font-weight: 700; color: #222; margin-bottom: 25px; }

        /* --- LAYOUT --- */
        .process-container {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
        }

        /* Left Panel: Controls */
        .controls-panel {
            background: white; border: 1px solid #ccc; border-radius: 8px; padding: 25px;
            flex: 1; box-shadow: 0 2px 4px rgba(0,0,0,0.05); min-height: 500px;
        }

        /* Right Panel: The Document Paper */
        .paper-preview {
            background: white; border: 1px solid #ccc; border-radius: 2px;
            padding: 40px; /* Margins of the paper */
            flex: 1.2; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            min-height: 600px;
            font-family: 'Times New Roman', serif; /* Certificates usually use Serif fonts */
            position: relative;
        }

        .step-title { font-size: 18px; font-weight: 700; margin-bottom: 15px; color: #0044cc; font-family: 'Segoe UI', sans-serif; }
        .input-group { margin-bottom: 20px; }
        
        select, input[type="text"], input[type="number"] {
            width: 100%; padding: 10px; border: 1px solid #999; border-radius: 4px; font-size: 14px;
        }

        /* --- DOCUMENT TEMPLATE STYLES --- */
        .doc-header { text-align: center; margin-bottom: 30px; }
        .doc-header h2 { font-size: 22px; text-transform: uppercase; margin-bottom: 5px; text-decoration: underline; }
        .doc-header p { font-size: 12px; margin: 0; font-style: italic; }

        .doc-body { font-size: 16px; line-height: 1.6; text-align: justify; min-height: 300px; }
        .doc-body p { margin-bottom: 15px; }
        
        /* Dynamic spans inside the document */
        .dynamic-text { font-weight: bold; text-decoration: underline; }

        .doc-signature { margin-top: 50px; text-align: right; }
        .sig-name { font-weight: bold; text-transform: uppercase; display: block; margin-bottom: 5px; }
        
        /* Hidden templates */
        .template-content { display: none; }
        .template-content.active { display: block; }

        /* --- BUTTONS --- */
        .bottom-actions { display: flex; gap: 20px; margin-top: 20px; }
        .btn-issue { 
            flex: 1; padding: 15px; background-color: #ffbb00; color: white; 
            border: none; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 16px;
        }
        .btn-issue:hover { background-color: #e6a800; }

        /* --- PRINT STYLES --- */
        @media print {
            body * { visibility: hidden; }
            .paper-preview, .paper-preview * { visibility: visible; }
            .paper-preview { 
                position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 40px; 
                border: none; box-shadow: none; 
            }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <header class="no-print">
        <h1>Barangay San Rafael</h1>
        <div class="user-icon"><i class="far fa-circle-user"></i></div>
    </header>

    <nav class="navbar no-print">
        <a href="resident.php" class="nav-link">Resident Info</a>
        <a href="blotter.php" class="nav-link">Blotter & Logging</a>
        <a href="cert.php" class="nav-link active">Certificates</a>
        <a href="settings.php" class="nav-link">Settings</a>
    </nav>

    <div class="container">
        
        <h2 class="page-title no-print">Document Issuance</h2>

        <div class="process-container">
            
            <!-- LEFT PANEL: CONTROLS -->
            <div class="controls-panel no-print">
                <div class="input-group">
                    <div class="step-title">1. Select Resident</div>
                    <!-- RESIDENT DROPDOWN -->
                    <select id="residentSelect" onchange="updatePreview()">
                        <option value="">-- Choose Resident --</option>
                        <?php 
                        if ($res_result->num_rows > 0) {
                            while($row = $res_result->fetch_assoc()) {
                                // Create a data-attribute to store the full name for JS to use
                                $fullname = $row['lastname'] . ", " . $row['firstname'] . " " . $row['middle'];
                                echo "<option value='" . $row['id'] . "' data-name='" . $fullname . "'>" . $fullname . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="input-group">
                    <div class="step-title">2. Document Type</div>
                    <select id="docTypeSelect" onchange="updatePreview()">
                        <option value="clearance">Barangay Clearance</option>
                        <option value="indigency">Certificate of Indigency</option>
                        <option value="business">Business Permit</option>
                    </select>
                </div>

                <div class="input-group">
                    <div class="step-title">3. Details</div>
                    <label>Purpose / Business Name</label>
                    <input type="text" id="purposeInput" placeholder="e.g. Employment, Sari-Sari Store" onkeyup="updatePreview()">
                    
                    <label style="margin-top: 10px; display:block;">OR Number</label>
                    <input type="text" id="orInput" placeholder="Official Receipt No.">
                    
                    <label style="margin-top: 10px; display:block;">Amount Paid</label>
                    <input type="number" id="amountInput" value="50">
                </div>

                <div class="bottom-actions">
                    <button class="btn-issue" onclick="window.print()">
                        <i class="fas fa-print"></i> Print Document
                    </button>
                </div>
            </div>

            <!-- RIGHT PANEL: PAPER PREVIEW -->
            <div class="paper-preview">
                
                <!-- HEADER (Static for all docs) -->
                <div class="doc-header">
                    <p>Republic of the Philippines</p>
                    <p>Province of Laguna</p>
                    <p>City of Biñan</p>
                    <p style="font-weight: bold; margin-top: 5px;">BARANGAY SAN RAFAEL</p>
                    <hr style="margin-top: 10px; border: 1px solid black;">
                    <h2 style="margin-top: 20px;" id="docTitle">BARANGAY CLEARANCE</h2>
                </div>

                <!-- CONTENT: CLEARANCE -->
                <div id="content-clearance" class="template-content active">
                    <div class="doc-body">
                        <p><b>TO WHOM IT MAY CONCERN:</b></p>
                        <p>
                            THIS IS TO CERTIFY that <b><span class="preview-name">_____________</span></b>, of legal age, is a bona fide resident of this Barangay with postal address at <span class="preview-address">Barangay San Rafael, Biñan City</span>.
                        </p>
                        <p>
                            This certifies further that the above-named person has no derogatory record on file with this office. He/She is known to be a person of good moral character and law-abiding citizen.
                        </p>
                        <p>
                            This certification is issued upon the request of the interested party for the purpose of: <b><span class="preview-purpose">_____________</span></b>.
                        </p>
                        <p>
                            Issued this <b><?php echo date('jS'); ?></b> day of <b><?php echo date('F Y'); ?></b> at Barangay San Rafael, Biñan City, Laguna.
                        </p>
                    </div>
                </div>

                <!-- CONTENT: INDIGENCY -->
                <div id="content-indigency" class="template-content">
                    <div class="doc-body">
                        <p><b>TO WHOM IT MAY CONCERN:</b></p>
                        <p>
                            THIS IS TO CERTIFY that <b><span class="preview-name">_____________</span></b>, of legal age, is a resident of this Barangay.
                        </p>
                        <p>
                            This is to certify further that the above-named person belongs to an <b>INDIGENT FAMILY</b> in this community and has no regular source of income.
                        </p>
                        <p>
                            This certification is issued upon request for the requirement of: <b><span class="preview-purpose">Medical/Financial Assistance</span></b>.
                        </p>
                        <p>
                            Issued this <b><?php echo date('jS'); ?></b> day of <b><?php echo date('F Y'); ?></b>.
                        </p>
                    </div>
                </div>

                <!-- CONTENT: BUSINESS PERMIT -->
                <div id="content-business" class="template-content">
                    <div class="doc-body">
                        <p><b>OFFICE OF THE PUNONG BARANGAY</b></p>
                        <p>
                            CLEARANCE is hereby granted to <b><span class="preview-name">_____________</span></b> to operate the business:
                        </p>
                        <h3 style="text-align: center; text-transform: uppercase; margin: 20px 0;"><span class="preview-purpose">_____________</span></h3>
                        <p>
                            Located at Barangay San Rafael, Biñan City, Laguna.
                        </p>
                        <p>
                            This clearance is valid until December 31, <?php echo date('Y'); ?>, provided that the necessary fees are paid and laws regarding the operation of said business are faithfully followed.
                        </p>
                    </div>
                </div>

                <!-- SIGNATURE (Dynamic from Database) -->
                <div class="doc-signature">
                    <span class="sig-name"><?php echo strtoupper($captain_name); ?></span>
                    <span>Punong Barangay</span>
                </div>

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT FOR DYNAMIC PREVIEW -->
    <script>
        function updatePreview() {
            // 1. GET VALUES
            var residentSelect = document.getElementById("residentSelect");
            var selectedOption = residentSelect.options[residentSelect.selectedIndex];
            var residentName = selectedOption.getAttribute("data-name");
            
            var docType = document.getElementById("docTypeSelect").value;
            var purpose = document.getElementById("purposeInput").value;

            // 2. UPDATE TEXT IN PREVIEW
            // Update all Name placeholders
            var nameSpans = document.querySelectorAll(".preview-name");
            nameSpans.forEach(span => {
                span.innerText = residentName ? residentName : "_____________";
            });

            // Update all Purpose placeholders
            var purposeSpans = document.querySelectorAll(".preview-purpose");
            purposeSpans.forEach(span => {
                span.innerText = purpose ? purpose.toUpperCase() : "_____________";
            });

            // 3. SWITCH TEMPLATE & TITLE
            var titleElement = document.getElementById("docTitle");
            var templates = document.querySelectorAll(".template-content");
            
            // Hide all first
            templates.forEach(tpl => tpl.classList.remove("active"));

            // Show selected
            if (docType === "clearance") {
                titleElement.innerText = "BARANGAY CLEARANCE";
                document.getElementById("content-clearance").classList.add("active");
            } else if (docType === "indigency") {
                titleElement.innerText = "CERTIFICATE OF INDIGENCY";
                document.getElementById("content-indigency").classList.add("active");
            } else if (docType === "business") {
                titleElement.innerText = "BARANGAY BUSINESS PERMIT";
                document.getElementById("content-business").classList.add("active");
            }
        }
    </script>

</body>
</html>