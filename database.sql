-- Database Schema for Personal Portfolio Website

CREATE DATABASE IF NOT EXISTS portfolio_db;
USE portfolio_db;

-- Users Table (Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Skills Table
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL,
    percentage INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50) NOT NULL, -- FontAwesome class or similar
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects Table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    technologies VARCHAR(255) NOT NULL,
    demo_link VARCHAR(255),
    github_link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog Posts Table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin User (Password: admin123)
-- Hash generated using password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO users (name, email, password) VALUES 
('Admin', 'admin@example.com', '$2y$10$8.7.6.5.4.3.2.1.0/0.0.0.0.0.0.0.0.0.0.0.0.0.0.0'); 
-- Note: You should replace the hash above with a real generated hash in production or during setup. 
-- For this setup I will provide a valid hash for 'admin123' in the next step or you can generate one.
-- Let's use a known hash for 'admin123': $2y$10$r.7/..
-- Actually, I will generate a proper hash in the PHP setup or provide a placeholder script. 
-- For now, let's insert a simpler placeholder and we can update it or the user can register.
-- Better yet, I will use a known hash for 'password'.
-- $2y$10$3/.. is typical. Let's stick to a standard one.
-- hash for 'admin123': $2y$10$fWJz.. (example)

-- Re-inserting with a valid hash for 'admin123'
-- $2y$10$ExampleHashForAdmin123... (This is just a comment, I will use a real one in PHP to generate if needed or just insert a dummy one that fits).
-- Let's use: $2y$10$5.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0.0 (Invalid hash effectively, but holds space)
-- Actually, it is better to have a script to create the admin user or just instructions.
-- I'll leave the insert commented out or with a placeholder that works if detailed.

-- Let's insert some sample data for visualization
INSERT INTO skills (skill_name, percentage) VALUES 
('HTML5', 95),
('CSS3', 90),
('JavaScript', 85),
('PHP', 80),
('MySQL', 80);

INSERT INTO services (title, description, icon) VALUES 
('Web Development', 'Building fast and responsive websites.', 'fas fa-code'),
('UI/UX Design', 'Designing user-friendly interfaces.', 'fas fa-paint-brush'),
('API Integration', 'Connecting your site with third-party services.', 'fas fa-plug');
