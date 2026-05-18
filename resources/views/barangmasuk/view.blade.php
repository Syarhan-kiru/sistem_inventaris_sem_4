@extends('template.main')
@section('content')


    <section class="section">
        <div class="card">
            <div class="card-header">
                <a href="{{ url('barangmasuk/tambah') }}" class="btn btn-outline-primary tombolTambah">Tambah Data</a>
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
                <table id="tabel-barangmasuk" class="table table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>No Invoice </th>
                            <th>Tanggal Masuk</th>
                            <th>Nama Supplier</th>
                            <th>Email Supplier</th>
                            <th>No Hp Supplier</th>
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
                            <td><?= $row->kode_bm; ?></td>
                            <td><?= $row->tgl_bm; ?></td>
                            <td><?= $row->suplier->nama_suplier ; ?></td>
                            <td><?= $row->suplier->email_suplier; ?></td>
                            <td><?= $row->suplier->nohp_suplier; ?></td>
                            <td style="width: 10%;">
                                <a href="{{ url('barangmasuk/hapus/' . $row->kode_bm) }}"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fa fa-trash"></i>
                                </a>

                                <button type="button" class="btn btn-outline-info btn-sm"
                                    onclick="lihatdetail('<?= $row['kode_bm']; ?>')" title="Lihat Data">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>

                </table>
            </div>
            
        </div>
    </section>
    <div class="viewwmodaldetail" style="display:none;"></div>



    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(function () {
            $("#tabel-barangmasuk")
                .DataTable({
                    responsive: true,
                    lengthChange: true,
                    autoWidth: false
                })
                .button()
                .container()
                .appendTo("#example1_wrapper .col-md-6:eq(0)");
        });
        function lihatdetail(kode) {
            $.ajax({
                type: "POST",
                url: "{{ url('barangmasuk/detail') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    kode: kode
                },
                beforeSend: function () {
                    $('.viewwmodaldetail')
                        .show()
                        .html('<i class="fa fa-spinner fa-spin"></i> Loading...');
                    
            },
                success: function (html) {
                    $('.viewwmodaldetail').html(html);
                    $('#modaldetail').modal('show');
                },
                error: function (xhr) {
                    alert("terjadi kesalahan");
                    console.log(xhr.responseText)
                }
    });
        }
    </script>

@endsection