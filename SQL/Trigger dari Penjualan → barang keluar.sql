USE toko_db;

DROP TRIGGER IF EXISTS trg_penjualan_to_kartustok;

DELIMITER $$
CREATE TRIGGER trg_penjualan_to_kartustok
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    INSERT INTO kartu_stok (idbarang, jenis_transaksi, masuk, keluar, stock, idtransaksi)
    VALUES (
        NEW.idbarang,             
        'J',                      
        0,                      
        NEW.jumlah,             
        0 - NEW.jumlah,           
        NEW.penjualan_idpenjualan  
    );
END$$
DELIMITER ;
