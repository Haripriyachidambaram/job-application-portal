<?php
include 'db.php';

/* ---------- SKILLS HANDLING ---------- */
$skills = isset($_POST['skills']) ? implode(", ", $_POST['skills']) : '';

/* ---------- RESUME VALIDATION ---------- */
$resume = $_FILES['resume'];
$allowedExtensions = ['pdf', 'doc', 'docx'];
$maxSize = 2 * 1024 * 1024; // 2MB

$ext = strtolower(pathinfo($resume['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExtensions)) {
    die("Invalid resume format. Only PDF/DOC/DOCX allowed.");
}

if ($resume['size'] > $maxSize) {
    die("Resume size must be less than 2MB.");
}

/* ---------- UPLOAD ---------- */
$uploadDir = "uploads/resumes/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$resumePath = $uploadDir . time() . "_" . basename($resume['name']);

if (!move_uploaded_file($resume['tmp_name'], $resumePath)) {
    die("Resume upload failed.");
}

/* ---------- DATABASE INSERT ---------- */
$stmt = $conn->prepare("
INSERT INTO job_applications
(full_name, email, mobile, dob, gender, address, nationality, relocate,
qualification, institution, graduation_year, cgpa, technical_skills, certifications,
experience, employment_status, previous_org, job_title, skills_summary, resume_path, specialization)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"sssssssssssssssssssss",
$_POST['full_name'],
$_POST['email'],
$_POST['mobile'],
$_POST['dob'],
$_POST['gender'],
$_POST['address'],
$_POST['nationality'],
$_POST['relocate'],
$_POST['qualification'],
$_POST['institution'],
$_POST['graduation_year'],
$_POST['cgpa'],
$skills,
$_POST['certifications'],
$_POST['experience'],
$_POST['employment_status'],
$_POST['previous_org'],
$_POST['job_title'],
$_POST['skills_summary'],
$resumePath,
$_POST['specialization']
);

if ($stmt->execute()) {
    $application_id = $conn->insert_id;
    
    // Output HTML with success modal
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application Submitted</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            
            .success-modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 1000;
            }
            
            .success-container {
                background: white;
                padding: 50px;
                border-radius: 16px;
                text-align: center;
                max-width: 500px;
                width: 90%;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                animation: fadeIn 0.5s ease;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .success-icon {
                font-size: 80px;
                color: #2ecc71;
                margin-bottom: 20px;
                animation: bounce 1s ease infinite alternate;
            }
            
            @keyframes bounce {
                from { transform: translateY(0); }
                to { transform: translateY(-10px); }
            }
            
            .success-container h2 {
                color: #2c3e50;
                margin-bottom: 15px;
                font-size: 2rem;
            }
            
            .success-container p {
                color: #7f8c8d;
                margin-bottom: 25px;
                line-height: 1.6;
            }
            
            .application-id {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 8px;
                margin: 20px 0;
                font-family: monospace;
                color: #2c3e50;
                font-size: 1.2rem;
                border-left: 4px solid #3498db;
            }
            
            .success-buttons {
                display: flex;
                gap: 15px;
                justify-content: center;
                margin-top: 30px;
            }
            
            .btn-home {
                background: #3498db;
                color: white;
                padding: 12px 24px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s;
            }
            
            .btn-home:hover {
                background: #2980b9;
                transform: translateY(-2px);
            }
            
            .btn-print {
                background: #95a5a6;
                color: white;
                padding: 12px 24px;
                border-radius: 8px;
                border: none;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
            }
            
            .btn-print:hover {
                background: #7f8c8d;
                transform: translateY(-2px);
            }
            
            @media (max-width: 768px) {
                .success-container {
                    padding: 30px;
                }
                
                .success-buttons {
                    flex-direction: column;
                }
            }
        </style>
    </head>
    <body>
        <div class="success-modal">
            <div class="success-container">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Application Submitted Successfully!</h2>
                <p>Thank you for applying. Your application has been received and is being reviewed.</p>
                <div class="application-id">
                    Application ID: <span id="appIdNumber"><?php echo 'JAP-' . $application_id; ?></span>
                </div>
                <p>We will contact you via email if your profile matches our requirements.</p>
                <div class="success-buttons">
                    <a href="index.php" class="btn-home">
                        <i class="fas fa-home"></i> Return to Home
                    </a>
                    <button class="btn-print" onclick="window.print()">
                        <i class="fas fa-print"></i> Print Confirmation
                    </button>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>