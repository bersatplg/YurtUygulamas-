<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Yonetim extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Izin_model');
    }

    public function index() {
        
        $data['basvurular'] = $this->Izin_model->izinleri_getir();

   
        $this->load->view('yonetim_view', $data);
    }

        public function durum_degistir($id, $durum) {
      
            $this->load->model('Izin_model');


            $yeni_durum = urldecode($durum);
            
            $this->Izin_model->durum_guncelle($id, $yeni_durum);


            redirect(base_url('index.php/yonetim'));
        }
        
        public function sil($id) {
        
        $this->load->model('Izin_model');
    
        $this->Izin_model->izin_sil($id);
        
        redirect(base_url('index.php/yonetim'));
        }
    }
?>