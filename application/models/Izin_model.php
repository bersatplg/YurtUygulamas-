<?php
class Izin_model extends CI_Model {

    // Yeni izin kaydetme
    public function izin_ekle($data) {
        return $this->db->insert('izinler', $data);
        
    }
    // Durum güncelleme fonksiyonu
    public function durum_guncelle($id, $durum) {
        $this->db->where('id', $id);
        $this->db->update('izinler', array('durum' => $durum));
    }
    // Tüm izinleri listeleme
    public function izinleri_getir() {
        $query = $this->db->get('izinler');
        return $query->result(); // Sonuçları obje dizisi olarak döner
    }
}
?>