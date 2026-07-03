-- HRGetafe basic schema (MySQL)
CREATE DATABASE IF NOT EXISTS hrgetafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hrgetafe;

-- Roles & Users
CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  employee_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Employee master
CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_number VARCHAR(50) UNIQUE,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  middle_name VARCHAR(100),
  birth_date DATE,
  gender ENUM('M','F','Other') DEFAULT 'Other',
  position VARCHAR(150),
  department VARCHAR(150),
  date_hired DATE,
  email VARCHAR(150),
  phone VARCHAR(50),
  address TEXT,
  status ENUM('Active','Inactive','On Leave') DEFAULT 'Active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Attendance
CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NOT NULL,
  date DATE NOT NULL,
  time_in TIME DEFAULT NULL,
  time_out TIME DEFAULT NULL,
  status ENUM('Present','Absent','Late','On Leave','Half Day') DEFAULT 'Present',
  remarks VARCHAR(255),
  recorded_by INT,
  recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employee_id) REFERENCES employees(id),
  INDEX(employee_id, date)
);

-- Leaves
CREATE TABLE leaves (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NOT NULL,
  leave_type VARCHAR(100), -- e.g., Sick, Vacation, Maternity
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  days DECIMAL(5,2) NOT NULL,
  reason TEXT,
  status ENUM('Pending','Approved','Denied') DEFAULT 'Pending',
  requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  decided_by INT,
  decided_at TIMESTAMP NULL,
  FOREIGN KEY (employee_id) REFERENCES employees(id)
);

-- Payroll (simplified)
CREATE TABLE payroll_runs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  run_name VARCHAR(150),
  period_start DATE,
  period_end DATE,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE payroll_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payroll_run_id INT NOT NULL,
  employee_id INT NOT NULL,
  basic_pay DECIMAL(12,2) DEFAULT 0,
  allowances DECIMAL(12,2) DEFAULT 0,
  deductions DECIMAL(12,2) DEFAULT 0,
  net_pay DECIMAL(12,2) GENERATED ALWAYS AS (basic_pay + allowances - deductions) STORED,
  FOREIGN KEY (payroll_run_id) REFERENCES payroll_runs(id),
  FOREIGN KEY (employee_id) REFERENCES employees(id)
);

-- Audit log
CREATE TABLE audit_logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  action VARCHAR(200),
  table_name VARCHAR(100),
  record_id VARCHAR(100),
  details TEXT,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed basic roles
INSERT IGNORE INTO roles (name) VALUES ('hr_admin'), ('payroll'), ('staff');