<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    public function lihatData()
    {
        // SELECT mahasiswa.*, prodi.nama_prodi FROM mahasiswa LEFT JOIN prodi ON mahasiswa.id_prodi = prodi.id prodi

        $this->db->order_by('npm', 'ASC');
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'mahasiswa.id_prodi = prodi.id_prodi', 'left');
        $query = $this->db->get();
        return $query->result();

        // return $this->db->get('mahasiswa')->result();
    }

    public function metodeRow($id)
    {
        // SELECT * FROM mahasiswa WHERE id_mahasiswa = 1
        // return $this->$db->where('id_mahasiswa', 1)->get('mahasiswa')->row();

        $query = $this->db->where('id_mahasiswa', $id);
        $query = $this->db->get('mahasiswa');
        return $query->row();
    }

    public function metodeResultArray()
    {
        $this->db->order_by('npm', 'ASC');
        return $this->db->get('mahasiswa')->result_array();
    }

    public function simpan($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function getById($id)
    {
        $query = $this->db->get_where('mahasiswa', ['id_mahasiswa' => $id]);
        return $query->row();
    }

    public function perbaharui($id, $data)
    {
        return $this->db->update('mahasiswa', $data, ['id_mahasiswa' => $id]);
    }

    public function hapus($id)
    {
        return $this->db->delete('mahasiswa', ['id_mahasiswa' => $id]);
    }

    public function get_all()
    {
        // ambil semua data mahasiswa beserta nama prodi-nya
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'prodi.id_prodi = mahasiswa.id_prodi', 'left');
        $query = $this->db->get();
        return $query->result();
    }
}
