<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mr_region extends CI_Controller
{
    private $kategori_labels = [
        'grease_majun' => 'Consumable Grease-Majun',
        'atk' => 'ATK',
        'spare_part' => 'Spare Part',
    ];

    private $status_labels = [
        'diajukan' => 'Diajukan',
        'diterima' => 'Diterima',
        'dikembalikan' => 'Dikembalikan',
        'selesai' => 'Selesai',
    ];

    public function __construct()
    {
        parent::__construct();
        cek_login();

        if (!is_admin()) {
            set_pesan('Akses ditolak! Halaman Material Request Region khusus Admin.', false);
            redirect('barang');
        }

        $this->load->model('Mr_region_model', 'mr_region');
        $this->load->model('Admin_model', 'admin');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $active_tab = $this->input->get('tab');
        if (!array_key_exists($active_tab, $this->kategori_labels)) {
            $active_tab = 'grease_majun';
        }

        $data['title'] = 'Material Request Region';
        $data['kategori_labels'] = $this->kategori_labels;
        $data['status_labels'] = $this->status_labels;
        $data['active_tab'] = $active_tab;
        $data['lists'] = [
            'grease_majun' => $this->mr_region->get_all('grease_majun'),
            'atk' => $this->mr_region->get_all('atk'),
            'spare_part' => $this->mr_region->get_all('spare_part'),
        ];

        $this->template->load('templates/dashboard', 'mr_region/data', $data);
    }

    public function add($kategori = 'grease_majun')
    {
        if (!array_key_exists($kategori, $this->kategori_labels)) {
            $kategori = 'grease_majun';
        }

        $this->_set_validation_rules();

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Tambah MR Region';
            $data['mode'] = 'add';
            $data['kategori_labels'] = $this->kategori_labels;
            $data['status_labels'] = $this->status_labels;
            $data['barang_master'] = $this->admin->getBarang();
            $data['mr'] = [
                'id_mr_region' => null,
                'kategori' => $kategori,
                'kode_boq' => '',
                'judul' => '',
                'periode' => date('F Y'),
                'lampiran_pdf' => null,
            ];
            $data['items'] = [];

            $this->template->load('templates/dashboard', 'mr_region/form', $data);
        } else {
            $header = $this->_collect_header_post();
            $header['created_by'] = $this->session->userdata('login_session')['user'];

            $lampiran = $this->_upload_pdf();
            if ($lampiran !== null) {
                $header['lampiran_pdf'] = $lampiran;
            }

            $id_mr = $this->mr_region->insert_header($header);
            if ($id_mr) {
                $items = $this->_collect_items_post($id_mr);
                $this->mr_region->replace_items($id_mr, $items);
                set_pesan('Data Material Request Region berhasil disimpan.');
                redirect('mr_region?tab=' . $header['kategori']);
            } else {
                set_pesan('Gagal menyimpan data Material Request Region.', false);
                redirect('mr_region/add/' . $kategori);
            }
        }
    }

    public function edit($id)
    {
        $id = (int) $id;
        $mr = $this->mr_region->get_by_id($id);
        if (!$mr) {
            set_pesan('Data Material Request Region tidak ditemukan.', false);
            redirect('mr_region');
        }

        $this->_set_validation_rules();

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Edit MR Region';
            $data['mode'] = 'edit';
            $data['kategori_labels'] = $this->kategori_labels;
            $data['status_labels'] = $this->status_labels;
            $data['barang_master'] = $this->admin->getBarang();
            $data['mr'] = $mr;
            $data['items'] = $this->mr_region->get_items($id);

            $this->template->load('templates/dashboard', 'mr_region/form', $data);
        } else {
            $header = $this->_collect_header_post();

            $lampiran = $this->_upload_pdf();
            if ($lampiran !== null) {
                if (!empty($mr['lampiran_pdf'])) {
                    $old_pdf = FCPATH . 'assets/uploads/mr_region/pdf/' . $mr['lampiran_pdf'];
                    if (file_exists($old_pdf)) {
                        unlink($old_pdf);
                    }
                }
                $header['lampiran_pdf'] = $lampiran;
            }

            $this->mr_region->update_header($id, $header);
            $items = $this->_collect_items_post($id);
            $this->mr_region->replace_items($id, $items);

            set_pesan('Data Material Request Region berhasil diperbarui.');
            redirect('mr_region?tab=' . $header['kategori']);
        }
    }

    public function detail($id)
    {
        $id = (int) $id;
        $mr = $this->mr_region->get_by_id($id);
        if (!$mr) {
            set_pesan('Data Material Request Region tidak ditemukan.', false);
            redirect('mr_region');
        }

        $items = $this->mr_region->get_items($id);
        $data['title'] = 'Detail MR Region';
        $data['kategori_labels'] = $this->kategori_labels;
        $data['status_labels'] = $this->status_labels;
        $data['mr'] = $mr;
        $data['items'] = $items;
        $data['total_harga'] = $this->mr_region->calculate_total($items);

        $this->template->load('templates/dashboard', 'mr_region/detail', $data);
    }

    public function update_item_status($id_mr_region, $id_item)
    {
        $id_mr_region = (int) $id_mr_region;
        $id_item = (int) $id_item;
        $status = $this->input->post('status', true);

        if (array_key_exists($status, $this->status_labels)) {
            $this->mr_region->update_item_status($id_item, $status);
            set_pesan('Status item berhasil diperbarui.');
        } else {
            set_pesan('Status tidak valid.', false);
        }

        redirect('mr_region/detail/' . $id_mr_region);
    }

    public function print_mr($id)
    {
        $id = (int) $id;
        $mr = $this->mr_region->get_by_id($id);
        if (!$mr) {
            set_pesan('Data Material Request Region tidak ditemukan.', false);
            redirect('mr_region');
        }

        $items = $this->mr_region->get_items($id);
        $data['kategori_labels'] = $this->kategori_labels;
        $data['status_labels'] = $this->status_labels;
        $data['mr'] = $mr;
        $data['items'] = $items;
        $data['total_harga'] = $this->mr_region->calculate_total($items);

        $this->load->view('mr_region/print_mr', $data);
    }

    public function delete($id)
    {
        $id = (int) $id;
        $mr = $this->mr_region->get_by_id($id);
        if (!$mr) {
            set_pesan('Data Material Request Region tidak ditemukan.', false);
            redirect('mr_region');
        }

        $items = $this->mr_region->get_items($id);
        foreach ($items as $item) {
            if (!empty($item['foto_item'])) {
                $path = FCPATH . 'assets/uploads/mr_region/' . $item['foto_item'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }

        if (!empty($mr['lampiran_pdf'])) {
            $pdf_path = FCPATH . 'assets/uploads/mr_region/pdf/' . $mr['lampiran_pdf'];
            if (file_exists($pdf_path)) {
                unlink($pdf_path);
            }
        }

        $this->mr_region->delete_header($id);
        set_pesan('Data Material Request Region berhasil dihapus.');
        redirect('mr_region?tab=' . $mr['kategori']);
    }

    private function _set_validation_rules()
    {
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|in_list[grease_majun,atk,spare_part]');
        $this->form_validation->set_rules('judul', 'Judul Pengadaan', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('periode', 'Periode', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kode_boq', 'Kode BOQ', 'trim|max_length[50]');
    }

    private function _collect_header_post()
    {
        return [
            'kategori' => $this->input->post('kategori', true),
            'kode_boq' => $this->input->post('kode_boq', true),
            'judul' => $this->input->post('judul', true),
            'periode' => $this->input->post('periode', true),
        ];
    }

    private function _collect_items_post($id_mr_region)
    {
        $names = $this->input->post('item_nama', true);
        $volumes = $this->input->post('item_volume', true);
        $satuans = $this->input->post('item_satuan', true);
        $hargas = $this->input->post('item_harga', true);
        $spesifikasi = $this->input->post('item_spesifikasi', true);
        $statuses = $this->input->post('item_status', true);
        $existing_fotos = $this->input->post('item_foto_lama', true);

        $upload_dir = FCPATH . 'assets/uploads/mr_region/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $items = [];
        $urutan = 1;

        if (is_array($names)) {
            foreach ($names as $idx => $nama) {
                $nama = trim($nama);
                if ($nama === '') {
                    continue;
                }

                $foto = isset($existing_fotos[$idx]) ? $existing_fotos[$idx] : null;
                $uploaded = $this->_upload_item_photo($idx, $upload_dir);
                if ($uploaded !== null) {
                    if (!empty($foto) && file_exists($upload_dir . $foto)) {
                        unlink($upload_dir . $foto);
                    }
                    $foto = $uploaded;
                }

                $item_status = isset($statuses[$idx]) ? $statuses[$idx] : 'diajukan';
                if (!array_key_exists($item_status, $this->status_labels)) {
                    $item_status = 'diajukan';
                }

                $items[] = [
                    'id_mr_region' => $id_mr_region,
                    'urutan' => $urutan++,
                    'nama_item' => $nama,
                    'volume' => isset($volumes[$idx]) ? (float) $volumes[$idx] : 0,
                    'satuan' => isset($satuans[$idx]) ? trim($satuans[$idx]) : '',
                    'harga_satuan' => isset($hargas[$idx]) ? (float) $hargas[$idx] : 0,
                    'spesifikasi' => (isset($spesifikasi[$idx]) && trim($spesifikasi[$idx]) !== '') ? trim($spesifikasi[$idx]) : 'Terlampir',
                    'foto_item' => $foto ?: null,
                    'status' => $item_status,
                ];
            }
        }

        return $items;
    }

    private function _upload_item_photo($idx, $upload_dir)
    {
        if (empty($_FILES['item_foto']['name'][$idx])) {
            return null;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $original = $_FILES['item_foto']['name'][$idx];
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            return null;
        }

        if ($_FILES['item_foto']['error'][$idx] !== UPLOAD_ERR_OK) {
            return null;
        }

        $safe_name = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($original, PATHINFO_FILENAME));
        $filename = 'mr_item_' . date('Ymd_His') . '_' . $idx . '_' . substr($safe_name, 0, 30) . '.' . $ext;
        $target = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['item_foto']['tmp_name'][$idx], $target)) {
            return $filename;
        }
        return null;
    }

    private function _upload_pdf()
    {
        if (empty($_FILES['lampiran_pdf']['name'])) {
            return null;
        }

        $upload_dir = FCPATH . 'assets/uploads/mr_region/pdf/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $config = [
            'upload_path' => $upload_dir,
            'allowed_types' => 'pdf',
            'max_size' => 10240,
            'file_name' => 'mr_lampiran_' . date('Ymd_His') . '_' . rand(100, 999),
            'overwrite' => false,
        ];

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('lampiran_pdf')) {
            return $this->upload->data('file_name');
        }
        return null;
    }
}
