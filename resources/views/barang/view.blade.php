@extends('template.main')
@section('content')


    <section class="section">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-outline-primary tombolTambah" onclick="tambahbarang()">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <table id="tabel-barang" class="table table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Stock</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
    $nomor = 0;
    foreach ($barang as $row):
        $nomor++;
                                    ?>
                        <tr>
                            <td><?= $nomor; ?></td>
                            <td><?= $row['kode_barang']; ?></td>
                            <td><?= $row['nama_barang']; ?></td>
                            <td><?= $row['satuan_barang']; ?></td>
                            <td style="text-align: right;">
                                <?= number_format($row['harga_barang']); ?>
                            </td>
                            <td style="text-align: center;">
                                <?= $row['stock_barang']; ?>
                            </td>
                            <td style="width: 10%;">
                                <a href="{{ url('barang/hapus/' . $row['kode_barang']) }}"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fa fa-trash"></i>
                                </a>

                                <button type="button" class="btn btn-outline-info btn-sm"
                                    onclick="editbarang('<?= $row['kode_barang']; ?>')" title="Edit alat">
                                    <i class="fas fa-pen-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </section>

    <div class="viewmodal" style="display: none;">
    </div>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function tambahbarang() {
            $.ajax({
                url: "{{ url('barang/tambah') }}",
                type: "GET",
                dataType: 'json',
                success: function (response) {
                    if (response.data) {
                        $(".viewmodal").html(response.data).show();
                        $("#modaltambah").on("show.bs.modal", function (e) {
                            $("#fokus").focus();
                        });
                        $("#modaltambah").modal("show");
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "/n" + xhr.responseText + "/n" + thrownError);
                },
            });
        }
        function editbarang(kode) {
            $.ajax({
                type: "POST",
                url: "{{ url('barang/edit') }}/" + kode,
                dataType: "json",
                success: function (response) {
                    if (response.data) {
                        $(".viewmodal").html(response.data).show();
                        $("#modaledit").on("shown.bs.modal", function (e) {
                            $("#nama").focus();
                        });
                        $("#modaledit").modal("show");
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        }
        $(function () {
            $("#tabel-barang")
                .DataTable({
                    responsive: true,
                    lengthChange: true,
                    autoWidth: false
                })
                .button()
                .container()
                .appendTo("#examplel_wrapper .col-md-6:eq(0)");
        })
    </script>
@endsection