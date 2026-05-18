<div class="modal fade" id="modaldetail" tabindex="-1" aria-labelledby="modalcariLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-primary">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Barang Masuk</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-sm">
                    <tr>
                        <td width="30%">No. Invoice</td>
                        <td>: {{ $barangmasuk->kode_bm }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>: {{ $barangmasuk->tgl_bm }}</td>
                    </tr>
                    <tr>
                        <td>Supplier</td>
                        <td>: {{ $barangmasuk->suplier->nama_suplier ?? '-' }}</td>
                    </tr>
                </table>
                <hr>
                <table id="table-detail" class="table table-striped">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Barang</th>
                            <th width="20%">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detail as $i => $d)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $d->nama_barang }}</td>
                                <td>{{ $d->quantity }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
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
    $(function () {
        $("#tabel-detail").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>