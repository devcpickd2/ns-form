<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    { 
        parent::__construct();

        $this->load->model('auth_model');
        $this->load->model('produksi_model');
        $this->load->model('kontaminasi_model');
        $this->load->model('suhu_model');
        $this->load->model('pegawai_model');
        $this->load->model('tonase_model');
        $this->load->model('ketidaksesuaian_model');

        if (!$this->auth_model->current_user()) {
            redirect('login');
        } 
    }

    public function index()
    {
        $pegawai = $this->auth_model->current_user();

        $start = $this->input->get('start') ?: date('Y-m-d');
        $end   = $this->input->get('end')   ?: date('Y-m-d');
        if ($end < $start) { $end = $start; }

        $hari  = [1=>'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
        $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

// Slide suhu: satu slide per tanggal (maks 62 hari)
        $suhu_slides = [];
        $d = new DateTime($start);
        $last = new DateTime($end);
        $limit = 62;
        while ($d <= $last && $limit-- > 0) {
            $s = $this->suhu_model->get_suhu_by_date($d->format('Y-m-d'));
            $suhu_slides[] = [
                'judul'         => $hari[(int)$d->format('N')] . ', ' . $d->format('d') . ' ' . $bulan[(int)$d->format('n')] . ' ' . $d->format('Y'),
                'labels'        => $s['labels'],
                'suhu_produksi' => $s['suhu_produksi'],
                'suhu_gudang'   => $s['suhu_gudang'],
                'suhu_packing'  => $s['suhu_packing'],
                'rh_produksi'   => $s['rh_produksi'],
                'rh_gudang'     => $s['rh_gudang'],
                'rh_packing'    => $s['rh_packing'],
            ];
            $d->modify('+1 day');
        }

// Slide kontaminasi: satu slide per bulan (maks 12 bulan)
        $kontam_slides = [];
        $m    = new DateTime(date('Y-m-01', strtotime($start)));
        $mEnd = new DateTime(date('Y-m-01', strtotime($end)));
        $limit = 12;
        while ($m <= $mEnd && $limit-- > 0) {
            $rows  = $this->kontaminasi_model->get_temuan_per_hari((int)$m->format('n'), (int)$m->format('Y'));
            $total = 0;
            foreach ($rows as $r) { $total += (int) $r['jumlah_temuan']; }
            $kontam_slides[] = [
                'judul' => $bulan[(int)$m->format('n')] . ' ' . $m->format('Y'),
                'hari'  => (int) $m->format('t'),
                'rows'  => $rows,
                'total' => $total,
            ];
            $m->modify('+1 month');
        }

        $produksi_input = $this->session->userdata('produksi_input');
        $type_user = $this->session->userdata('tipe_user');

        $show_modal = (
            $type_user != 9 &&
            empty($produksi_input) &&
            can_access('can access pop up login')
        );

        // Tonase: satu set data per tahun dalam periode (maks 10 tahun)
        $tonase = [];
        $y1 = (int) date('Y', strtotime($start));
        $y2 = min((int) date('Y', strtotime($end)), $y1 + 9);
        for ($y = $y1; $y <= $y2; $y++) {
            foreach ($this->tonase_model->get_per_bulan($y) as $row) {
                $row['tahun'] = $y;
                $tonase[] = $row;
            }
        }

// Slide suhu (Grafana): satu slide per hari
        $tz  = new DateTimeZone('Asia/Jakarta');
        $utc = new DateTimeZone('UTC');
        $grafana_base = 'http://10.26.9.33:3000/d-solo/ad2wjkz/new-seasoning?orgId=1&timezone=utc&panelId=1&theme=light&refresh=30s';
        $suhu_days = [];
        $d = new DateTime($start, $tz);
        $last = new DateTime($end, $tz);
        $limit = 62;
        while ($d <= $last && $limit-- > 0) {
            $ymd  = $d->format('Y-m-d');
            $from = (new DateTime($ymd . ' 00:00:00', $utc))->getTimestamp() * 1000;
            $to   = (new DateTime($ymd . ' 23:59:59', $utc))->getTimestamp() * 1000;
            $suhu_days[] = [
                'tanggal' => $ymd,
                'judul'   => $hari[(int)$d->format('N')] . ', ' . $d->format('d') . ' ' . $bulan[(int)$d->format('n')] . ' ' . $d->format('Y'),
                'url'     => $grafana_base . "&from={$from}&to={$to}",
            ];
            $d->modify('+1 day');
        }

        // Slide ketidaksesuaian: satu slide per bulan (maks 12 bulan)
        $ket_slides = [];
        $m    = new DateTime(date('Y-m-01', strtotime($start)));
        $mEnd = new DateTime(date('Y-m-01', strtotime($end)));
        $limit = 12;
        while ($m <= $mEnd && $limit-- > 0) {
            $rows  = $this->ketidaksesuaian_model->get_distribusi($m->format('Y-m-01'), $m->format('Y-m-t'));
            $total = 0;
            foreach ($rows as $r) { $total += (int) $r['jumlah']; }
            $ket_slides[] = [
                'judul' => $bulan[(int)$m->format('n')] . ' ' . $m->format('Y'),
                'rows'  => $rows,
                'total' => $total,
            ];
            $m->modify('+1 month');
        }

        $data = [
            'nama_pegawai'        => $pegawai ? $pegawai->nama : "Tamu",
            'latest_today'        => $this->produksi_model->get_latest_today(),
            'count_batch'         => $this->produksi_model->count_today_same_product(),
            'temuan'              => $this->kontaminasi_model->get_latest_temuan_bulan_ini(),
            'start'               => $start,
            'end'                 => $end,
            'tonase'              => $tonase,
            'ketidaksesuaian'     => $this->ketidaksesuaian_model->get_distribusi($start, $end),
            'suhu_slides'         => $suhu_slides,
            'kontam_slides'       => $kontam_slides,
            'show_modal'          => $show_modal,
            'suhu_days'           => $suhu_days,
            'ket_slides'          => $ket_slides,
            'active_nav'          => 'home',
        ];

        $this->load->view('partials/head', $data);
        $this->load->view('home/home', $data);
        $this->load->view('partials/footer');
    }

    // set pop up awal login
    public function set_produksi_data()
    {
        $tanggal = $this->input->post('tanggal');
        $shift   = $this->input->post('shift');

        if ($tanggal && $shift) {
            $this->session->set_userdata('produksi_input', [
                'tanggal' => $tanggal,
                'shift'   => $shift
            ]);

            $this->session->set_flashdata('success_msg', 'Tanggal produksi dan shift berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error_msg', 'Tanggal produksi dan shift wajib diisi.');
        }

        redirect('home');
    }

    public function get_suhu_by_date()
    {
        $tanggal = $this->input->post('tanggal');
        $data    = $this->suhu_model->get_suhu_by_date($tanggal);

        // 🔥 Pastikan hasil JSON aman
        if (empty($data)) {
            $data = [
                'labels'        => [],
                'suhu_produksi' => [],
                'suhu_gudang'   => [],
                'rh_produksi'   => [],
                'rh_gudang'     => [],
                'suhu_packing'  => [],
                'rh_packing'    => []
            ];
        }

        echo json_encode($data);
    } 
}
