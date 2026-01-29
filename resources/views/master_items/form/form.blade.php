<form method="POST" action="{{ url('master-items/form/' . $method . '/' . $item->id) }}">
    @csrf

    @if ($method == 'edit')
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" class="form-control" readonly value="{{ $item->kode }}">
        </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{ $item->nama }}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required value="{{ $item->harga_beli }}">
    </div>

    <div class="form-group">
        <label>Laba (%)</label>
        <input type="number" class="form-control" name="laba" required value="{{ $item->laba }}">
    </div>

    {{-- KATEGORI --}}
    <div class="form-group mb-3">
        <label>Kategori</label>
        <select name="categories[]" class="form-control" multiple>
            @foreach (\App\Models\Category::all() as $cat)
                <option value="{{ $cat->id }}" {{ $item->categories->contains($cat->id) ? 'selected' : '' }}>
                    {{ $cat->nama }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- SUPPLIER --}}
    @php $selected = $item->supplier; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" name="supplier" required>
            <option value="">--Pilih--</option>
            <option value="Tokopaedi" {{ $selected == 'Tokopaedi' ? 'selected' : '' }}>Tokopaedi</option>
            <option value="Bukulapuk" {{ $selected == 'Bukulapuk' ? 'selected' : '' }}>Bukulapuk</option>
            <option value="TokoBagas" {{ $selected == 'TokoBagas' ? 'selected' : '' }}>TokoBagas</option>
            <option value="E Commurz" {{ $selected == 'E Commurz' ? 'selected' : '' }}>E Commurz</option>
            <option value="Blublu" {{ $selected == 'Blublu' ? 'selected' : '' }}>Blublu</option>
        </select>
    </div>

    {{-- JENIS --}}
    @php $selected = $item->jenis; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" name="jenis" required>
            <option value="">--Pilih--</option>
            <option value="Obat" {{ $selected == 'Obat' ? 'selected' : '' }}>Obat</option>
            <option value="Alkes" {{ $selected == 'Alkes' ? 'selected' : '' }}>Alkes</option>
            <option value="Matkes" {{ $selected == 'Matkes' ? 'selected' : '' }}>Matkes</option>
            <option value="Umum" {{ $selected == 'Umum' ? 'selected' : '' }}>Umum</option>
            <option value="ATK" {{ $selected == 'ATK' ? 'selected' : '' }}>ATK</option>
        </select>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
