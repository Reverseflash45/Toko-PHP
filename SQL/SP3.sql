DELIMITER $$
CREATE PROCEDURE sp_laporan_penjualan_bulanan(IN tahun INT)
BEGIN
    SELECT 
        MONTHNAME(created_at) AS bulan,
        COALESCE(SUM(total_nilai),0) AS total_penjualan
    FROM penjualan
    WHERE YEAR(created_at) = tahun
    GROUP BY MONTH(created_at)
    ORDER BY MONTH(created_at);
END $$
DELIMITER ;
