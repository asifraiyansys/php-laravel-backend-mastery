TRUNCATE TABLE users RESTART IDENTITY;

-- 1. INSERT: Add new records to the table
INSERT INTO users(name, email, age) VALUES 

('Asif Raiyan', 'asifraiyansys@gmail.com', 26),
('Md Tamim', 'mdtamim@gmail.com', 13),
('Sabbir Islam', 'sabbirislam@gmail.com', 23);

-- 2. SELECT: Retrieve all records from the table
SELECT * FROM users;

-- 3. WHERE: Filter records based on a condition
SELECT name, email FROM users WHERE age>=25;

-- 4. UPDATE: Modify an existing record
UPDATE users
SET age = 50
WHERE email = 'asifraiyansys@gmail.com';

-- 5. DELETE: Remove a specific record from the table
DELETE FROM users
WHERE email = 'sabbirislam@gmail.com';

-- 6. Final Check: Verify the remaining records
SELECT * FROM users;

