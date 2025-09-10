
-- SQL schema and initial data for CRUD app

CREATE DATABASE IF NOT EXISTS crud_db;
USE crud_db;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

DROP TABLE IF EXISTS pegawai;
CREATE TABLE pegawai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200),
  jabatan VARCHAR(200),
  photo VARCHAR(255),
  catatan TEXT
);

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO users (username,password,role) VALUES 
('admin', '$2y$10$abcdefghijklmnopqrstuv.Cj1pZl8W7iQp5cHp/Plk8mLxwM6', 'admin');

-- Example data pegawai
INSERT INTO pegawai (nama,jabatan,photo,catatan) VALUES
('Manver Jacobson','Web Development','assets/img/avatar.png','Senior developer'),
('Marsha Singer','Data Analysis','assets/img/avatar.png','Ahli data dan statistik'),
('Ronnie Blake','Game Development','assets/img/avatar.png','Developer game indie'),
('Pauline Smith','Web Design','assets/img/avatar.png','UI/UX Designer'),
('Mike Brown','Mobile Development','assets/img/avatar.png','Android dan iOS dev');
