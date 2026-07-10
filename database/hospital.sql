CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO departments (department_name) VALUES
('Cardiology'),
('Neurology'),
('Orthopedic'),
('Medicine'),
('ENT'),
('Dental'),
('Eye'),
('Skin');

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO admin (full_name,email,password)
VALUES
('Administrator','admin@gmail.com','admin123');

CREATE TABLE doctors (

    id INT AUTO_INCREMENT PRIMARY KEY,

    department_id INT,

    full_name VARCHAR(100),

    email VARCHAR(100) UNIQUE,

    phone VARCHAR(20),

    qualification VARCHAR(100),

    experience INT,

    image VARCHAR(255),

    password VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (department_id)
    REFERENCES departments(id)
);

CREATE TABLE patients (

    id INT AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(100),

    email VARCHAR(100) UNIQUE,

    phone VARCHAR(20),

    gender VARCHAR(20),

    age INT,

    address TEXT,

    password VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (

    id INT AUTO_INCREMENT PRIMARY KEY,

    patient_id INT,

    doctor_id INT,

    appointment_date DATE,

    appointment_time TIME,

    problem TEXT,

    status ENUM('Pending','Approved','Rejected','Completed') DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(patient_id) REFERENCES patients(id),

    FOREIGN KEY(doctor_id) REFERENCES doctors(id)

);

