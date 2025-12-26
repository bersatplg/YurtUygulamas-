<?php
class Izin_model extends CI_Model {


    public function izin_ekle($data) {
        return $this->db->insert('izinler', $data);
        
    }

    public function durum_guncelle($id, $durum) {
        $this->db->where('id', $id);
        $this->db->update('izinler', array('durum' => $durum));
    }
 
    public function izinleri_getir() {
        $query = $this->db->get('izinler');
        return $query->result(); 
    }
    
    public function izin_sil($id) {
    $this->db->where('id', $id);
    $this->db->delete('izinler');
    }
}
?>