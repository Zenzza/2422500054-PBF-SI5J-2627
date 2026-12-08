<div class="custom-breadcrumns border-bottom">
  <div class="container py-2">
    <a href="<?= base_url() ?>">Home</a>
    <span class="mx-3 icon-keyboard_arrow_right"></span>
    <span class="current py-2">Pendaftaran Kursus</span>
  </div>
</div>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10 col-sm-12">
      <h4 class="text-center mb-4">Pendaftaran Kursus</h4>
      <?php if(isset($error)) echo $error; ?>
      <form method="post" action="<?= base_url('pendaftaran/simpan_pendaftaran') ?>">
        <div class="form-group">
          <label>Nomor Pendaftaran</label>
          <input type="text" name="nopendaftaran" class="form-control"
            value="<?= $nopendaftaran ?>" readonly>
        </div>
        <div class="form-group">
          <label>Tanggal Registrasi</label>
          <input type="date" name="tglregistrasi" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Pilih Program Kursus</label>
          <select name="idprogramkursus" class="form-control" required>
            <option value="">-- Pilih --</option>
            <?php foreach ($get_programkursus as $pk): ?>
              <option value="<?= $pk['idprogramkursus'] ?>">
                <?= $pk['nmprogramkursus'] ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">DAFTAR</button>
      </form>
    </div>
  </div>
</div>
<br>
<br>
