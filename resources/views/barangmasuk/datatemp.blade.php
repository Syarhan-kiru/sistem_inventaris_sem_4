<div class="card card-primary">
    <div class="card-header">
        <button type="submit" class="btn btn-outline-success btnsimpantransaksi">
            <i class="fas fa-save">
                Simpan Transaksi
            </i>
        </button>
        <form action=" " method="POST" style="display:inline;" class="tombolbatal">
            <button type="submit" class="btn btn-outline-danger btnhapus">
                <i class="fas fa-times">
                    Batalkan
                </i>
            </button>
        </form>
    </div>
    <div class="card-body">
        <table id="tabletemp" class="table table-striped">
            <thead class="thead-dark">
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>

                </tr>
            </thead>

            <tbody>
                <?php
$nomor = 0;
foreach ($temp as $row):
    $nomor++;
                                        ?>
                <tr>
                    <td><?= $nomor; ?></td>
                    <td><?= $row->kode_barang; ?></td>
                    <td><?= $row->nama_barang; ?></td>
                    <td style="text-align: center;"><?= $row->quantity; ?></td>
                    <td>
                        <button type="button" class="btn btn-outline-danger btn-sm"
                            onclick="hapusbarang('<?= $row->kode_barang ?>')">
                            <i class="fa fa-trash"></i> hapus
                        </button>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>

        </table>
    </div>
</div>
<script>
    $(function () {
        $("#tabletemp").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autowidth": false
        }).buttons().container().appendTo('#example_wrapper .col-md-6:eq(0)');
    });
    function hapusbarang(kode) {
        let konfirmasi = confirm("Apakah beneran ingin hapus data ini?");
        if (konfirmasi) {
            $.ajax({
                type: "POST",
                url: "{{ url('barangmasuk/hapustemp') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode: kode
                },
                dataType: 'json',
                success: function (response) {
                    if (response.status) {
                        alert("Data berhasil dihapus");
                        tempbarangmasuk();
                    } else {
                        alert("Gagal menghapus data");
                    }
                },
                error: function (xhr) {
                    alert("terjadi kesalahan" );
                    console.log(xhr.responseText)
                }
            });
        }
        return false;
    }
    $(document).ready(function () {
        $('.tombolbatal').click(function (e) {
            e.preventDefault();
            let konfirmasi = confirm("apakah ingin menghapus transaksi ini?");
            if (konfirmasi) {
                let kode = $('#kode').val();
                $.ajax({
                    type: "POST",
                    url: "{{ url('barangmasuk/batal') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        kode: kode
                    },
                    success: function (res) {
                        alert("Transaksi dibatalkan");
                        window.location.reload();
                    },
                    error: function (xhr) {
                        alert("terjadi kesalahan" + xhr.responseText);
                    }
                });
            }
            return false;
        });
        $('.btnsimpantransaksi').click(function (e) {
            e.preventDefault();

            let konfirmasi = confirm("Apakah data sudah benar?");
            if (!konfirmasi) return false;

            let kode = $('input[name="kode"]').val();
            let tgl = $('input[name="tgl"]').val();
            let kodesup = $('input[name="kodesup"]').val();

            if (kode === '') {
                alert("No. Invoice tidak boleh kosong");
                $('input[name="kode"]').focus();
                return false;
            }

            if (tgl === '') {
                alert("Tanggal masuk tidak boleh kosong");
                $('input[name="tgl"]').focus();
                return false;
            }

            if (kodesup === '') {
                alert("Supplier tidak boleh kosong");
                $('input[name="kodesup"]').focus();
                return false;
            }

            $.ajax({
                type: "POST",
                url: "{{ url('barangmasuk/simpan') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode: kode,
                    tgl: tgl,
                    kodesup: kodesup
                },
                dataType: "json",
                success: function (response) {
                    if (response.status) {
                        alert("Transaksi berhasil disimpan");
                        window.location.href = "{{ url('barangmasuk') }}";
                    } else {
                        alert(response.message || "Gagal menyimpan data");
                        console.log(response.error);
                        console.log(kodesup);
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert("Terjadi kesalahan pada server");
                }
            });
        });
    });
</script>