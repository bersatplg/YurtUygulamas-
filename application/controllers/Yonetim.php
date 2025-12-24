<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Yonetim extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Izin_model');
    }

    public function index() {
        // Veritabanından tüm izinleri çek
        $data['basvurular'] = $this->Izin_model->izinleri_getir();

        // Veriyi view'e gönder
        $this->load->view('yonetim_view', $data);
    }

        public function durum_degistir($id, $durum) {
            // Modeli yükle (Eğer construct içinde yüklemediyseniz)
            $this->load->model('Izin_model');

            // Modeldeki güncelleme fonksiyonunu çağır
            // URL'den gelen Türkçe karakter sorununu önlemek için urldecode kullanabiliriz
            $yeni_durum = urldecode($durum);
            
            $this->Izin_model->durum_guncelle($id, $yeni_durum);

            // İşlem bitince yönetim sayfasına geri dön
            redirect(base_url('index.php/yonetim'));
        }
    }
?>