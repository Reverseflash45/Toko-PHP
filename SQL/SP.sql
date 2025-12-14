DELIMITER $$
CREATE PROCEDURE sp_insert_pengadaan (
    IN p_user INT,
    IN p_vendor INT,
    IN p_subtotal INT,
    IN p_ppn INT,
    IN p_total INT,
    IN p_status CHAR(1)
)
BEGIN
    INSERT INTO pengadaan (
        user_iduser,
        vendor_idvendor,
        subtotal_nilai,
        ppn,
        total_nilai,
        status
    )
    VALUES (
        p_user,
        p_vendor,
        p_subtotal,
        p_ppn,
        p_total,
        p_status
    );
END $$
DELIMITER ;

-- nyimpen transaksi pengadaan barang baru.