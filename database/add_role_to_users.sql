-- Add role column to users table
ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') NOT NULL DEFAULT 'user';

-- Create an admin user (username: admin, password: Admin@123)
INSERT INTO users (username, email, password, role) 
VALUES ('admin', 'admin@flexmarket.com', '$2y$10$8WxhZ7RUoQeKh3aH3ZX.8.F.YC4bqgpnWxbbMJSXaPvTQcZJQhGqe', 'admin');

-- Update an existing user to admin role if needed (uncomment and modify as needed)
-- UPDATE users SET role = 'admin' WHERE username = 'existing_username';

-- Display success message
SELECT 'User roles added successfully!' AS Message;