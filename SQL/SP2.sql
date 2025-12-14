DELIMITER $$
CREATE PROCEDURE sp_laporan_stok_barang()
BEGIN
    SELECT 
        b.idbarang,
        b.nama AS nama_barang,
        COALESCE(SUM(k.masuk),0) AS total_masuk,
        COALESCE(SUM(k.keluar),0) AS total_keluar,
        (COALESCE(SUM(k.masuk),0) - COALESCE(SUM(k.keluar),0)) AS stok_akhir
    FROM barang b
    LEFT JOIN kartu_stok k ON k.idbarang = b.idbarang
    GROUP BY b.idbarang, b.nama
    ORDER BY b.idbarang;
END $$
DELIMITER ;