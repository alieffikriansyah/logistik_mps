<div class="card shadow-sm border-bottom-primary">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="h5 align-middle m-0 font-weight-bold text-primary">
                    Detail Material Request Region
                </h4>
            </div>
            <div class="col-auto">
                <a href="<?= base_url('mr_region/print_mr/' . $mr['id_mr_region']) ?>" target="_blank" class="btn btn-sm btn-primary">
                    <i class="fa fa-print"></i> Cetak Dokumen
                </a>
                <a href="<?= base_url('mr_region/edit/' . $mr['id_mr_region']) ?>" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i> Edit
                </a>
                <a href="<?= base_url('mr_region?tab=' . $mr['kategori']) ?>" class="btn btn-sm btn-secondary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        <?= $this->session->flashdata('pesan'); ?>

        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr><th width="35%">Kategori</th><td>: <?= $kategori_labels[$mr['kategori']] ?? $mr['kategori'] ?></td></tr>
                    <tr><th>Kode BOQ</th><td>: <?= html_escape($mr['kode_boq'] ?: '-') ?></td></tr>
                    <tr><th>Judul Pengadaan</th><td>: <?= html_escape($mr['judul']) ?></td></tr>
                    <tr><th>Periode</th><td>: <?= html_escape($mr['periode']) ?></td></tr>
                </table>
            </div>
        </div>

        <h6 class="font-weight-bold text-primary">Daftar Item &amp; Status</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th width="4%" class="text-center">No</th>
                        <th>Nama Barang</th>
                        <th class="text-center">SAT</th>
                        <th class="text-center">VOL</th>
                        <th class="text-right">Harga Satuan (Rp)</th>
                        <th class="text-right">Jumlah (Rp)</th>
                        <th class="text-center">Spesifikasi</th>
                        <th width="20%" class="text-center">Status Item</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)) : ?>
                        <?php
                        $status_badge = [
                            'diajukan' => 'info',
                            'diterima' => 'primary',
                            'dikembalikan' => 'warning',
                            'selesai' => 'success',
                        ];
                        $no = 1;
                        foreach ($items as $item) :
                            $subtotal = ((float) $item['volume']) * ((float) $item['harga_satuan']);
                            $cur_status = !empty($item['status']) ? $item['status'] : 'diajukan';
                            $badge = isset($status_badge[$cur_status]) ? $status_badge[$cur_status] : 'secondary';
                        ?>
                            <tr>
                                <td class="text-center align-middle"><?= $no++ ?></td>
                                <td class="align-middle"><?= html_escape($item['nama_item']) ?></td>
                                <td class="text-center align-middle"><?= html_escape($item['satuan']) ?></td>
                                <td class="text-center align-middle"><?= rtrim(rtrim(number_format($item['volume'], 2, '.', ''), '0'), '.') ?></td>
                                <td class="text-right align-middle"><?= number_format($item['harga_satuan'], 2, ',', '.') ?></td>
                                <td class="text-right align-middle"><?= number_format($subtotal, 2, ',', '.') ?></td>
                                <td class="text-center align-middle"><?= html_escape($item['spesifikasi']) ?></td>
                                <td class="text-center align-middle">
                                    <?= form_open('mr_region/update_item_status/' . $mr['id_mr_region'] . '/' . $item['id_item'], ['class' => 'form-inline justify-content-center']); ?>
                                        <span class="badge badge-<?= $badge ?> mr-2 text-uppercase"><?= $status_labels[$cur_status] ?? $cur_status ?></span>
                                        <select name="status" class="custom-select custom-select-sm" onchange="this.form.submit()">
                                            <?php foreach ($status_labels as $s_val => $s_lbl) : ?>
                                                <option value="<?= $s_val ?>" <?= $cur_status === $s_val ? 'selected' : '' ?>><?= $s_lbl ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?= form_close(); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="8" class="text-center text-muted">Belum ada item.</td></tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-right">TOTAL</th>
                        <th class="text-right"><?= number_format($total_harga, 2, ',', '.') ?></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php if (!empty($mr['lampiran_pdf'])) : ?>
            <div class="alert alert-info mt-3">
                <i class="fa fa-file-pdf"></i> Lampiran RAB / Dokumen Pendukung:
                <a href="<?= base_url('assets/uploads/mr_region/pdf/' . $mr['lampiran_pdf']) ?>" target="_blank" class="font-weight-bold">
                    <?= html_escape($mr['lampiran_pdf']) ?>
                </a>
            </div>
        <?php endif; ?>

        <h6 class="font-weight-bold text-primary mt-4">Lampiran Foto Spesifikasi Item</h6>
        <div class="row">
            <?php $no = 1; foreach ($items as $item) : ?>
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-header py-1 px-2 small font-weight-bold">
                            <?= $no++ ?>. <?= html_escape($item['nama_item']) ?>
                        </div>
                        <div class="card-body text-center p-2">
                            <?php if (!empty($item['foto_item']) && file_exists(FCPATH . 'assets/uploads/mr_region/' . $item['foto_item'])) : ?>
                                <img src="<?= base_url('assets/uploads/mr_region/' . $item['foto_item']) ?>" alt="<?= html_escape($item['nama_item']) ?>" class="img-fluid" style="max-height:140px;object-fit:contain;">
                            <?php else : ?>
                                <span class="text-muted small">Tidak ada foto</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
