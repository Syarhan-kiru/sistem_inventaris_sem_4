<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="index.html">Stisla</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="index.html">St</a>
        </div>
        <ul class="sidebar-menu">
            <li class="active">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fire"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="dropdown">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-columns"></i>
                    <span>Data Master</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ url('barang') }}">Data Barang</a></li>
                    <li><a class="nav-link" href="{{ url('suplier') }}">Data Suplier</a></li>
                    <li><a class="nav-link" href="{{ url('pelanggan') }}">Data Pelanggan</a></li>
                    <li><a class="nav-link" href="{{ url('user') }}">Data User</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-columns"></i>
                    <span>Data Transaksi</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ url('barangmasuk') }}">Data Brang Masuk</a></li>
                </ul>
        </ul>
    </aside>
</div>