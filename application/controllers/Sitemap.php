<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sitemap extends CI_Controller {
    public function index() {
        // Ambil data produk dari database (sesuaikan nama tabel & model Anda)
        $this->load->model('model_app'); 
        $data['produk'] = $this->model_app->view('produk')->result();

        // Set header agar dibaca sebagai XML
        header("Content-Type: text/xml;charset=iso-8859-1");
        $this->load->view('administrator/sitemap', $data);
    }
}