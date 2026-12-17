-- Replaces the old car tables. Your admin account is kept.
DROP TABLE IF EXISTS rentals, cars;
CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(30) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL);
CREATE TABLE cars (id INT AUTO_INCREMENT PRIMARY KEY, car_name VARCHAR(100) NOT NULL, registration_no VARCHAR(20) NOT NULL UNIQUE,
  category VARCHAR(20) NOT NULL, model_year INT NOT NULL, transmission VARCHAR(20) NOT NULL, seats INT NOT NULL,
  daily_rate INT NOT NULL, deposit INT NOT NULL, status VARCHAR(40) NOT NULL, damages VARCHAR(100) NOT NULL,
  image MEDIUMTEXT NOT NULL, image_type VARCHAR(20) NOT NULL, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO cars (car_name,registration_no,category,model_year,transmission,seats,daily_rate,deposit,status,damages,image,image_type) VALUES
('Suzuki Alto','LEA-1001','Hatchback',2022,'Manual',4,4000,10000,'Available','None','images/car1.webp','file'),
('Toyota Corolla','LEB-1002','Sedan',2023,'Automatic',5,8000,20000,'Available','None','images/car2.webp','file'),
('Honda Civic','LEC-1003','Sedan',2023,'Automatic',5,10000,25000,'Available','None','images/car3.webp','file'),
('Kia Sportage','LED-1004','SUV',2024,'Automatic',5,14000,30000,'Available','None','images/car4.webp','file');
