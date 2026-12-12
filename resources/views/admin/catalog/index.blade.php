@extends('admin.layout')

@section('title', $title.' | Admin')

@section('head')
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <p class="text-secondary mb-1">Kelola katalog bioskop</p>
        <h1 class="h2 fw-bold mb-0">{{ $title }}</h1>
    </div>
    <a class="btn btn-crimson" href="{{ $kind === 'film' ? route('admin.films.create') : route('admin.menus.create') }}">
        <i class="bi bi-plus-lg me-2"></i>{{ $kind === 'film' ? 'Tambah Film' : 'Tambah Menu' }}
    </a>
</div>
<div class="card content-card">
    <div class="card-body p-3 p-lg-4">
        <div class="table-responsive">
            <table id="catalogTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th><th>Gambar</th>
                        <th>{{ $kind === 'film' ? 'Judul Film' : 'Nama Menu' }}</th>
                        @if ($kind === 'film')
                            <th>Genre</th><th>Sutradara</th><th>Tahun</th>
                        @else
                            <th>Kategori</th><th>Harga</th>
                        @endif
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><img class="thumb-small" src="{{ asset('uploads/'.($kind === 'film' ? 'films' : 'menus').'/'.$item->gambar) }}" alt="{{ $kind === 'film' ? $item->judul : $item->nama_menu }}"></td>
                            <td class="fw-semibold">{{ $kind === 'film' ? $item->judul : $item->nama_menu }}</td>
                            @if ($kind === 'film')
                                <td><span class="badge text-bg-light">{{ $item->genre }}</span></td>
                                <td>{{ $item->sutradara }}</td>
                                <td>{{ $item->tahun_rilis }}</td>
                            @else
                                <td><span class="badge text-bg-warning">{{ $item->kategori }}</span></td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            @endif
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ $kind === 'film' ? route('admin.films.edit', $item->getKey()) : route('admin.menus.edit', $item->getKey()) }}" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ $kind === 'film' ? route('admin.films.destroy', $item->getKey()) : route('admin.menus.destroy', $item->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        $('#catalogTable').DataTable({
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            }
        });
    });
</script>
@endsection
