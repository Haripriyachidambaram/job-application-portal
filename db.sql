CREATE DATABASE job_portal;
USE job_portal;

CREATE TABLE job_applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,

    -- Step 1: Basic Information
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    address TEXT NOT NULL,
    nationality VARCHAR(50) NOT NULL,
    relocate VARCHAR(10) NOT NULL,

    -- Step 2: Academic Information
    qualification VARCHAR(50) NOT NULL,
    institution VARCHAR(100) NOT NULL,
    graduation_year YEAR NOT NULL,
    cgpa VARCHAR(10) NOT NULL,
    technical_skills VARCHAR(255) NOT NULL,
    certifications VARCHAR(255),

    -- Step 3: Experience
    experience VARCHAR(50) NOT NULL,
    employment_status VARCHAR(50) NOT NULL,
    previous_org VARCHAR(100),
    job_title VARCHAR(100),
    skills_summary TEXT,
    resume_path VARCHAR(255) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE job_applications ADD COLUMN specialization VARCHAR(100) NOT NULL;