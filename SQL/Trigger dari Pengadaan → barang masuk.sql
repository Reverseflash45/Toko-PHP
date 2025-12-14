DELIMITER $$
CREATE TRIGGER trg_pengadaan_to_kartustok
AFTER INSERT ON detail_pengadaan
FOR EACH ROW
BEGIN
    INSERT INTO kartu_stok (idbarang, jenis_transaksi, masuk, keluar, stock, idtransaksi)
    VALUES (
        NEW.idbarang,    
        'P',              
        NEW.jumlah,    
        0,             
        NEW.jumlah,       
        NEW.idpengadaan  
    );
END$$
DELIMITER ;
