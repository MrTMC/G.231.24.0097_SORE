<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hal Mahasiswa USM</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-2">

        <nav class="navbar navbar-expand navbar-dark bg-dark">
            <div class="container-fluid d-flex align-items-center">

                {{-- Logo + Title --}}
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="{{ asset('img/logo.png') }}" alt="SIMA Logo"
                        style="height:36px; width:auto; object-fit:contain; margin-right:10px;"
                        class="navbar-brand-img">
                    <span class="brand-text">.: SIMA :.</span>
                </a>

                {{-- Menu --}}
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('progdi.index') }}">Data Progdi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pribadi.index') }}">Data Pribadi</a>
                        </li>
                        <li class="nav-item"><a class="nav-link active" href="{{ route('mahasiswa.index') }}">Data
                                Mahasiswa</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="row mt-3">
            <div class="col-lg-12 d-flex justify-content-between align-items-center">
                <h2>Halaman Mahasiswa USM</h2>

                {{-- Form Search --}}
                <form class="form-inline" method="get" action="{{ route('mahasiswa.index') }}">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Masukkan keyword"
                        value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    {{-- Tombol Reset / Semua --}}
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary ml-2">Tampilkan Semua</a>
                </form>
            </div>
        </div>

        <div class="row mt-2 mb-2">
            <div class="col-lg-12">
                {{-- Filter Blm DU / Sudah DU --}}
                <a href="{{ route('mahasiswa.index', array_merge(request()->all(), ['status' => 'blm'])) }}"
                    class="btn btn-warning {{ request('status') == 'blm' ? 'active' : '' }}">Blm DU</a>
                <a href="{{ route('mahasiswa.index', array_merge(request()->all(), ['status' => 'sudah'])) }}"
                    class="btn btn-success {{ request('status') == 'sudah' ? 'active' : '' }}">Sudah DU</a>
                <a href="{{ route('mahasiswa.index', request()->except('status')) }}"
                    class="btn btn-secondary {{ !request('status') ? 'active' : '' }}">Semua</a>
            </div>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert alert-success mt-2">{{ $message }}</div>
        @endif

        <table class="table table-bordered mt-2">
            <thead>
                <tr>
                    @php
                        $toggleOrder = request('sort_order') === 'asc' ? 'desc' : 'asc';
                    @endphp
                    <th><a
                            href="{{ route('mahasiswa.index', array_merge(request()->all(), ['sort_by' => 'pribadis.id_pribadi', 'sort_order' => $toggleOrder])) }}">No.</a>
                    </th>
                    <th><a
                            href="{{ route('mahasiswa.index', array_merge(request()->all(), ['sort_by' => 'mahasiswas.nim', 'sort_order' => $toggleOrder])) }}">NIM</a>
                    </th>
                    <th><a
                            href="{{ route('mahasiswa.index', array_merge(request()->all(), ['sort_by' => 'pribadis.nama_mahasiswa', 'sort_order' => $toggleOrder])) }}">Nama
                            Mahasiswa</a></th>
                    <th><a
                            href="{{ route('mahasiswa.index', array_merge(request()->all(), ['sort_by' => 'progdis.nm_fakultas', 'sort_order' => $toggleOrder])) }}">Fakultas
                            / Progdi</a></th>
                    <th width="200px">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswa as $mhs)
                    <tr>
                        <td>{{ $mhs->id_pribadi }}</td>
                        <td>{{ $mhs->nim ?? '-' }}</td>
                        <td>{{ $mhs->nama_mahasiswa }}</td>
                        <td>{{ $mhs->nm_fakultas ?? '-' }} / {{ $mhs->nm_progdi ?? '-' }}</td>
                        <td>
                            @if (empty($mhs->nim))
                                <a class="btn btn-primary" href="{{ route('mahasiswa.daftar', $mhs->id_pribadi) }}">Blm DU</a>
                            @else
                                <button type="button" class="btn btn-secondary" disabled>Sudah DU</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {!! $mahasiswa->links() !!}

    </div>
</body>

</html>