<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mod_data_badan_usaha extends CI_Model {

    private $table = '27_11_umkm_data_blok_1';
    private $primary_key = 'id_data_badan_usaha';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get data for DataTables with server-side processing
     */
    public function get_datatables($params = array()) {
        $this->_get_datatables_query($params);
        
        if (isset($params['length']) && $params['length'] != -1) {
            $this->db->limit($params['length'], $params['start']);
        }
        
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Count filtered records
     */
    public function count_filtered($params = array()) {
        $this->_get_datatables_query($params);
        $query = $this->db->get();
        return $query->num_rows();
    }

    /**
     * Count total records
     */
    public function count_all() {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    /**
     * Build query for DataTables
     */
    private function _get_datatables_query($params = array()) {
        $this->db->from($this->table);

        // Filter by provinsi
        if (!empty($params['provinsi'])) {
            $this->db->where('provinsi', $params['provinsi']);
        }

        // Filter by kabupaten
        if (!empty($params['kabupaten'])) {
            $this->db->where('kabupaten', $params['kabupaten']);
        }

        // Filter by kecamatan
        if (!empty($params['kecamatan'])) {
            $this->db->where('kecamatan', $params['kecamatan']);
        }

        // Filter by kelurahan
        if (!empty($params['kelurahan'])) {
            $this->db->where('kelurahan', $params['kelurahan']);
        }

        // Filter by search (general search)
        if (!empty($params['search'])) {
            $this->db->group_start();
            $this->db->like('nama_lengkap_perusahaan', $params['search']);
            $this->db->or_like('nama_komersil', $params['search']);
            $this->db->or_like('alamat_usaha', $params['search']);
            $this->db->or_like('tempat_usaha', $params['search']);
            $this->db->or_like('email', $params['search']);
            $this->db->or_like('ponsel', $params['search']);
            $this->db->group_end();
        }

        // Filter by contact status
        if (isset($params['has_email']) && $params['has_email'] == '1') {
            $this->db->where('email !=', '');
            $this->db->where('email IS NOT NULL');
        }
        if (isset($params['has_website']) && $params['has_website'] == '1') {
            $this->db->where('website !=', '');
            $this->db->where('website IS NOT NULL');
        }
        if (isset($params['has_phone']) && $params['has_phone'] == '1') {
            $this->db->group_start();
            $this->db->where('ponsel !=', '');
            $this->db->or_where('telp_ext !=', '');
            $this->db->group_end();
        }

        // Filter by coordinate status
        if (isset($params['has_coordinate']) && $params['has_coordinate'] == '1') {
            $this->db->where('latitude !=', '');
            $this->db->where('latitude IS NOT NULL');
            $this->db->where('longitude !=', '');
            $this->db->where('longitude IS NOT NULL');
        }

        // Order by
        if (isset($params['order_column']) && isset($params['order_dir'])) {
            $this->db->order_by($params['order_column'], $params['order_dir']);
        } else {
            $this->db->order_by($this->primary_key, 'DESC');
        }
    }

    /**
     * Get detail by ID
     */
    public function get_detail($id) {
        $this->db->where($this->primary_key, $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    /**
     * Get statistics for dashboard
     */
    public function get_statistics() {
        $stats = array();

        // Total UMKM
        $stats['total'] = $this->db->count_all_results($this->table);
        $this->db->reset_query();

        // Total per provinsi
        $this->db->select('provinsi, COUNT(*) as total');
        $this->db->from($this->table);
        $this->db->where('provinsi !=', '');
        $this->db->where('provinsi IS NOT NULL');
        $this->db->group_by('provinsi');
        $this->db->order_by('total', 'DESC');
        $stats['by_provinsi'] = $this->db->get()->result();

        // Total per kabupaten (Top 10)
        $this->db->select('kabupaten, COUNT(*) as total');
        $this->db->from($this->table);
        $this->db->where('kabupaten !=', '');
        $this->db->where('kabupaten IS NOT NULL');
        $this->db->group_by('kabupaten');
        $this->db->order_by('total', 'DESC');
        $this->db->limit(10);
        $stats['by_kabupaten'] = $this->db->get()->result();

        // Contact statistics
        $this->db->select('
            COUNT(CASE WHEN email != "" AND email IS NOT NULL THEN 1 END) as has_email,
            COUNT(CASE WHEN website != "" AND website IS NOT NULL THEN 1 END) as has_website,
            COUNT(CASE WHEN (ponsel != "" OR telp_ext != "") THEN 1 END) as has_phone,
            COUNT(CASE WHEN (email = "" OR email IS NULL) AND (website = "" OR website IS NULL) AND (ponsel = "" OR ponsel IS NULL) AND (telp_ext = "" OR telp_ext IS NULL) THEN 1 END) as no_contact
        ');
        $this->db->from($this->table);
        $stats['contact'] = $this->db->get()->row();

        // Coordinate statistics
        $this->db->select('
            COUNT(CASE WHEN latitude != "" AND latitude IS NOT NULL AND longitude != "" AND longitude IS NOT NULL THEN 1 END) as has_coordinate,
            COUNT(CASE WHEN (latitude = "" OR latitude IS NULL) OR (longitude = "" OR longitude IS NULL) THEN 1 END) as no_coordinate
        ');
        $this->db->from($this->table);
        $stats['coordinate'] = $this->db->get()->row();

        return $stats;
    }

    /**
     * Get distinct provinces
     */
    public function get_provinces() {
        $cekq = $this->db->query("SELECT DISTINCT provinsi
FROM 27_11_umkm_data_blok_1
WHERE provinsi != ''
  AND provinsi IS NOT NULL
ORDER BY provinsi ASC");
       
        return $cekq->result();
    }

    /**
     * Get regencies by province
     */
    public function get_regencies($provinsi) {
        $this->db->select('DISTINCT kabupaten');
        $this->db->from($this->table);
        $this->db->where('provinsi', $provinsi);
        $this->db->where('kabupaten !=', '');
        $this->db->where('kabupaten IS NOT NULL');
        $this->db->order_by('kabupaten', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get districts by regency
     */
    public function get_districts($kabupaten) {
        $this->db->select('DISTINCT kecamatan');
        $this->db->from($this->table);
        $this->db->where('kabupaten', $kabupaten);
        $this->db->where('kecamatan !=', '');
        $this->db->where('kecamatan IS NOT NULL');
        $this->db->order_by('kecamatan', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get villages by district
     */
    public function get_villages($kecamatan) {
        $this->db->select('DISTINCT kelurahan');
        $this->db->from($this->table);
        $this->db->where('kecamatan', $kecamatan);
        $this->db->where('kelurahan !=', '');
        $this->db->where('kelurahan IS NOT NULL');
        $this->db->order_by('kelurahan', 'ASC');
        return $this->db->get()->result();
    }
}

