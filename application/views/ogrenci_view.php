<!DOCTYPE html>
<html>
<head>
    <title>Yurt İzin Formu</title>
    <link rel="icon" href="yurt.png" type="image/png">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        
        <div class="d-flex justify-content-end mb-3">
            <a href="<?php echo base_url('index.php/yonetim'); ?>" class="btn btn-danger">
                Yönetici Paneli &rarr;
            </a>
        </div>

        <h2 class="text-center">Öğrenci İzin Talep Formu</h2>
        <div class="card p-4 bg-light">
            
            <form action="<?php echo base_url('index.php/ogrenci/kaydet'); ?>" method="post">
                 <div class="form-group">
                    <label>TC Kimlik No:</label>
                    <input type="text" name="tc_kimlik" class="form-control" maxlength="11" required 
                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" 
                    placeholder="11 haneli TC Numaranız">
                </div> 
                <div class="form-group">
                    <label>Ad Soyad:</label>
                    <input type="text" name="ad_soyad" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Oda No:</label>
                    <input type="text" name="oda_no" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col">
                        <label>Çıkış Tarihi:</label>
                        <input type="date" name="cikis" class="form-control" required>
                    </div>
                    <div class="col">
                        <label>Dönüş Tarihi:</label>
                        <input type="date" name="donus" class="form-control" required>
                    </div>
                </div>
                <div class="form-group mt-3">
                    <label>Sebep:</label>
                    <textarea name="sebep" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-3">Başvuruyu Gönder</button>
            </form>
        </div>
    </div>
</body>
</html>