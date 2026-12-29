<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>MR Region - <?= html_escape($mr['judul']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; margin: 20px; line-height: 1.35; }
        .page-break { page-break-before: always; }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .header-center { text-align: center; margin-bottom: 12px; }
        .logo { height: 55px; }
        .title { font-size: 14px; font-weight: bold; }
        .subtitle { font-size: 11px; }
        table.data { width: 100%; border-collapse: collapse; margin: 10px 0; }
        table.data th, table.data td { border: 1px solid #000; padding: 5px 6px; }
        table.data th { background: #e9ecef; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .code-line { font-weight: bold; margin-bottom: 6px; }
        .photo-grid { width: 100%; border-collapse: collapse; }
        .photo-grid td { width: 50%; border: 1px solid #000; vertical-align: top; padding: 6px; }
        .photo-title { font-weight: bold; font-size: 10px; margin-bottom: 6px; }
        .photo-img { max-width: 100%; max-height: 180px; display: block; margin: 0 auto; }
        @media print {
            body { margin: 10mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <?php $logo_exists = file_exists(FCPATH . 'assets/uploads/ias.png'); ?>

    <div class="no-print" style="margin-bottom:15px;">
        <button onclick="window.print()">Cetak</button>
    </div>

    <!-- HALAMAN 1: MATERIAL REQUEST -->
    <div style="text-align:right;">
        <?php if ($logo_exists) : ?>
            <img src="<?= base_url('assets/uploads/ias.png') ?>" alt="Logo" class="logo">
        <?php endif; ?>
    </div>
    <div class="header-center">
        <div class="title">MATERIAL REQUEST</div>
        <div class="subtitle">Pengoperasian &amp; Pemeliharaan Peralatan Airport Electrical Services</div>
        <div class="subtitle">Bandara Internasional Soekarno - Hatta 2026 - 2027</div>
        <div class="subtitle"><strong><?= html_escape($mr['judul']) ?> - <?= html_escape($mr['periode']) ?></strong></div>
    </div>

    <?php if (!empty($mr['kode_boq'])) : ?>
        <div class="code-line">CODE : <?= html_escape($mr['kode_boq']) ?></div>
    <?php endif; ?>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Item</th>
                <th width="8%">Vol</th>
                <th width="10%">SAT</th>
                <th width="14%">Harga Satuan (Rp)</th>
                <th width="14%">Jumlah (Rp)</th>
                <th width="12%">Spesifikasi</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($items as $item) : ?>
                <?php
                $subtotal = ((float) $item['volume']) * ((float) $item['harga_satuan']);
                $st = !empty($item['status']) ? $item['status'] : 'diajukan';
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= html_escape($item['nama_item']) ?></td>
                    <td class="text-center"><?= rtrim(rtrim(number_format($item['volume'], 2, '.', ''), '0'), '.') ?></td>
                    <td class="text-center"><?= html_escape($item['satuan']) ?></td>
                    <td class="text-right"><?= number_format($item['harga_satuan'], 2, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($subtotal, 2, ',', '.') ?></td>
                    <td class="text-center"><?= html_escape($item['spesifikasi'] ?: 'Terlampir') ?></td>
                    <td class="text-center"><?= html_escape($status_labels[$st] ?? ucfirst($st)) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="5" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right"><strong><?= number_format($total_harga, 2, ',', '.') ?></strong></td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <!-- HALAMAN 2: LAMPIRAN SPESIFIKASI FOTO -->
    <div class="page-break"></div>
    <div class="header-center">
        <div class="title">LAMPIRAN SPESIFIKASI ITEM</div>
        <div class="subtitle"><?= html_escape($mr['judul']) ?> - <?= html_escape($mr['periode']) ?></div>
    </div>
    <table class="photo-grid">
        <?php
        $chunks = array_chunk($items, 2);
        $num = 1;
        foreach ($chunks as $pair) :
        ?>
            <tr>
                <?php foreach ($pair as $item) : ?>
                    <td>
                        <div class="photo-title"><?= $num++ ?>. <?= html_escape($item['nama_item']) ?></div>
                        <?php if (!empty($item['foto_item']) && file_exists(FCPATH . 'assets/uploads/mr_region/' . $item['foto_item'])) : ?>
                            <img src="<?= base_url('assets/uploads/mr_region/' . $item['foto_item']) ?>" alt="Foto" class="photo-img">
                        <?php else : ?>
                            <div class="text-center" style="padding:40px 0;color:#888;">Tidak ada foto</div>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
                <?php if (count($pair) < 2) : ?>
                    <td></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
