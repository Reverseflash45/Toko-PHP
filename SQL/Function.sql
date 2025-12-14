CREATE FUNCTION get_harga_jual(harga_beli INT, persen_margin DOUBLE)
RETURNS INT
DETERMINISTIC
RETURN harga_beli + CEIL(harga_beli * persen_margin / 100);