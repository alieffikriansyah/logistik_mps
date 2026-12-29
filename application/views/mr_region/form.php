<div class="card shadow-sm border-bottom-primary">
    <div class="card-header bg-white py-3">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="h5 align-middle m-0 font-weight-bold text-primary">
                    <?= $mode === 'edit' ? 'Edit Material Request Region' : 'Tambah Material Request Region' ?>
                </h4>
            </div>
            <div class="col-auto">
                <a href="<?= base_url('mr_region?tab=' . $mr['kategori']) ?>" class="btn btn-sm btn-secondary btn-icon-split">
                    <span class="icon"><i class="fa fa-arrow-left"></i></span>
                    <span class="text">Kembali</span>
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        <?= $this->session->flashdata('pesan'); ?>
        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
        <?= form_open_multipart($mode === 'edit' ? 'mr_region/edit/' . $mr['id_mr_region'] : 'mr_region/add/' . $mr['kategori']); ?>

        <!-- Informasi Umum -->
        <h6 class="font-weight-bold text-primary mb-3"><i class="fa fa-info-circle"></i> Informasi Dokumen</h6>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="kategori">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" id="kategori" class="custom-select" required>
                    <?php foreach ($kategori_labels as $slug => $label) : ?>
                        <option value="<?= $slug ?>" <?= set_select('kategori', $slug, $mr['kategori'] === $slug) ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label for="kode_boq">Kode BOQ</label>
                <input type="text" name="kode_boq" id="kode_boq" class="form-control" placeholder="Contoh: FC_CGK_2026_004" value="<?= set_value('kode_boq', $mr['kode_boq']) ?>">
            </div>
            <div class="form-group col-md-4">
                <label for="periode">Periode <span class="text-danger">*</span></label>
                <input type="text" name="periode" id="periode" class="form-control" placeholder="Desember 2026" value="<?= set_value('periode', $mr['periode']) ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="judul">Judul Pengadaan <span class="text-danger">*</span></label>
                <input type="text" name="judul" id="judul" class="form-control" placeholder="Contoh: Pengadaan Alat Tulis Kantor" value="<?= set_value('judul', $mr['judul']) ?>" required>
            </div>
            <div class="form-group col-md-6">
                <label for="lampiran_pdf">Lampiran RAB / Dokumen Pendukung (PDF, opsional)</label>
                <input type="file" name="lampiran_pdf" id="lampiran_pdf" class="form-control-file" accept=".pdf">
                <?php if (!empty($mr['lampiran_pdf'])) : ?>
                    <small class="d-block mt-1">
                        File saat ini: <a href="<?= base_url('assets/uploads/mr_region/pdf/' . $mr['lampiran_pdf']) ?>" target="_blank"><?= html_escape($mr['lampiran_pdf']) ?></a>
                    </small>
                <?php endif; ?>
            </div>
        </div>

        <hr>

        <!-- Daftar Item -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="font-weight-bold text-primary m-0"><i class="fa fa-list"></i> Daftar Item Material Request</h6>
            <button type="button" class="btn btn-sm btn-success" id="btnAddItemRow">
                <i class="fa fa-plus"></i> Tambah Baris Item
            </button>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" id="tblItems">
                <thead class="thead-light">
                    <tr>
                        <th width="3%" class="text-center">#</th>
                        <th width="22%">Nama Item</th>
                        <th width="8%">Volume</th>
                        <th width="9%">Satuan</th>
                        <th width="12%">Harga Satuan (Rp)</th>
                        <th width="11%" class="text-right">Jumlah (Rp)</th>
                        <th width="9%">Spesifikasi</th>
                        <th width="11%">Status Item</th>
                        <th width="11%">Foto Item</th>
                        <th width="4%"></th>
                    </tr>
                </thead>
                <tbody id="itemRows">
                    <?php
                    $rows_to_render = !empty($items) ? $items : [[
                        'nama_item' => '',
                        'volume' => 1,
                        'satuan' => 'Pcs',
                        'harga_satuan' => 0,
                        'spesifikasi' => 'Terlampir',
                        'status' => 'diajukan',
                        'foto_item' => '',
                    ]];
                    foreach ($rows_to_render as $idx => $item) :
                        $cur_status = !empty($item['status']) ? $item['status'] : 'diajukan';
                    ?>
                        <tr class="item-row">
                            <td class="text-center align-middle row-num"><?= $idx + 1 ?></td>
                            <td>
                                <select class="custom-select custom-select-sm mb-1 master-barang-select" style="width: 100%;">
                                    <option value="">-- Pilih dari Master Barang (opsional) --</option>
                                    <?php if (!empty($barang_master)) : ?>
                                        <?php foreach ($barang_master as $bm) : ?>
                                            <option value="<?= html_escape($bm['id_barang']) ?>"
                                                    data-nama="<?= html_escape($bm['nama_barang']) ?>"
                                                    data-satuan="<?= html_escape($bm['nama_satuan']) ?>">
                                                <?= html_escape($bm['id_barang'] . ' | ' . $bm['nama_barang']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <input type="text" name="item_nama[<?= $idx ?>]" class="form-control form-control-sm item-nama-input" value="<?= html_escape($item['nama_item']) ?>" placeholder="Atau ketik nama barang baru..." required>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="item_volume[<?= $idx ?>]" class="form-control form-control-sm item-vol" value="<?= $item['volume'] ?>" required>
                            </td>
                            <td>
                                <input type="text" name="item_satuan[<?= $idx ?>]" class="form-control form-control-sm item-satuan-input" value="<?= html_escape($item['satuan']) ?>" placeholder="Pcs/Box/Rim" required>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="item_harga[<?= $idx ?>]" class="form-control form-control-sm item-harga" value="<?= $item['harga_satuan'] ?>">
                            </td>
                            <td class="text-right align-middle font-weight-bold item-subtotal">0,00</td>
                            <td>
                                <input type="text" name="item_spesifikasi[<?= $idx ?>]" class="form-control form-control-sm" value="<?= html_escape($item['spesifikasi'] ?: 'Terlampir') ?>">
                            </td>
                            <td>
                                <select name="item_status[<?= $idx ?>]" class="custom-select custom-select-sm">
                                    <?php foreach ($status_labels as $s_val => $s_lbl) : ?>
                                        <option value="<?= $s_val ?>" <?= $cur_status === $s_val ? 'selected' : '' ?>><?= $s_lbl ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="hidden" name="item_foto_lama[<?= $idx ?>]" value="<?= html_escape($item['foto_item']) ?>">
                                <input type="file" name="item_foto[<?= $idx ?>]" class="form-control-file form-control-sm" accept="image/*">
                                <?php if (!empty($item['foto_item']) && file_exists(FCPATH . 'assets/uploads/mr_region/' . $item['foto_item'])) : ?>
                                    <img src="<?= base_url('assets/uploads/mr_region/' . $item['foto_item']) ?>" alt="foto" style="height:36px;margin-top:4px;border:1px solid #ddd;">
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-sm btn-danger btn-remove-row" title="Hapus Baris">&times;</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
            <a href="<?= base_url('mr_region?tab=' . $mr['kategori']) ?>" class="btn btn-secondary">Batal</a>
        </div>

        <?= form_close(); ?>
    </div>
</div>

<script>
$(document).ready(function() {
    var nextIndex = <?= count($rows_to_render) ?>;
    var statusOptions = <?php
        $opts = '';
        foreach ($status_labels as $s_val => $s_lbl) {
            $opts .= '<option value="' . $s_val . '">' . $s_lbl . '</option>';
        }
        echo json_encode($opts);
    ?>;
    var masterBarangOptions = <?php
        $bOpts = '<option value="">-- Pilih dari Master Barang (opsional) --</option>';
        if (!empty($barang_master)) {
            foreach ($barang_master as $bm) {
                $bOpts .= '<option value="' . html_escape($bm['id_barang']) . '" data-nama="' . html_escape($bm['nama_barang']) . '" data-satuan="' . html_escape($bm['nama_satuan']) . '">' . html_escape($bm['id_barang'] . ' | ' . $bm['nama_barang']) . '</option>';
            }
        }
        echo json_encode($bOpts);
    ?>;

    function initMasterBarangSelect(context) {
        if (!$.fn.select2) {
            return;
        }
        var $target = context ? $(context).find('.master-barang-select') : $('.master-barang-select');
        $target.each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                return;
            }
            $(this).select2({
                placeholder: '-- Cari / Pilih Master Barang --',
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function() {
                        return 'Barang tidak ditemukan';
                    }
                }
            });
        });
    }

    function formatRupiah(num) {
        return Number(num || 0).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function recalc() {
        $('#itemRows .item-row').each(function(i) {
            $(this).find('.row-num').text(i + 1);
            var vol = parseFloat($(this).find('.item-vol').val()) || 0;
            var harga = parseFloat($(this).find('.item-harga').val()) || 0;
            var sub = vol * harga;
            $(this).find('.item-subtotal').text(formatRupiah(sub));
        });
    }

    $('#btnAddItemRow').on('click', function() {
        var idx = nextIndex++;
        var html = '<tr class="item-row">' +
            '<td class="text-center align-middle row-num"></td>' +
            '<td><select class="custom-select custom-select-sm mb-1 master-barang-select" style="width: 100%;">' + masterBarangOptions + '</select><input type="text" name="item_nama[' + idx + ']" class="form-control form-control-sm item-nama-input mt-1" placeholder="Atau ketik nama barang baru..." required></td>' +
            '<td><input type="number" step="0.01" name="item_volume[' + idx + ']" class="form-control form-control-sm item-vol" value="1" required></td>' +
            '<td><input type="text" name="item_satuan[' + idx + ']" class="form-control form-control-sm item-satuan-input" value="Pcs" required></td>' +
            '<td><input type="number" step="0.01" name="item_harga[' + idx + ']" class="form-control form-control-sm item-harga" value="0"></td>' +
            '<td class="text-right align-middle font-weight-bold item-subtotal">0,00</td>' +
            '<td><input type="text" name="item_spesifikasi[' + idx + ']" class="form-control form-control-sm" value="Terlampir"></td>' +
            '<td><select name="item_status[' + idx + ']" class="custom-select custom-select-sm">' + statusOptions + '</select></td>' +
            '<td><input type="hidden" name="item_foto_lama[' + idx + ']" value=""><input type="file" name="item_foto[' + idx + ']" class="form-control-file form-control-sm" accept="image/*"></td>' +
            '<td class="text-center align-middle"><button type="button" class="btn btn-sm btn-danger btn-remove-row">&times;</button></td>' +
            '</tr>';
        var $newRow = $(html);
        $('#itemRows').append($newRow);
        initMasterBarangSelect($newRow);
        recalc();
    });

    $(document).on('click', '.btn-remove-row', function() {
        if ($('#itemRows .item-row').length > 1) {
            $(this).closest('tr').remove();
            recalc();
        }
    });

    $(document).on('change', '.master-barang-select', function() {
        var opt = $(this).find('option:selected');
        var nama = opt.data('nama');
        var satuan = opt.data('satuan');
        var row = $(this).closest('tr');
        if (nama) {
            row.find('.item-nama-input').val(nama);
        }
        if (satuan) {
            row.find('.item-satuan-input').val(satuan);
        }
    });

    $(document).on('input', '.item-vol, .item-harga', recalc);
    $(document).on('select2:open', '.master-barang-select', function() {
        var searchField = document.querySelector('.select2-container--open .select2-search__field');
        if (searchField) {
            searchField.placeholder = 'Ketik kode / nama barang...';
        }
    });
    recalc();
    initMasterBarangSelect();
    $(window).on('load', function() {
        initMasterBarangSelect();
    });
});
</script>
