<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            background: linear-gradient(90deg, #3498db, #2c3e50);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }

        .progress-bar::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: 100%;
            height: 4px;
            background-color: #e0e0e0;
            z-index: 1;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: calc((var(--current-step) - 1) * 33.33%);
            height: 4px;
            background-color: #3498db;
            transition: width 0.3s ease;
            z-index: 2;
        }

        .step-indicator {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 3;
            position: relative;
        }

        .step-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: #e0e0e0;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }

        .step-indicator.active .step-circle {
            background-color: #3498db;
            transform: scale(1.1);
        }

        .step-indicator.completed .step-circle {
            background-color: #2ecc71;
        }

        .step-title {
            font-size: 0.9rem;
            color: #95a5a6;
            text-align: center;
        }

        .step-indicator.active .step-title {
            color: #3498db;
            font-weight: 600;
        }

        form {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .step {
            display: none;
            animation: fadeIn 0.5s ease forwards;
        }

        .step.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-header {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f2f5;
        }

        .step-header h2 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .step-header p {
            color: #7f8c8d;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e8edf2;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            background-color: #f9fafc;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #3498db;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .radio-group, .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 10px;
        }

        .radio-item, .checkbox-item {
            display: flex;
            align-items: center;
        }

        .radio-item input, .checkbox-item input {
            margin-right: 8px;
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .form-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            gap: 15px;
        }

        button {
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-next {
            background-color: #3498db;
            color: white;
            margin-left: auto;
        }

        .btn-next:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .btn-prev {
            background-color: #95a5a6;
            color: white;
        }

        .btn-prev:hover {
            background-color: #7f8c8d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(149, 165, 166, 0.3);
        }

        .btn-submit {
            background-color: #2ecc71;
            color: white;
            margin-left: auto;
        }

        .btn-submit:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        .required::after {
            content: " *";
            color: #e74c3c;
        }

        .declaration {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            border-left: 4px solid #3498db;
        }

        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
            margin-top: 10px;
        }

        .file-upload input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload label {
            display: block;
            padding: 14px;
            background-color: #f8f9fa;
            border: 2px dashed #d1d8e0;
            border-radius: 8px;
            text-align: center;
            color: #7f8c8d;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload label:hover {
            background-color: #e8f4fc;
            border-color: #3498db;
        }

        .file-upload label i {
            margin-right: 8px;
            color: #3498db;
        }

        /* Validation Styles */
        .error {
            border-color: #e74c3c !important;
        }
        
        .error-message {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
        }
        
        .success {
            border-color: #2ecc71 !important;
        }
        
        .character-count {
            font-size: 0.85rem;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        /* Resume Preview Styles */
        .resume-preview {
            margin-top: 15px;
            display: none;
        }
        
        .resume-preview.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        .preview-card {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            margin-top: 10px;
        }
        
        .file-icon {
            font-size: 2rem;
            color: #3498db;
            margin-right: 15px;
        }
        
        .file-info {
            flex: 1;
        }
        
        .file-name {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
            word-break: break-all;
        }
        
        .file-size {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .remove-file {
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .remove-file:hover {
            background: #c0392b;
        }
        
        /* Success Message Modal */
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
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        
        .success-modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .success-container {
            background: white;
            padding: 50px;
            border-radius: 16px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            transform: translateY(20px);
            transition: transform 0.5s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .success-modal.active .success-container {
            transform: translateY(0);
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
        
        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .container {
                width: 100%;
            }

            .header h1 {
                font-size: 2rem;
            }

            .progress-bar {
                margin-bottom: 30px;
            }

            .step-title {
                font-size: 0.8rem;
            }

            form {
                padding: 25px;
            }

            .step-header h2 {
                font-size: 1.5rem;
            }

            .form-buttons {
                flex-direction: column;
            }

            button {
                width: 100%;
                margin-bottom: 10px;
            }

            .btn-next, .btn-submit {
                margin-left: 0;
            }

            .checkbox-grid {
                grid-template-columns: 1fr;
            }

            .radio-group, .checkbox-group {
                flex-direction: column;
                gap: 10px;
            }
            
            .success-container {
                padding: 30px;
            }
            
            .success-buttons {
                flex-direction: column;
            }
            
            .preview-card {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .file-icon {
                margin-bottom: 10px;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.7rem;
            }

            form {
                padding: 20px;
            }

            .step-header h2 {
                font-size: 1.3rem;
            }

            input[type="text"],
            input[type="email"],
            input[type="number"],
            input[type="date"],
            select,
            textarea {
                padding: 12px;
                font-size: 15px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Job Application Portal</h1>
            <p>Complete the form below to apply for your dream position</p>
        </div>

        <!-- Progress Bar -->
        <div class="progress-bar" id="progressBar">
            <div class="step-indicator active" id="step1Indicator">
                <div class="step-circle">1</div>
                <div class="step-title">Basic Info</div>
            </div>
            <div class="step-indicator" id="step2Indicator">
                <div class="step-circle">2</div>
                <div class="step-title">Academic</div>
            </div>
            <div class="step-indicator" id="step3Indicator">
                <div class="step-circle">3</div>
                <div class="step-title">Experience</div>
            </div>
        </div>

        <form action="process.php" method="POST" enctype="multipart/form-data" id="jobForm">
            <!-- STEP 1 -->
            <div class="step active" id="step1">
                <div class="step-header">
                    <h2>Basic Information</h2>
                    <p>Tell us about yourself</p>
                </div>
                
                <div class="form-group">
                    <label for="full_name" class="required">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="email" class="required">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                </div>
                
                <div class="form-group">
                    <label for="mobile" class="required">Mobile Number</label>
                    <input type="text" id="mobile" name="mobile" placeholder="Enter your mobile number" required>
                </div>
                
                <div class="form-group">
                    <label for="dob" class="required">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required>
                </div>
                
                <div class="form-group">
                    <label class="required">Gender</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" id="male" name="gender" value="Male" required>
                            <label for="male">Male</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="female" name="gender" value="Female">
                            <label for="female">Female</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="other" name="gender" value="Other">
                            <label for="other">Other</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="address" class="required">Address</label>
                    <textarea id="address" name="address" placeholder="Enter your full address" required></textarea>
                    <div class="character-count">0 / 500 characters</div>
                </div>
                
                <div class="form-group">
                    <label for="nationality" class="required">Nationality</label>
                    <select id="nationality" name="nationality" required>
                        <option value="">Select Nationality</option>
                        <option value="Indian">Indian</option>
                        <option value="American">American</option>
                        <option value="British">British</option>
                        <option value="Canadian">Canadian</option>
                        <option value="Australian">Australian</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="required">Willing to Relocate?</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" id="relocate-yes" name="relocate" value="Yes" required>
                            <label for="relocate-yes">Yes</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="relocate-no" name="relocate" value="No">
                            <label for="relocate-no">No</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-buttons">
                    <button type="button" class="btn-next" onclick="nextStep()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- STEP 2 -->
            <div class="step" id="step2">
                <div class="step-header">
                    <h2>Academic Information</h2>
                    <p>Details about your education</p>
                </div>
                
                <div class="form-group">
                    <label for="qualification" class="required">Highest Qualification</label>
                    <select id="qualification" name="qualification" required>
                        <option value="">Select Highest Qualification</option>
                        <option value="High School">High School</option>
                        <option value="Bachelor's Degree">Bachelor's Degree</option>
                        <option value="Master's Degree">Master's Degree</option>
                        <option value="Doctorate">Doctorate</option>
                        <option value="Diploma">Diploma</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="institution" class="required">Institution</label>
                    <input type="text" id="institution" name="institution" placeholder="Name of your institution" required>
                </div>
                 <div class="form-group">
                    <label for="specialization" class="required">Specialization</label>
                    <input type="text" id="specialization" name="specialization" placeholder="e.g., Computer Science, Business Administration" required>
                </div>
                
                <div class="form-group">
                    <label for="graduation_year" class="required">Year of Graduation</label>
                    <input type="number" id="graduation_year" name="graduation_year" min="1950" max="2030" placeholder="e.g., 2020" required>
                </div>
                
                <div class="form-group">
                    <label for="cgpa" class="required">CGPA / Percentage</label>
                    <input type="text" id="cgpa" name="cgpa" placeholder="e.g., 3.8 or 85%" required>
                </div>
                
                <div class="form-group">
                    <label class="required">Technical Skills</label>
                    <div class="checkbox-grid">
                        <div class="checkbox-item">
                            <input type="checkbox" id="php" name="skills[]" value="PHP">
                            <label for="php">PHP</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="javascript" name="skills[]" value="JavaScript">
                            <label for="javascript">JavaScript</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="mysql" name="skills[]" value="MySQL">
                            <label for="mysql">MySQL</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="python" name="skills[]" value="Python">
                            <label for="python">Python</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="react" name="skills[]" value="React">
                            <label for="react">React</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="nodejs" name="skills[]" value="Node.js">
                            <label for="nodejs">Node.js</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="aws" name="skills[]" value="AWS">
                            <label for="aws">AWS</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="c" name="skills[]" value="C">
                            <label for="c">C</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="cpp" name="skills[]" value="C++">
                            <label for="cpp">C++</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="java" name="skills[]" value="Java">
                            <label for="java">Java</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="html" name="skills[]" value="HTML">
                            <label for="html">HTML</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="css" name="skills[]" value="CSS">
                            <label for="css">CSS</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="flutter" name="skills[]" value="Flutter">
                            <label for="flutter">Flutter</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="csharp" name="skills[]" value="C#">
                            <label for="csharp">C#</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="certifications">Certifications (Optional)</label>
                    <input type="text" id="certifications" name="certifications" placeholder="e.g., AWS Certified, Google Analytics">
                    <div class="character-count">0 / 200 characters</div>
                </div>
                
                <div class="form-buttons">
                    <button type="button" class="btn-prev" onclick="prevStep()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button type="button" class="btn-next" onclick="nextStep()">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- STEP 3 -->
            <div class="step" id="step3">
                <div class="step-header">
                    <h2>Experience & Resume</h2>
                    <p>Your professional background</p>
                </div>
                
                <div class="form-group">
                    <label for="experience" class="required">Work Experience</label>
                    <select id="experience" name="experience" required>
                        <option value="">Select Work Experience</option>
                        <option value="Fresher">Fresher (No experience)</option>
                        <option value="1-3 Years">1-3 Years</option>
                        <option value="3-5 Years">3-5 Years</option>
                        <option value="5+ Years">5+ Years</option>
                        <option value="10+ Years">10+ Years</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="required">Current Employment Status</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" id="employed" name="employment_status" value="Employed" required>
                            <label for="employed">Employed</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="unemployed" name="employment_status" value="Unemployed">
                            <label for="unemployed">Unemployed</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="student" name="employment_status" value="Student">
                            <label for="student">Student</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="previous_org">Previous Organization</label>
                    <input type="text" id="previous_org" name="previous_org" placeholder="Name of your previous organization">
                </div>
                
                <div class="form-group">
                    <label for="job_title">Job Title</label>
                    <input type="text" id="job_title" name="job_title" placeholder="Your previous job title">
                </div>
                
                <div class="form-group">
                    <label for="skills_summary">Skills Summary</label>
                    <textarea id="skills_summary" name="skills_summary" placeholder="Briefly describe your key skills and expertise"></textarea>
                    <div class="character-count">0 / 1000 characters</div>
                </div>
                
                <div class="form-group">
                    <label for="resume" class="required">Upload Resume</label>
                    <div class="file-upload">
                        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                        <label for="resume">
                            <i class="fas fa-cloud-upload-alt"></i> Choose file (PDF, DOC, DOCX) - Max 2MB
                        </label>
                    </div>
                    <div class="resume-preview" id="resumePreview">
                        <div class="preview-card">
                            <div class="file-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="file-info">
                                <div class="file-name" id="fileName">No file selected</div>
                                <div class="file-size" id="fileSize">0 KB</div>
                            </div>
                            <button type="button" class="remove-file" onclick="removeResume()">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="declaration">
                    <div class="checkbox-item">
                        <input type="checkbox" id="declaration" name="declaration" required>
                        <label for="declaration" class="required">I hereby declare that the information provided above is true and correct to the best of my knowledge.</label>
                    </div>
                </div>
                
                <div class="form-buttons">
                    <button type="button" class="btn-prev" onclick="prevStep()"><i class="fas fa-arrow-left"></i> Previous</button>
                    <button type="submit" class="btn-submit">Submit Application <i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
        </form>
    </div>
    
    
    

    
    <script>
let currentStep = 1;
const totalSteps = 3;

// Validation rules
const validationRules = {
    full_name: { required: true, minLength: 2, maxLength: 100, pattern: /^[A-Za-z\s.'-]+$/, errorMessage: "Name should contain only letters and spaces" },
    email: { required: true, pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, errorMessage: "Enter a valid email" },
    mobile: { required: true, pattern: /^[0-9]{10}$/, errorMessage: "Mobile must be 10 digits" },
    dob: { required: true, minAge: 18, errorMessage: "You must be at least 18 years old", validate: function(value){ 
        const dob = new Date(value); const today = new Date(); 
        let age = today.getFullYear() - dob.getFullYear(); 
        const m = today.getMonth() - dob.getMonth(); 
        if (m<0 || (m===0 && today.getDate()<dob.getDate())) age--; 
        return age; 
    }},
    gender: { required: true, errorMessage: "Select your gender" },
    address: { required: true, minLength:10, maxLength:500, errorMessage: "Address must be 10-500 characters" },
    nationality: { required: true, errorMessage: "Select nationality" },
    relocate: { required: true, errorMessage: "Select relocate option" },

    qualification: { required: true, errorMessage: "Select qualification" },
    institution: { required: true, minLength:2, maxLength:200, errorMessage: "Institution name invalid" },
    graduation_year: { required: true, min:1950, max:new Date().getFullYear(), errorMessage: "Graduation year invalid" },
    cgpa: { required:true, pattern:/^([0-9]{1,2}(\.[0-9]{1,2})?|100)$|^([0-9]{1,2}(\.[0-9]{1,3})?|10\.0)$/, errorMessage:"Enter valid CGPA/Percentage" },
    'skills[]': { required:true, minChecked:1, errorMessage:"Select at least one skill" },
    certifications: { maxLength:200, errorMessage:"Certifications max 200 chars" },

    experience: { required:true, errorMessage:"Select experience" },
    employment_status: { required:true, errorMessage:"Select employment status" },
    previous_org: { maxLength:150, errorMessage:"Max 150 chars" },
    job_title: { maxLength:100, errorMessage:"Max 100 chars" },
    skills_summary: { maxLength:1000, errorMessage:"Max 1000 chars" },
    resume: { required:true, allowedTypes:['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document'], maxSize:2*1024*1024, errorMessage:"Resume must be PDF/DOC/DOCX under 2MB" },
    declaration: { required:true, errorMessage:"You must accept declaration" }
};

// Progress bar update
function updateProgressBar(){
    for(let i=1;i<=totalSteps;i++){
        const ind = document.getElementById(`step${i}Indicator`);
        if(i<currentStep){ ind.classList.add('completed'); ind.classList.remove('active'); }
        else if(i===currentStep){ ind.classList.add('active'); ind.classList.remove('completed'); }
        else{ ind.classList.remove('active','completed'); }
    }
}

// Show step
function showStep(step){
    document.querySelectorAll('.step').forEach(el=>el.classList.remove('active'));
    document.getElementById(`step${step}`).classList.add('active');
    currentStep = step; updateProgressBar();
}

// Validate single field
function validateField(field){
    const rules = validationRules[field.name];
    if(!rules) return {isValid:true,errorMessage:''};
    let isValid = true, errorMessage='';
    const val = field.value.trim();

    // Required check
    if(rules.required){
        if(field.type==='checkbox' && field.name.endsWith('[]')){
            const checked = document.querySelectorAll(`input[name="${field.name}"]:checked`);
            if(rules.minChecked && checked.length<rules.minChecked){ isValid=false; errorMessage=rules.errorMessage; }
        } else if(field.type==='radio'){
            const checked = document.querySelector(`input[name="${field.name}"]:checked`);
            if(!checked){ isValid=false; errorMessage=rules.errorMessage; }
        } else if(field.type==='file'){
            if(!field.files || field.files.length===0){ isValid=false; errorMessage=rules.errorMessage; }
        } else if(!val){ isValid=false; errorMessage=rules.errorMessage; }
    }

    // Pattern
    if(isValid && rules.pattern && val){ if(!rules.pattern.test(val)){ isValid=false; errorMessage=rules.errorMessage; } }

    // Length
    if(isValid && val){
        if(rules.minLength && val.length<rules.minLength){ isValid=false; errorMessage=rules.errorMessage; }
        if(rules.maxLength && val.length>rules.maxLength){ isValid=false; errorMessage=rules.errorMessage; }
    }

    // Number range
    if(isValid && field.type==='number' && val){
        const n = parseInt(val);
        if(rules.min!==undefined && n<rules.min){ isValid=false; errorMessage=rules.errorMessage; }
        if(rules.max!==undefined && n>rules.max){ isValid=false; errorMessage=rules.errorMessage; }
    }

    // DOB check
    if(isValid && field.name==='dob' && val){
        const age = rules.validate(val);
        if(age<rules.minAge){ isValid=false; errorMessage=rules.errorMessage; }
    }

    // File check
    if(isValid && field.type==='file' && field.files.length>0){
        const file = field.files[0];
        if(rules.allowedTypes && !rules.allowedTypes.includes(file.type)){ isValid=false; errorMessage="Invalid file type"; }
        if(rules.maxSize && file.size>rules.maxSize){ isValid=false; errorMessage="File too large"; }
    }

    return {isValid,errorMessage};
}

// Validate step
function validateStep(step){
    const stepEl = document.getElementById(`step${step}`);
    const fields = stepEl.querySelectorAll('input, select, textarea');
    let stepValid=true;
    stepEl.querySelectorAll('.error-message').forEach(el=>el.remove());
    fields.forEach(field=>{
        if(field.type==='hidden') return;
        const res = validateField(field);
        if(!res.isValid){
            stepValid=false;
            if(field.type!=='checkbox' && field.type!=='radio'){
                field.classList.add('error');
                const errorDiv=document.createElement('div'); 
                errorDiv.className='error-message';
                errorDiv.textContent=res.errorMessage;
                if(field.parentNode) field.parentNode.appendChild(errorDiv);
            }
        } else {
            field.classList.remove('error');
        }
    });
    
    // Handle checkbox and radio group errors
    document.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(field=>{
        const fg = field.closest('.form-group');
        if(fg && !fg.querySelector('.error-message')){
            const res = validateField(field);
            if(!res.isValid){
                stepValid=false;
                const errorDiv=document.createElement('div'); 
                errorDiv.className='error-message';
                errorDiv.textContent=res.errorMessage;
                fg.appendChild(errorDiv);
            }
        }
    });
    
    return stepValid;
}

// Next / Prev
function nextStep(){ if(validateStep(currentStep)) { if(currentStep<totalSteps) showStep(currentStep+1); } }
function prevStep(){ if(currentStep>1) showStep(currentStep-1); }

// Resume preview
function updateResumePreview(){
    const input=document.getElementById('resume');
    const preview=document.getElementById('resumePreview');
    const fileName=document.getElementById('fileName');
    const fileSize=document.getElementById('fileSize');
    if(input.files.length>0){
        const f = input.files[0];
        fileName.textContent=f.name;
        fileSize.textContent=(f.size/1024).toFixed(2)+" KB";
        preview.classList.add('active');
    }
}
function removeResume(){ 
    const input=document.getElementById('resume'); const preview=document.getElementById('resumePreview');
    input.value=''; preview.classList.remove('active'); 
    document.getElementById('fileName').textContent='No file selected';
    document.getElementById('fileSize').textContent='0 KB';
}

// Character counter
function setupCharacterCounters(){
    document.querySelectorAll('textarea').forEach(textarea=>{
        const existingCounter = textarea.parentNode.querySelector('.character-count');
        if(existingCounter) return;
        const counter=document.createElement('div'); counter.className='character-count';
        const max=validationRules[textarea.name]?.maxLength||1000;
        counter.textContent=`0 / ${max} characters`; textarea.parentNode.appendChild(counter);
        textarea.addEventListener('input',function(){
            const len=this.value.length; counter.textContent=`${len} / ${max} characters`;
            if(len>max){ counter.style.color='#e74c3c'; this.classList.add('error'); }
            else { counter.style.color='#7f8c8d'; this.classList.remove('error'); }
        });
    });
}



// Initialize
window.onload=function(){
    showStep(1); updateProgressBar(); setupCharacterCounters();
    document.querySelectorAll('input, textarea, select').forEach(field=>{
        field.addEventListener('blur',function(){ const res=validateField(this); if(!res.isValid){ this.classList.add('error'); } else this.classList.remove('error'); });
        field.addEventListener('input',function(){ this.classList.remove('error'); const e=this.parentNode.querySelector('.error-message'); if(e) e.remove(); });
    });
    document.getElementById('resume').addEventListener('change',updateResumePreview);
    document.getElementById('jobForm').addEventListener('submit',function(e){
        e.preventDefault();
        let valid=true;
        for(let step=1;step<=totalSteps;step++){ if(!validateStep(step)){ valid=false; showStep(step); break; } }
        if(valid) this.submit(); // Form will submit to PHP (process.php) for storage
        else alert('Please fix errors before submitting');
    });
};
</script>
</body>
</html>