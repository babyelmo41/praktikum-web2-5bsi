<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prodi_model extends CI_Model
{
    public function getAll()
    {
        $this->db->order_by('kode_prodi', 'ASC');
        return $this->db->get('prodi')->result();
    }

    public function getById($id)
    {
        return $this->db->get_where('prodi', ['id_prodi' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('prodi', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('prodi', $data, ['id_prodi' => $id]);
    }

    public function delete($id)
    {
        return $this->db->delete('prodi', ['id_prodi' => $id]);
    }

    public function lihatData()
    {
        $query = $this->db->get('prodi');
        return $query->result();
    }
}
