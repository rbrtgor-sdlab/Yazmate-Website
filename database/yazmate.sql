CREATE DATABASE yazmate_db;

USE yazmate_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) UNIQUE,
    phone VARCHAR(50),
    password VARCHAR(255) NOT NULL,
    role ENUM(
        'customer',
        'corporate',
        'driver',
        'admin'
    ) DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_name VARCHAR(255),
    registration_no VARCHAR(100),
    category VARCHAR(100),
    daily_rate DECIMAL(10,2),
    status ENUM(
        'available',
        'booked',
        'maintenance'
    ) DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE drivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255),
    phone VARCHAR(50),
    license_no VARCHAR(100),
    status ENUM(
        'available',
        'assigned',
        'off-duty'
    ) DEFAULT 'available'
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    vehicle_id INT,
    pickup_location VARCHAR(255),
    destination VARCHAR(255),
    service_type VARCHAR(100),
    booking_date DATE,
    booking_time TIME,
    status ENUM(
        'pending',
        'confirmed',
        'completed',
        'cancelled'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(user_id)
    REFERENCES users(id),

    FOREIGN KEY(vehicle_id)
    REFERENCES vehicles(id)
);

CREATE TABLE invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    amount DECIMAL(10,2),
    invoice_status ENUM(
        'paid',
        'pending'
    ) DEFAULT 'pending',

    FOREIGN KEY(booking_id)
    REFERENCES bookings(id)
);
CREATE TABLE driver_assignments (

    id INT AUTO_INCREMENT PRIMARY KEY,

    booking_id INT NOT NULL,

    driver_id INT NOT NULL,

    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (booking_id)
    REFERENCES bookings(id),

    FOREIGN KEY (driver_id)
    REFERENCES drivers(id)
);

CREATE TABLE payments (

    id INT AUTO_INCREMENT PRIMARY KEY,

    booking_id INT,

    phone VARCHAR(50),

    amount DECIMAL(10,2),

    mpesa_receipt VARCHAR(255),

    payment_status ENUM(
        'pending',
        'paid',
        'failed'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Insert default admin user
INSERT INTO users (full_name, email, username, phone, password, role, created_at)
VALUES ('Admin User', 'rbrtgor@gmail.com', 'rbrtgor@gmail.com', '+254729389819', '$2y$10$pAwUMfd7aKKYrIQQoIOk3eswQlXuiEXPO0VvkIZFC0Lbx5pN8LLlK', 'admin', NOW());
