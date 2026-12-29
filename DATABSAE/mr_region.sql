-- Tabel untuk fitur Material Request ke Region (khusus role admin)
-- Kategori: grease_majun (Consumable Grease-Majun), atk (ATK), spare_part (Spare Part)
-- Status dikelola per item di tabel mr_region_item.

CREATE TABLE IF NOT EXISTS `mr_region` (
  `id_mr_region` int(11) NOT NULL AUTO_INCREMENT,
  `kategori` enum('grease_majun','atk','spare_part') NOT NULL,
  `kode_boq` varchar(50) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `periode` varchar(100) NOT NULL,
  `lampiran_pdf` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mr_region`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mr_region_item` (
  `id_item` int(11) NOT NULL AUTO_INCREMENT,
  `id_mr_region` int(11) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT '1',
  `nama_item` varchar(255) NOT NULL,
  `volume` decimal(12,2) NOT NULL DEFAULT '0.00',
  `satuan` varchar(50) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `spesifikasi` varchar(150) DEFAULT 'Terlampir',
  `foto_item` varchar(255) DEFAULT NULL,
  `status` enum('diajukan','diterima','dikembalikan','selesai') NOT NULL DEFAULT 'diajukan',
  PRIMARY KEY (`id_item`),
  KEY `idx_mr_region` (`id_mr_region`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_mr_region_item_header` FOREIGN KEY (`id_mr_region`) REFERENCES `mr_region` (`id_mr_region`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
