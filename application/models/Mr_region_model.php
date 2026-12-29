<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mr_region_model extends CI_Model
{
    public function get_all($kategori = null)
    {
        $this->db->select(
            "m.*, u.nama as created_by_name,
            COUNT(i.id_item) as jumlah_item,
            COALESCE(SUM(i.volume * i.harga_satuan), 0) as total_harga,
            SUM(CASE WHEN i.status = 'diajukan' THEN 1 ELSE 0 END) as cnt_diajukan,
            SUM(CASE WHEN i.status = 'diterima' THEN 1 ELSE 0 END) as cnt_diterima,
            SUM(CASE WHEN i.status = 'dikembalikan' THEN 1 ELSE 0 END) as cnt_dikembalikan,
            SUM(CASE WHEN i.status = 'selesai' THEN 1 ELSE 0 END) as cnt_selesai",
            false
        );
        $this->db->from('mr_region m');
        $this->db->join('user u', 'u.id_user = m.created_by', 'left');
        $this->db->join('mr_region_item i', 'i.id_mr_region = m.id_mr_region', 'left');
        if ($kategori !== null) {
            $this->db->where('m.kategori', $kategori);
        }
        $this->db->group_by('m.id_mr_region');
        $this->db->order_by('m.created_at', 'DESC');
        $this->db->order_by('m.id_mr_region', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        $this->db->select('m.*, u.nama as created_by_name');
        $this->db->from('mr_region m');
        $this->db->join('user u', 'u.id_user = m.created_by', 'left');
        $this->db->where('m.id_mr_region', $id);
        return $this->db->get()->row_array();
    }

    public function get_items($id_mr_region)
    {
        $this->db->from('mr_region_item');
        $this->db->where('id_mr_region', $id_mr_region);
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('id_item', 'ASC');
        return $this->db->get()->result_array();
    }

    public function insert_header($data)
    {
        $this->db->insert('mr_region', $data);
        return $this->db->insert_id();
    }

    public function update_header($id, $data)
    {
        $this->db->where('id_mr_region', $id);
        return $this->db->update('mr_region', $data);
    }

    public function delete_header($id)
    {
        $this->db->where('id_mr_region', $id);
        return $this->db->delete('mr_region');
    }

    public function replace_items($id_mr_region, $items)
    {
        $this->db->where('id_mr_region', $id_mr_region);
        $this->db->delete('mr_region_item');

        if (!empty($items)) {
            return $this->db->insert_batch('mr_region_item', $items);
        }
        return true;
    }

    public function update_item_status($id_item, $status)
    {
        $this->db->where('id_item', (int) $id_item);
        return $this->db->update('mr_region_item', ['status' => $status]);
    }

    public function calculate_total($items)
    {
        $total = 0;
        foreach ($items as $item) {
            $total += ((float) $item['volume']) * ((float) $item['harga_satuan']);
        }
        return $total;
    }
}
