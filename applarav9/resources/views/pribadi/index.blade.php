<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hal Data Pribadi Mahasiswa</title>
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
                        <li class="nav-item"><a class="nav-link active" href="{{ route('pribadi.index') }}">Data Pribadi</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.index') }}">Data
                                Mahasiswa</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="row">
            <div class="col-lg-12 margin-tb">
                <div class="pull-left">
                    <h2>Halaman Data Pribadi Mahasiswa</h2>
                </div>
                <div class="pull-right mb-2">
                    <a class="btn btn-success" href="{{ route('pribadi.create') }}"> Add Data</a>
                </div>
            </div>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    {{-- Header tabel dengan sorting --}}
                    <th>
                        <a
                            href="{{ route('pribadi.index', ['sort_by' => 'id_pribadi', 'sort_order' => request('sort_by') == 'id_pribadi' && request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                            No.
                            @if(request('sort_by') == 'id_pribadi')
                                {{ request('sort_order') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th>
                        <a
                            href="{{ route('pribadi.index', ['sort_by' => 'nik', 'sort_order' => request('sort_by') == 'nik' && request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                            NIK
                            @if(request('sort_by') == 'nik')
                                {{ request('sort_order') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th>
                        <a
                            href="{{ route('pribadi.index', ['sort_by' => 'nama_mahasiswa', 'sort_order' => request('sort_by') == 'nama_mahasiswa' && request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                            Nama Mahasiswa
                            @if(request('sort_by') == 'nama_mahasiswa')
                                {{ request('sort_order') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th>
                        <a
                            href="{{ route('pribadi.index', ['sort_by' => 'tempat_lahir', 'sort_order' => request('sort_by') == 'tempat_lahir' && request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                            Tempat/Tgl Lahir
                            @if(request('sort_by') == 'tempat_lahir')
                                {{ request('sort_order') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th width="200px">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($pribadi as $pr)
                    <tr>
                        <td>{{ $pr->id_pribadi }}</td>
                        <td>{{ $pr->nik }}</td>
                        <td>{{ $pr->nama_mahasiswa }}</td>
                        <td>{{ $pr->tempat_lahir }} / {{ $pr->tanggal_lahir }}</td>
                        <td>
                            <form action="{{ route('pribadi.destroy', $pr->id_pribadi) }}" method="Post">
                                <a class="btn btn-primary" href="{{ route('pribadi.edit', $pr->id_pribadi) }}">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        {!! $pribadi->links() !!}
    </div>
</body>

</html>