DELIMITER //
CREATE PROCEDURE laporan_pembelian(IN tgl_awal DATE, IN tgl_akhir DATE, IN kode VARCHAR(50))
BEGIN
    SELECT p.id as pembelian_id, p.tanggal, b.kode_barang, b.nama_barang, d.qty, d.harga, d.subtotal
    FROM pembelians p
    JOIN pembelian_details d ON p.id = d.pembelian_id
    JOIN barangs b ON b.id = d.barang_id
    WHERE p.tanggal BETWEEN tgl_awal AND tgl_akhir
    AND (kode IS NULL OR kode = '' OR b.kode_barang = kode);
END //
DELIMITER ;