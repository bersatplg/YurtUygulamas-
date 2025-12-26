<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ogrenci extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Izin_model');
    }

    public function index() {
        
        $this->load->view('ogrenci_view');
    }

    public function kaydet() {
 
        $data = array(
            'tc_kimlik'    => $this->input->post('tc_kimlik'),
            'ogrenci_ad'   => $this->input->post('ad_soyad'),
            'oda_no'       => $this->input->post('oda_no'),
            'cikis_tarihi' => $this->input->post('cikis'),
            'donus_tarihi' => $this->input->post('donus'),
            'sebep'        => $this->input->post('sebep')
        );

        $this->Izin_model->izin_ekle($data);
        echo "<script>alert('Başvuru Gönderildi!'); window.location.href='".base_url('index.php/ogrenci')."';</script>";
    }
}
?>