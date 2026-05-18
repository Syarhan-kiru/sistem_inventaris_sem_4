<div class="modal fade" id="modalcari" tabindex="-1" aria-labelledby="modalcariLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-primary">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalcariLabel">Cari Data Supplier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table id="tabelcaribuku" class="table table-striped table-bordered w-100">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor = 0;
                        foreach ($suplier as $row) :
                            $nomor++;
                        ?>
                            <tr>
                                <td><?= $nomor; ?></td>
                                <td><?= $row['kode_suplier']; ?></td>
                                <td><?= $row['nama_suplier']; ?></td>
                                <td><?= $row['alamat_suplier']; ?></td>
                                <td><?= $row['email_suplier']; ?></td>
                                <td><?= $row['nohp_supplier']; ?></td>
                                <td style="width: 10%;">
                                    <button type="button" class="btn btn-outline-info btn-sm"
                                        onclick="pilih('<?= $row['kode_suplier'] ?>', '<?= $row['nama_suplier'] ?>')"
                                        title="Pilih Supplier">
                                        <i class="fa fa-check"></i> Pilih
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    
    function pilih(kode, nama) {
        $('input[name="kodesup"]').val(kode);
        $('input[name="namasup"]').val(nama);
        $('#modalcari').modal('hide');
    }

   
    $(function() {
        $("#tabelcaribuku").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false
        });
    });
</script>