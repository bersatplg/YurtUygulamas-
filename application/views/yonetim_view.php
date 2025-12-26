<!DOCTYPE html>
<html>
<head>
    <title>Yurt Yönetim Paneli</title>
    <link rel="icon" href="yurt.png" type="image/png">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Gelen İzin Talepleri</h2>
        
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>TC Kimlik</th>
                    <th>Öğrenci Adı</th>
                    <th>Oda</th>
                    <th>Çıkış</th>
                    <th>Dönüş</th>
                    <th>Sebep</th>
                    <th style="width: 200px;">Durum / İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($basvurular as $izin): ?>
                <tr>
                    <td><?php echo $izin->id; ?></td>
                    <td><?php echo $izin->tc_kimlik; ?></td>
                    <td><?php echo $izin->ogrenci_ad; ?></td>
                    <td><?php echo $izin->oda_no; ?></td>
                    <td><?php echo $izin->cikis_tarihi; ?></td>
                    <td><?php echo $izin->donus_tarihi; ?></td>
                    <td><?php echo $izin->sebep; ?></td>
                    <td>
                        <div style="display: flex; gap: 5px; align-items: center;">
                            
                            <?php if($izin->durum == 'Onaylandı'): ?>
                                <span class="badge badge-success">Onaylandı</span>
                            
                            <?php elseif($izin->durum == 'Reddedildi'): ?>
                                <span class="badge badge-danger">Reddedildi</span>
                            
                            <?php else: ?>
                                <a href="<?php echo base_url('index.php/yonetim/durum_degistir/'.$izin->id.'/Onaylandı'); ?>" 
                                class="btn btn-success btn-sm">✓</a>
                                
                                <a href="<?php echo base_url('index.php/yonetim/durum_degistir/'.$izin->id.'/Reddedildi'); ?>" 
                                class="btn btn-warning btn-sm">✗</a>
                            <?php endif; ?>

                            <a href="<?php echo base_url('index.php/yonetim/sil/'.$izin->id); ?>" 
                            class="btn btn-danger btn-sm ml-2"
                            onclick="return confirm('Bu kaydı kalıcı olarak silmek istediğinize emin misiniz?');">
                            Sil
                            </a>
                            
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>