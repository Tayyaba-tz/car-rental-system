CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE cars (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, daily_rate INT NOT NULL, image VARCHAR(100) NOT NULL);
CREATE TABLE rentals (id INT AUTO_INCREMENT PRIMARY KEY, rental_code VARCHAR(20) NOT NULL UNIQUE, car_id INT NOT NULL,
  customer_name VARCHAR(100) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(100) NOT NULL,
  start_date DATE NOT NULL, return_date DATE NOT NULL, daily_rate INT NOT NULL, deposit INT NOT NULL,
  deposit_status VARCHAR(20) NOT NULL, deduction INT NOT NULL DEFAULT 0, rental_status VARCHAR(20) NOT NULL,
  damages VARCHAR(100) NOT NULL, notes VARCHAR(255) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (car_id) REFERENCES cars(id));
CREATE TABLE sessions (id VARCHAR(128) PRIMARY KEY, data TEXT NOT NULL, expires INT NOT NULL);

INSERT INTO admins (username,email,password) VALUES ('admin','admin@example.com','$2y$10$avpSZXj/K4t/Twb/aBH.uOGIbLiKU21zvv77EubQewgLEvR0rt5RS');
INSERT INTO cars (name,daily_rate,image) VALUES ('Suzuki Alto',4000,'car1.webp'),('Toyota Corolla',8000,'car2.webp'),('Honda Civic',10000,'car3.webp'),('Kia Sportage',14000,'car4.webp');
INSERT INTO rentals (rental_code,car_id,customer_name,phone,email,start_date,return_date,daily_rate,deposit,deposit_status,deduction,rental_status,damages,notes) VALUES
('R-001',2,'Ali Khan','0300-0000001','ali@example.com','2026-12-15','2026-12-19',8000,20000,'Held',0,'Out','None',''),
('R-002',1,'Sara Ahmed','0300-0000002','sara@example.com','2026-12-01','2026-12-03',4000,10000,'Partly refunded',2000,'Returned','Scratches','Left door');
