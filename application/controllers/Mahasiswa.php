<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('Prodi_model');
    }

    public function index()
    {
        $this->load->model('Mahasiswa_model');
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatData();
        // echo json_encode($data);
        $this->load->view('mahasiswa/mahasiswa_view', $data);
    }

    public function mhs_row($id)
    {
        $data['row'] = $this->Mahasiswa_model->metodeRow($id);
        // echo json_encode($data);
        $this->load->view('mahasiswa/row_view', $data);
    }

    public function mhs_result_array()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->metodeResultArray();
        // echo json_encode($data);
        $this->load->view('mahasiswa/resultarray_view', $data);
    }

    public function tambah()
    {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('mahasiswa/mahasiswa_tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'npm' => $this->input->post('npm'),
            'nama_mhs' => $this->input->post('nama_mhs'),
            'id_prodi' => $this->input->post('id_prodi')
        ];
        $this->Mahasiswa_model->simpan($data);
        redirect('mahasiswa');
    }

    public function edit($id)
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->getById($id);
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('mahasiswa/mahasiswa_edit', $data);
    }

    public function perbaharui($id)
    {
        $data = [
            'npm' => $this->input->post('npm'),
            'nama_mhs' => $this->input->post('nama_mhs'),
            'id_prodi' => $this->input->post('id_prodi')
        ];

        $this->Mahasiswa_model->perbaharui($id, $data);
        redirect('mahasiswa');
    }

    public function hapus($id)
    {
        $this->Mahasiswa_model->hapus($id);
        redirect('mahasiswa');
    }

    public function cetak()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatData();
        $this->load->view('mahasiswa/mahasiswa_cetak', $data);
    }

    public function export_pdf()
    {
        // Load library PDF
        $this->load->library('pdf');

        // Ambil data dari model (gunakan fungsi yang sama dengan halaman utama)
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatData();

        // Buat tampilan HTML dari view yang sama juga
        $html = $this->load->view('mahasiswa/mahasiswa_cetak', $data, TRUE);

        // Generate PDF
        $this->pdf->generate($html, 'Daftar_Mahasiswa.pdf', 'A4', 'portrait');
    }
}
