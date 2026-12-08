<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid py-5">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h5 class="m-0 py-2"><strong>Data Kwintasi</strong></h5>
                </div>
                <div class="card-body">
                    <?= $this->session->flashdata('pesan');?>
                    <table id="tabel-akademik" class="table table-striped table-advance table-hover">
                        <thead>
                            <tr bgcolor="white">
                                <th style="width:10px">No</th>
                                <th>Nomor Kwitansi</th>
                                <th>Tanggal Kwitansi</th>
                                <th>Nomor Pendaftaran</th>
                                <th>Nama Program Kursus</th>
                                <th>Total Bayar</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody bgcolor="white">
                            <?php $no=1;?>
                            <?php foreach ($data_kwitansi as $hasil) :?>
                            <tr>
                                <td><?= $no?></td>
                                <td><?= $hasil['nokwitansi']?></td>
                                <td><?= $hasil['tglkwitansi']?></td>
                                <td><?= $hasil['nopendaftaran']?></td>
                                <td><?= $hasil['nmprogramkursus']?></td>
                                <td>Rp <?= number_format($hasil['totalbayar'], 0, ',', '.')?></td>
                                <td><?= $hasil['keterangan']?></td>
                            </tr>
                            <?php $no++?>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
</div>
