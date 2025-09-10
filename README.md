
Project CRUD sederhana (PHP + MySQL + Bootstrap 5)
-------------------------------------------------

1. Import SQL ke database MySQL:

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

CREATE TABLE pegawai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200),
  jabatan VARCHAR(200),
  photo VARCHAR(255),
  catatan TEXT
);

-- Contoh akun admin (ganti password sesuai kebutuhan)
-- password: admin123
INSERT INTO users (username,password,role) VALUES ('admin', '{PASSWORD_HASH}', 'admin');

Note: Gantilah {PASSWORD_HASH} dengan hasil dari PHP:
echo password_hash('admin123', PASSWORD_DEFAULT);
or register via registrasi.php then set role admin in DB.
