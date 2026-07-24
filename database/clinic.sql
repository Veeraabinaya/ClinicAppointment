CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(10) NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    visit_date DATE NOT NULL,
    complaint VARCHAR(255),
    followup_date DATE NOT NULL,
    attended ENUM('Yes', 'No') DEFAULT 'No',
    contact VARCHAR(15) NOT NULL
);