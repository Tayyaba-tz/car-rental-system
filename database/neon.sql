-- Replaces the old car tables. Your admin account is kept.
DROP TABLE IF EXISTS rentals, cars;
CREATE TABLE IF NOT EXISTS admins (id SERIAL PRIMARY KEY, username VARCHAR(30) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL);
CREATE TABLE cars (id SERIAL PRIMARY KEY, car_name VARCHAR(100) NOT NULL, registration_no VARCHAR(20) NOT NULL UNIQUE,
  category VARCHAR(20) NOT NULL, model_year INT NOT NULL, transmission VARCHAR(20) NOT NULL, seats INT NOT NULL,
  daily_rate INT NOT NULL, deposit INT NOT NULL, status VARCHAR(40) NOT NULL, damages VARCHAR(100) NOT NULL,
  image TEXT NOT NULL, image_type VARCHAR(20) NOT NULL, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
