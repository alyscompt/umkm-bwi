<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{ 
    protected $table = '27_11_umkm_data_blok_2'; // Ganti dengan nama tabel yang sesuai

    public function __construct()
    {
        parent::__construct();        
    }

    /**
     * Get all data for DataTables with filters
     */

    public function get_all_data($filters = array(), $start = 0, $length = 10, $order_column = 'id', $order_dir = 'ASC', $search = '')
    {
        try {
            // Build query for counting total records (without filters and search)
            $this->db->from($this->table . ' u');
            $this->db->join('27_11_umkm_data_blok_1 d', 'u.id_data_badan_usaha = d.id_data_badan_usaha', 'left');
            $total_all = $this->db->count_all_results();

            // Build query for counting filtered records
            $this->db->from($this->table . ' u');
            $this->db->join('27_11_umkm_data_blok_1 d', 'u.id_data_badan_usaha = d.id_data_badan_usaha', 'left');

            // Apply filters
            if (!empty($filters['kategori'])) {
                $this->db->where('u.kategori', $filters['kategori']);
            }
            if (!empty($filters['skala_usaha'])) {
                $this->db->where('u.skala_usaha', $filters['skala_usaha']);
            }
            if (!empty($filters['status_badan_usaha'])) {
                $this->db->where('u.status_badan_usaha', $filters['status_badan_usaha']);
            }
            if (!empty($filters['nama_lengkap_perusahaan'])) {
                $this->db->group_start();
                $this->db->like('d.nama_lengkap_perusahaan', $filters['nama_lengkap_perusahaan']);
                $this->db->or_like('d.nama_badan_usaha', $filters['nama_lengkap_perusahaan']);
                $this->db->group_end();
            }
            if (!empty($filters['tanggal_start'])) {
                $this->db->where('u.tanggal_beroperasi >=', $filters['tanggal_start']);
            }
            if (!empty($filters['tanggal_end'])) {
                $this->db->where('u.tanggal_beroperasi <=', $filters['tanggal_end']);
            }

            // Apply search
            if (!empty($search)) {
                $this->db->group_start();
                $this->db->like('u.nib', $search);
                $this->db->or_like('u.npwp_usaha', $search);
                $this->db->or_like('u.kegiatan_utama', $search);
                $this->db->or_like('u.produk_utama', $search);
                $this->db->or_like('d.nama_lengkap_perusahaan', $search);
                $this->db->group_end();
            }

            $total_filtered = $this->db->count_all_results();

            // Now get the actual data with all columns
            $this->db->select('u.*, d.nama_lengkap_perusahaan as nama_badan_usaha');
            $this->db->from($this->table . ' u');
            $this->db->join('27_11_umkm_data_blok_1 d', 'u.id_data_badan_usaha = d.id_data_badan_usaha', 'left');

            // Apply filters again for data query
            if (!empty($filters['kategori'])) {
                $this->db->where('u.kategori', $filters['kategori']);
            }
            if (!empty($filters['skala_usaha'])) {
                $this->db->where('u.skala_usaha', $filters['skala_usaha']);
            }
            if (!empty($filters['status_badan_usaha'])) {
                $this->db->where('u.status_badan_usaha', $filters['status_badan_usaha']);
            }
            if (!empty($filters['tanggal_start'])) {
                $this->db->where('u.tanggal_beroperasi >=', $filters['tanggal_start']);
            }
            if (!empty($filters['tanggal_end'])) {
                $this->db->where('u.tanggal_beroperasi <=', $filters['tanggal_end']);
            }

            // Apply search again for data query
            if (!empty($search)) {
                $this->db->group_start();
                $this->db->like('u.nib', $search);
                $this->db->or_like('u.npwp_usaha', $search);
                $this->db->or_like('u.kegiatan_utama', $search);
                $this->db->or_like('u.produk_utama', $search);
                $this->db->or_like('d.nama_lengkap_perusahaan', $search);
                $this->db->group_end();
            }

            // Apply ordering
            $this->db->order_by($order_column, $order_dir);

            // Apply limit
            if ($length > 0) {
                $this->db->limit($length, $start);
            }

            $query = $this->db->get();
            
            return array(
                'data' => $query->result(),
                'total' => (int)$total_filtered,
                'total_all' => (int)$total_all
            );
        } catch (Exception $e) {
            log_message('error', 'Error in get_all_data: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return array(
                'data' => array(),
                'total' => 0,
                'total_all' => 0,
                'error' => $e->getMessage()
            );
        }
    }
    public function get_all_datadd($filters = array(), $start = 0, $length = 10, $order_column = 'id', $order_dir = 'ASC', $search = '')
{
    // ============================
    // Query 1: Hitung total record
    // ============================
    $this->db->select('u.id');
    $this->db->from($this->table . ' u');
    $this->db->join('27_11_umkm_data_blok_1 d', 'u.id_data_badan_usaha = d.id_data_badan_usaha', 'left');

    // Filters
    if (!empty($filters['kategori'])) {
        $this->db->where('u.kategori', $filters['kategori']);
    }
    if (!empty($filters['skala_usaha'])) {
        $this->db->where('u.skala_usaha', $filters['skala_usaha']);
    }
    if (!empty($filters['status_badan_usaha'])) {
        $this->db->where('u.status_badan_usaha', $filters['status_badan_usaha']);
    }
    if (!empty($filters['tanggal_start'])) {
        $this->db->where('u.tanggal_beroperasi >=', $filters['tanggal_start']);
    }
    if (!empty($filters['tanggal_end'])) {
        $this->db->where('u.tanggal_beroperasi <=', $filters['tanggal_end']);
    }

    // Search
    if (!empty($search)) {
        $this->db->group_start();
        $this->db->like('u.nib', $search);
        $this->db->or_like('u.npwp_usaha', $search);
        $this->db->or_like('u.kegiatan_utama', $search);
        $this->db->or_like('u.produk_utama', $search);
        $this->db->or_like('d.nama_badan_usaha', $search);
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results(); // <-- reset builder otomatis



    // ============================
    // Query 2: Ambil data actual
    // ============================
    $this->db->select('u.*, d.nama_lengkap_perusahaan as nama_badan_usaha');
    $this->db->from($this->table . ' u');
    $this->db->join('27_11_umkm_data_blok_1 d', 'u.id_data_badan_usaha = d.id_data_badan_usaha', 'left');

    // Filters (ulang)
    if (!empty($filters['kategori'])) {
        $this->db->where('u.kategori', $filters['kategori']);
    }
    if (!empty($filters['skala_usaha'])) {
        $this->db->where('u.skala_usaha', $filters['skala_usaha']);
    }
    if (!empty($filters['status_badan_usaha'])) {
        $this->db->where('u.status_badan_usaha', $filters['status_badan_usaha']);
    }
    if (!empty($filters['tanggal_start'])) {
        $this->db->where('u.tanggal_beroperasi >=', $filters['tanggal_start']);
    }
    if (!empty($filters['tanggal_end'])) {
        $this->db->where('u.tanggal_beroperasi <=', $filters['tanggal_end']);
    }

    // Search (ulang)
    if (!empty($search)) {
        $this->db->group_start();
        $this->db->like('u.nib', $search);
        $this->db->or_like('u.npwp_usaha', $search);
        $this->db->or_like('u.kegiatan_utama', $search);
        $this->db->or_like('u.produk_utama', $search);
        $this->db->or_like('d.nama_badan_usaha', $search);
        $this->db->group_end();
    }

    $this->db->order_by($order_column, $order_dir);

    if ($length > 0) {
        $this->db->limit($length, $start);
    }

    $query = $this->db->get();

    return array(
        'data'  => $query->result(),
        'total' => $total_records
    );
}

      public function get_locations_data()
    {
        $this->db->select('u.id, u.nib, d.nama_lengkap_perusahaan as nama_badan_usaha, d.alamat_usaha as alamat, u.kategori, u.skala_usaha, u.modal_usaha');
        $this->db->from($this->table . ' u');
        $this->db->join('27_11_umkm_data_blok_1 d', 'u.id_data_badan_usaha = d.id_data_badan_usaha', 'left');
        $this->db->where('d.alamat_usaha IS NOT NULL');
        $this->db->where('d.alamat_usaha !=', '');
        $this->db->order_by('u.id', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }
     public function get_statisticss()
    {
        $stats = array();

        // Total UMKM
        $stats['total'] = $this->db->count_all($this->table);

        // Average modal usaha
        $this->db->select_avg('modal_usaha', 'avg_modal');
        $this->db->from($this->table);
        $this->db->where('modal_usaha IS NOT NULL');
        $this->db->where('modal_usaha >', 0);
        $query = $this->db->get();
        $result = $query->row();
        $stats['avg_modal'] = $result ? round($result->avg_modal, 2) : 0;

        // Total modal
        $this->db->select_sum('modal_usaha', 'total_modal');
        $this->db->from($this->table);
        $this->db->where('modal_usaha IS NOT NULL');
        $query = $this->db->get();
        $result = $query->row();
        $stats['total_modal'] = $result ? $result->total_modal : 0;

        // Count by skala
        $this->db->select('skala_usaha, COUNT(*) as total');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        $stats['by_skala'] = $query->result();

        // Count by mikro
        $this->db->select('skala_usaha, COUNT(*) as total_jumlah_mikro');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->where('skala_usaha','mikro');
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        $result = $query->row();
        $stats['by_mikro'] = $result ? round($result->total_jumlah_mikro, 2) : 0;

        return $stats;
    }

    /**
     * Get count by skala usaha for bar chart
     */
    public function get_count_by_skala()
    {
        $this->db->select('skala_usaha, COUNT(*) as total');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->where('skala_usaha !=', '');
        $this->db->group_by('skala_usaha');
        $this->db->order_by('total', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

     public function get_count_by_kategori()
    {
       $this->db->select("IFNULL(kategori, '-') AS kategori, COUNT(*) AS total", false);
        $this->db->from($this->table);
        $this->db->where('kategori IS NOT NULL');
        $this->db->where('kategori !=', '');
        $this->db->group_by('kategori');
        $this->db->order_by('total', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get count by status badan usaha for bar chart
     */
    public function get_count_by_status()
    {
        $this->db->select('status_badan_usaha, COUNT(*) as total');
        $this->db->from($this->table);
        $this->db->where('status_badan_usaha IS NOT NULL');
        $this->db->where('status_badan_usaha !=', '');
        $this->db->group_by('status_badan_usaha');
        $this->db->order_by('total', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get count by jenis kelamin for pie chart
     * Counts distinct id_data_badan_usaha to match the data shown in datatables
     */
    public function get_count_by_jenis_kelamin()
    {
        // Try with inner join first
        $this->db->select("b3.jenis_kelamin, COUNT(DISTINCT u.id_data_badan_usaha) AS total", false);
        $this->db->from($this->table . ' u');
        $this->db->join('27_11_umkm_data_blok_3 b3', 'u.id_data_badan_usaha = b3.id_data_badan_usaha', 'inner');
        $this->db->where('b3.jenis_kelamin IS NOT NULL');
        $this->db->where('b3.jenis_kelamin !=', '');
        $this->db->where("TRIM(b3.jenis_kelamin) != ''", null, false);
        $this->db->group_by('b3.jenis_kelamin');
        $this->db->order_by('total', 'DESC');
        $query = $this->db->get();
        
        // Log query for debugging
        log_message('debug', 'Jenis Kelamin Query: ' . $this->db->last_query());
        log_message('debug', 'Jenis Kelamin Result Count: ' . $query->num_rows());
        
        $result = $query->result();
        
        // If no results, try a simpler query to check if data exists
        if (empty($result)) {
            log_message('debug', 'No results found, checking if blok_3 table has data...');
            $this->db->select('COUNT(*) as total_rows');
            $this->db->from('27_11_umkm_data_blok_3');
            $this->db->where('jenis_kelamin IS NOT NULL');
            $this->db->where('jenis_kelamin !=', '');
            $check_query = $this->db->get();
            $check_result = $check_query->row();
            log_message('debug', 'Total rows in blok_3 with jenis_kelamin: ' . ($check_result ? $check_result->total_rows : 0));
        }
        
        return $result;
    }

    /**
     * Get detail by ID
     */
    public function get_detail_by_id($id)
    {
        $this->db->select('u.*, d.nama_lengkap_perusahaan as nama_badan_usaha, d.alamat_usaha as alamat, d.ponsel as telepon, d.email');
        $this->db->from($this->table . ' u');
        $this->db->join('27_11_umkm_data_blok_1 d', 'u.id_data_badan_usaha = d.id_data_badan_usaha', 'left');
        $this->db->where('u.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get statistics
     */
    public function get_statistics()
    {
        $stats = array();

        // Total UMKM
        $stats['total'] = $this->db->count_all($this->table);

        // Average modal usaha
        $this->db->select_avg('modal_usaha', 'avg_modal');
        $this->db->from($this->table);
        $this->db->where('modal_usaha IS NOT NULL');
        $this->db->where('modal_usaha >', 0);
        $query = $this->db->get();
        $result = $query->row();
        $stats['avg_modal'] = $result ? round($result->avg_modal, 2) : 0;

        // Total modal
        $this->db->select_sum('modal_usaha', 'total_modal');
        $this->db->from($this->table);
        $this->db->where('modal_usaha IS NOT NULL');
        $query = $this->db->get();
        $result = $query->row();
        $stats['total_modal'] = $result ? $result->total_modal : 0;

        // Count by skala
        $this->db->select('skala_usaha, COUNT(*) as total');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        $stats['by_skala'] = $query->result();


         // Count by mikro
        $this->db->select('skala_usaha, COUNT(*) as total_jumlah_mikro');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->where('skala_usaha','mikro');
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        $result = $query->row();
        $stats['by_mikro'] = $result ? round($result->total_jumlah_mikro, 2) : 0;

         // Count by kecil
        $this->db->select('skala_usaha, COUNT(*) as total_jumlah_kecil');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->where('skala_usaha','kecil');
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        $result = $query->row();
        $stats['by_kecil'] = $result ? round($result->total_jumlah_kecil, 2) : 0;

         // Count by menengah
        $this->db->select('skala_usaha, COUNT(*) as total_jumlah_menengah');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->where('skala_usaha','menengah');
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        $result = $query->row();
        $stats['by_menengah'] = $result ? round($result->total_jumlah_menengah, 2) : 0;

        return $stats;
    }
   public function get_count_by_kategoris()
{
    $this->db->select("IFNULL(kategori, '-') AS kategori, COUNT(*) AS total", false);
    $this->db->from($this->table);
    $this->db->group_by('kategori');

    $query = $this->db->get();

    // Cek error DB
    $db_error = $this->db->error();
    if ($db_error['code'] != 0) {
        log_message('error', 'DB ERROR (kategori): ' . json_encode($db_error));
        log_message('error', 'DB QUERY: ' . $this->db->last_query());
        return [];
    }

    return $query->result();
}


    /**
     * Get filter options for dropdowns
     */
    public function get_filter_options()
    {
        $options = array();

        // Get unique kategori
        $this->db->distinct();
        $this->db->select('kategori');
        $this->db->from($this->table);
        $this->db->where('kategori IS NOT NULL');
        $this->db->where('kategori !=', '');
        $this->db->order_by('kategori', 'ASC');
        $query = $this->db->get();
        $options['kategori'] = $query->result();

        // Get unique skala usaha
        $this->db->distinct();
        $this->db->select('skala_usaha');
        $this->db->from($this->table);
        $this->db->where('skala_usaha IS NOT NULL');
        $this->db->where('skala_usaha !=', '');
        $this->db->order_by('skala_usaha', 'ASC');
        $query = $this->db->get();
        $options['skala_usaha'] = $query->result();

        // Get unique status badan usaha
        $this->db->distinct();
        $this->db->select('status_badan_usaha');
        $this->db->from($this->table);
        $this->db->where('status_badan_usaha IS NOT NULL');
        $this->db->where('status_badan_usaha !=', '');
        $this->db->order_by('status_badan_usaha', 'ASC');
        $query = $this->db->get();
        $options['status_badan_usaha'] = $query->result();

        return $options;
    }

    function get_field_umkm_where($where)
    {
        $this->db->select('
27_11_umkm_data_blok_2.id_data_badan_usaha as primcode,
27_11_umkm_data_blok_2.kegiatan_utama,
27_11_umkm_data_blok_2.produk_utama,
27_11_umkm_data_blok_2.kategori,
27_11_umkm_data_blok_2.kode_kbli,
27_11_umkm_data_blok_2.status_badan_usaha,
27_11_umkm_data_blok_2.nib,
27_11_umkm_data_blok_2.modal_usaha,
27_11_umkm_data_blok_2.npwp_usaha,
27_11_umkm_data_blok_2.tanggal_beroperasi,
27_11_umkm_data_blok_2.skala_usaha,
27_11_umkm_data_blok_1.provinsi,
27_11_umkm_data_blok_1.kabupaten,
27_11_umkm_data_blok_1.kecamatan,
27_11_umkm_data_blok_1.kelurahan,
27_11_umkm_data_blok_1.nama_lengkap_perusahaan,
27_11_umkm_data_blok_1.nama_komersil,
27_11_umkm_data_blok_1.tempat_usaha,
27_11_umkm_data_blok_1.alamat_usaha,
27_11_umkm_data_blok_1.no_rt,
27_11_umkm_data_blok_1.no_rw,
27_11_umkm_data_blok_1.kode_pos,
27_11_umkm_data_blok_1.ponsel,
27_11_umkm_data_blok_1.telp_ext,
27_11_umkm_data_blok_1.email,
27_11_umkm_data_blok_1.website
');  
        $this->db->from('27_11_umkm_data_blok_2');    
         if ($where) {
            $this->db->where($where);
        }
        $this->db->join('27_11_umkm_data_blok_1','27_11_umkm_data_blok_1.id_data_badan_usaha = 27_11_umkm_data_blok_2.id_data_badan_usaha','left');      
        $query = $this->db->get();      
        if($query->num_rows()==1)
        {
            return $query->row();
        }
        else
        {
            $fields = $this->db->list_fields('27_11_umkm_data_blok_2');
            $all_obj = new stdClass;            
            foreach ($fields as $field)
            {
                $all_obj->$field='';
            }           
            return $all_obj;
        }
    }
     function get_field_umkm_where123($where)
    {
        $this->db->select('
27_11_umkm_data_blok_2.id_data_badan_usaha as primcode,
27_11_umkm_data_blok_1.provinsi,
27_11_umkm_data_blok_1.kabupaten,
27_11_umkm_data_blok_1.kecamatan,
27_11_umkm_data_blok_1.kelurahan,
27_11_umkm_data_blok_1.nama_lengkap_perusahaan,
27_11_umkm_data_blok_1.nama_komersil,
27_11_umkm_data_blok_1.tempat_usaha,
27_11_umkm_data_blok_1.alamat_usaha,
27_11_umkm_data_blok_1.no_rt,
27_11_umkm_data_blok_1.no_rw,
27_11_umkm_data_blok_1.kode_pos,
27_11_umkm_data_blok_1.ponsel,
27_11_umkm_data_blok_1.telp_ext,
27_11_umkm_data_blok_1.email,
27_11_umkm_data_blok_1.website,
27_11_umkm_data_blok_1.latitude,
27_11_umkm_data_blok_1.longitude,
27_11_umkm_data_blok_2.kegiatan_utama,
27_11_umkm_data_blok_2.produk_utama,
27_11_umkm_data_blok_2.kategori,
27_11_umkm_data_blok_2.kode_kbli,
27_11_umkm_data_blok_2.status_badan_usaha,
27_11_umkm_data_blok_2.nib,
27_11_umkm_data_blok_2.modal_usaha,
27_11_umkm_data_blok_2.npwp_usaha,
27_11_umkm_data_blok_2.tanggal_beroperasi,
27_11_umkm_data_blok_2.skala_usaha,
27_11_umkm_data_blok_3.nama,
27_11_umkm_data_blok_3.jenis_kelamin,
27_11_umkm_data_blok_3.disabilitas,
27_11_umkm_data_blok_3.tanggal_lahir,
27_11_umkm_data_blok_3.status_pengusaha,
27_11_umkm_data_blok_3.nik,
27_11_umkm_data_blok_3.npwp,
27_11_umkm_data_blok_3.alamat_usaha_ktp,
27_11_umkm_data_blok_3.email_pengusaha,
27_11_umkm_data_blok_3.nomor_telp,
27_11_umkm_data_blok_3.nomor_wa,
27_11_umkm_data_blok_3.pendidikan,
27_11_umkm_data_blok_3.keanggotaan_koperasi,
27_11_umkm_data_blok_3.jenis_koperasi,
27_11_umkm_data_blok_3.pekerjaan_lain,
27_11_umkm_data_blok_3.pekerjaan
');  
        $this->db->from('27_11_umkm_data_blok_2');    
         if ($where) {
            $this->db->where($where);
        }
        $this->db->join('27_11_umkm_data_blok_2','27_11_umkm_data_blok_2.id_data_badan_usaha = 27_11_umkm_data_blok_1.id_data_badan_usaha','left');  
        $this->db->join('27_11_umkm_data_blok_3','27_11_umkm_data_blok_3.id_data_badan_usaha = 27_11_umkm_data_blok_1.id_data_badan_usaha','left');      
        $query = $this->db->get();      
        if($query->num_rows()==1)
        {
            return $query->row();
        }
        else
        {
            $fields = $this->db->list_fields('27_11_umkm_data_blok_1');
            $all_obj = new stdClass;            
            foreach ($fields as $field)
            {
                $all_obj->$field='';
            }           
            return $all_obj;
        }
    }
}

