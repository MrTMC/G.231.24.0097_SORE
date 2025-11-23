<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hal Program Studi</title>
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
                        <li class="nav-item"><a class="nav-link active" href="{{ route('progdi.index') }}">Data Progdi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pribadi.index') }}">Data Pribadi</a>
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
                    <h2>Halaman Data Program Studi</h2>
                </div>
                <div class="pull-right mb-2">
                    <a class="btn btn-success" href="{{ route('progdi.create') }}"> Tambah Progdi </a>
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
                    {{-- Header dengan sorting --}}
                    <th>
                        <a
                            href="{{ route('progdi.index', ['sort_by' => 'id_progdi', 'sort_order' => request('sort_by') == 'id_progdi' && request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                            No.
                            @if(request('sort_by') == 'id_progdi')
                                {{ request('sort_order') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th>
                        <a
                            href="{{ route('progdi.index', ['sort_by' => 'nm_fakultas', 'sort_order' => request('sort_by') == 'nm_fakultas' && request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                            Nama Fakultas
                            @if(request('sort_by') == 'nm_fakultas')
                                {{ request('sort_order') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th>
                        <a
                            href="{{ route('progdi.index', ['sort_by' => 'nm_progdi', 'sort_order' => request('sort_by') == 'nm_progdi' && request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                            Nama Program Studi
                            @if(request('sort_by') == 'nm_progdi')
                                {{ request('sort_order') == 'asc' ? '▲' : '▼' }}
                            @endif
                        </a>
                    </th>
                    <th width="200px">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($progdi as $p)
                    <tr>
                        <td>{{ $p->id_progdi }}</td>
                        <td>{{ $p->nm_fakultas }}</td>
                        <td>{{ $p->nm_progdi }}</td>
                        <td>
                            <form action="{{ route('progdi.destroy', $p->id_progdi) }}" method="POST">
                                <a class="btn btn-primary" href="{{ route('progdi.edit', $p->id_progdi) }}">Edit</a>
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
        {!! $progdi->links() !!}

    </div>
</body>

</html>