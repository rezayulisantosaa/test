@extends('layouts.app')

@section('content')
    <div class="container">
        @if (request('from') === 'master-item')
            <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">
                ← Kembali ke Form Master Item
            </a>
        @else
            <a href="{{ route('home') }}" class="btn btn-secondary mb-3">
                ← Kembali
            </a>
        @endif

        <h4 class="mb-3">Kategori Items</h4>

        <form method="GET" class="row mb-3">
            <div class="col">
                <input type="text" name="nama" class="form-control" placeholder="Nama kategori"
                    value="{{ request('nama') }}">
            </div>
            <div class="col">
                <input type="text" name="kode" class="form-control" placeholder="Kode kategori"
                    value="{{ request('kode') }}">
            </div>
            <div class="col">
                <button class="btn btn-primary">Filter</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <a href="{{ route('categories.create') }}" class="btn btn-success mb-2">
            + Tambah Kategori
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $cat->nama }}</td>
                        <td>{{ $cat->kode }}</td>
                        <td>
                            <a href="{{ route('categories.show', $cat->id) }}" class="btn btn-sm btn-info">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Data kosong</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $categories->withQueryString()->links() }}
    </div>
@endsection
