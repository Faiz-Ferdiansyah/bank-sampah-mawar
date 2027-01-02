-- XAMPP: buat dulu database db_bank_sampah, pilih, lalu Import file ini.
-- Hosting (mis. InfinityFree): buat database di panel hosting, pilih di phpMyAdmin, lalu Import file ini.
CREATE TABLE jenis_sampah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL UNIQUE,
  golongan VARCHAR(20) NOT NULL,
  harga_beli INT NOT NULL,
  harga_jual INT NOT NULL,
  stok DECIMAL(10,2) NOT NULL DEFAULT 0,
  status VARCHAR(10) NOT NULL DEFAULT 'diterima',
  diperbarui_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO jenis_sampah (nama, golongan, harga_beli, harga_jual, stok, status) VALUES
('Botol PET bening','Plastik',3000,4200,25.5,'diterima'),
('Gelas plastik','Plastik',2500,3500,12,'diterima'),
('Plastik keras','Plastik',1500,2300,8,'diterima'),
('Kardus','Kertas',1800,2600,40,'diterima'),
('Kertas HVS','Kertas',2000,2900,15,'diterima'),
('Koran','Kertas',1700,2400,10,'diterima'),
('Kaleng aluminium','Logam',9000,12000,6.5,'diterima'),
('Besi','Logam',3500,4800,30,'diterima'),
('Tembaga','Logam',60000,75000,1.5,'diterima'),
('Botol kaca','Kaca',500,900,20,'diterima'),
('Kantong kresek','Plastik',300,600,0,'tidak');
