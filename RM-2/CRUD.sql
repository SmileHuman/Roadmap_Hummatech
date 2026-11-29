--CREATE
INSERT INTO jurusan (nama_jurusan)
VALUES ('Rekayasa Perangkat Lunak');

INSERT INTO kelas (nama_kelas, jurusan_id)
VALUES ('X RPL 1', 1);

INSERT INTO siswa (nisn, nama, nilai, kelas_id)
VALUES
('0011223344', 'Budi Santoso', 85, 1),
('0011223345', 'Budi Sampul', 80, 1),
('0011223346', 'Budi Hartono', 70, 1);

--READ
SELECT * FROM siswa;

SELECT *
FROM siswa
WHERE id = 1;

SELECT id, nisn, nama, nilai
FROM siswa
WHERE nilai >= 80
ORDER BY nilai DESC;

SELECT id, nisn, nama, nilai
FROM siswa
WHERE nilai >= 80
ORDER BY nilai ASC;

--UPDATE
UPDATE siswa
SET nama = 'Raditya'
WHERE nisn = '0011223344';

UPDATE siswa
SET nilai = 93
WHERE nisn = '0011223345';

--DELETE
DELETE FROM siswa
WHERE id = 1;

DELETE FROM siswa WHERE nisn = '0051234567';