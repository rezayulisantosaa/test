@extends('layouts.app')

@section('content')
    <div class="container">

        <h4>Detail Kategori</h4>

        <div class="card mb-3">
            <div class="card-body">
                <strong>Nama:</strong> {{ $category->nama }} <br>
                <strong>Kode:</strong> {{ $category->kode }}
            </div>
        </div>

        <h5>Daftar Master Items</h5>
        <a href="{{ route('categories.pdf', $category->id) }}" class="btn btn-danger mb-3">
            Export PDF
        </a>


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Supplier</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($category->masterItems as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->supplier }}</td>
                        <td>{{ number_format($item->harga_beli) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Tidak ada item
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
@endsection
