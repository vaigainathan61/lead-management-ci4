-- leads_schema.sql
CREATE DATABASE IF NOT EXISTS lead_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lead_management;


DROP TABLE IF EXISTS leads;
CREATE TABLE leads (
id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
leadId VARCHAR(32) NOT NULL UNIQUE,
customer_name VARCHAR(255) NOT NULL,
mobile_number VARCHAR(20) NOT NULL UNIQUE,
enquiry_for ENUM('Samsung','Apple','Pixel') NOT NULL,
status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
rejection_reason TEXT NULL,
agent_id VARCHAR(64) NULL,
agent_name VARCHAR(255) NULL,
created_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
INDEX idx_status (status),
INDEX idx_enquiry_for (enquiry_for),
INDEX idx_agent_name (agent_name),
INDEX idx_created_date (created_date),
INDEX idx_updated_date (updated_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- sample data
INSERT INTO leads (leadId, customer_name, mobile_number, enquiry_for, status, rejection_reason, agent_id, agent_name)
VALUES
('LD20251130-001','Ramesh Kumar','9876543210','Samsung','pending',NULL,'101','Ajay Singh'),
('LD20251130-002','Priya Mehta','9988776655','Apple','approved',NULL,'102','Rohan'),
('LD20251130-003','John Mathew','9123456780','Pixel','rejected','Wrong details','103','Sneha'),
('LD20251130-004','Arjun Verma','9090909090','Samsung','pending',NULL,'101','Ajay Singh'),
('LD20251130-005','Kriti Sharma','9091234567','Apple','pending',NULL,'102','Rohan');