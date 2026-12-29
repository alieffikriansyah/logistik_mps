<?= $this->session->flashdata('pesan'); ?>
<div class="card shadow-sm border-bottom-primary">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="h5 align-middle m-0 font-weight-bold text-primary">
                    Material Request ke Region
                </h4>
            </div>
            <div class="col-auto">
                <a href="<?= base_url('mr_region/add/' . $active_tab) ?>" class="btn btn-sm btn-primary btn-icon-split" id="btnTambahMrRegion">
                    <span class="icon"><i class="fa fa-plus"></i></span>
                    <span class="text">Tambah MR Region</span>
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        <!-- 3 Tab Kategori -->
        <ul class="nav nav-tabs mb-3" id="mrRegionTabs" role="tablist">
            <?php foreach ($kategori_labels as $slug => $label) : ?>
                <?php $is_active = ($active_tab === $slug); ?>
                <li class="nav-item">
                    <a class="nav-link <?= $is_active ? 'active font-weight-bold' : '' ?>"
                       id="tab-<?= $slug ?>"
                       data-toggle="tab"
                       href="#pane-<?= $slug ?>"
                       role="tab"
                       data-kategori="<?= $slug ?>">
                        <?= $label ?>
                        <span class="badge badge-primary ml-1"><?= count($lists[$slug]) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="tab-content" id="mrRegionTabContent">
            <?php foreach ($kategori_labels as $slug => $label) : ?>
                <?php $is_active = ($active_tab === $slug); ?>
                <div class="tab-pane fade <?= $is_active ? 'show active' : '' ?>" id="pane-<?= $slug ?>" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered w-100 mr-region-table">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode BOQ</th>
                                    <th>Judul Pengadaan</th>
                                    <th>Periode</th>
                                    <th class="text-center">Item</th>
                                    <th class="text-right">Total Harga (Rp)</th>
                                    <th>Status per Item</th>
                                    <th width="16%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($lists[$slug])) : ?>
                                    <?php $no = 1; foreach ($lists[$slug] as $row) : ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td><?= html_escape($row['kode_boq'] ?: '-') ?></td>
                                            <td><?= html_escape($row['judul']) ?></td>
                                            <td><?= html_escape($row['periode']) ?></td>
                                            <td class="text-center"><?= (int) $row['jumlah_item'] ?></td>
                                            <td class="text-right"><?= number_format((float) $row['total_harga'], 2, ',', '.') ?></td>
                                            <td>
                                                <?php if ((int) $row['jumlah_item'] === 0) : ?>
                                                    <span class="text-muted small">-</span>
                                                <?php else : ?>
                                                    <?php if ((int) $row['cnt_diajukan'] > 0) : ?>
                                                        <span class="badge badge-info mr-1">Diajukan: <?= (int) $row['cnt_diajukan'] ?></span>
                                                    <?php endif; ?>
                                                    <?php if ((int) $row['cnt_diterima'] > 0) : ?>
                                                        <span class="badge badge-primary mr-1">Diterima: <?= (int) $row['cnt_diterima'] ?></span>
                                                    <?php endif; ?>
                                                    <?php if ((int) $row['cnt_dikembalikan'] > 0) : ?>
                                                        <span class="badge badge-warning mr-1">Dikembalikan: <?= (int) $row['cnt_dikembalikan'] ?></span>
                                                    <?php endif; ?>
                                                    <?php if ((int) $row['cnt_selesai'] > 0) : ?>
                                                        <span class="badge badge-success">Selesai: <?= (int) $row['cnt_selesai'] ?></span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center text-nowrap">
                                                <a href="<?= base_url('mr_region/detail/' . $row['id_mr_region']) ?>" class="btn btn-info btn-circle btn-sm" title="Detail & Status Item">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('mr_region/print_mr/' . $row['id_mr_region']) ?>" target="_blank" class="btn btn-secondary btn-circle btn-sm" title="Cetak">
                                                    <i class="fa fa-print"></i>
                                                </a>
                                                <a href="<?= base_url('mr_region/edit/' . $row['id_mr_region']) ?>" class="btn btn-warning btn-circle btn-sm" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="<?= base_url('mr_region/delete/' . $row['id_mr_region']) ?>"
                                                   onclick="return confirm('Yakin ingin menghapus MR <?= html_escape($row['judul']) ?>?')"
                                                   class="btn btn-danger btn-circle btn-sm" title="Hapus">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            Belum ada data Material Request untuk kategori <strong><?= $label ?></strong>.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#mrRegionTabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        var kategori = $(e.target).data('kategori');
        $('#btnTambahMrRegion').attr('href', '<?= base_url('mr_region/add/') ?>' + kategori);
    });
});
</script>
