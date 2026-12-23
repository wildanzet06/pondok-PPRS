<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Userlog extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in()) {
            redirect('auth');
        }
        if (!$this->ion_auth->is_admin()) {
            show_error('Hanya Administrator yang diberi hak untuk mengakses halaman ini, <a href="' . base_url('dashboard') . '">Kembali ke menu awal</a>', 403, 'Akses Terlarang');
        }
        $this->load->model('Dashboard_model', 'dashboard');
        $this->load->model('Log_model', 'logging');
    }

    public function index()
    {
        $user = $this->ion_auth->user()->row();
        $data = [
            'user'       => $user,
            'judul'      => 'User Management',
            'subjudul'   => 'Log Aktivitas',
            'profile'    => $this->dashboard->getProfileAdmin($user->id),
            'setting'    => $this->dashboard->getSetting(),
            'tp'         => $this->dashboard->getTahun(),
            'tp_active'  => $this->dashboard->getTahunActive(),
            'smt'        => $this->dashboard->getSemester(),
            'smt_active' => $this->dashboard->getSemesterActive(),
        ];

        $this->load->view('_templates/dashboard/_header.php', $data);
        $this->load->view('users/log/data', $data);
        $this->load->view('_templates/dashboard/_footer.php');
    }

    public function getlog()
    {
        if (!$this->ion_auth->is_admin()) {
            $this->output->set_status_header(403);
            return $this->output_json(['status' => false, 'message' => 'Akses ditolak']);
        }
        $limit = (int) $this->input->get('limit');
        if ($limit <= 0 || $limit > 500) {
            $limit = 100;
        }
        $this->output_json($this->logging->loadAktifitas($limit));
    }

    public function hapus()
    {
        if (!$this->ion_auth->is_admin()) {
            $this->output->set_status_header(403);
            return $this->output_json(['status' => false, 'message' => 'Akses ditolak']);
        }
        $this->db->trans_start();
        $ok = $this->db->empty_table('log');
        $this->db->trans_complete();

        if ($ok && $this->db->trans_status()) {
            $this->output_json(['status' => true, 'message' => 'Semua log aktivitas berhasil dihapus.']);
        } else {
            $this->output_json(['status' => false, 'message' => 'Gagal menghapus log aktivitas.']);
        }
    }

    private function output_json($data)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
