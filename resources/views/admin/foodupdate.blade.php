@extends('admin.layouts.app')
@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Food</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-food.index') }}">Daftar Food</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Food</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <h6 class="mb-0 text-uppercase">Edit Food</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin-food.update', $food->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" maxlength="100"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $food->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" id="kategori"
                                class="form-select @error('kategori') is-invalid @enderror" required>
                            @foreach (\App\Models\Food::KATEGORI as $kategori)
                                <option value="{{ $kategori }}" @selected(old('kategori', $food->kategori) === $kategori)>{{ ucfirst($kategori) }}</option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga" id="harga" min="0" step="0.01"
                                   class="form-control @error('harga') is-invalid @enderror"
                                   value="{{ old('harga', $food->harga) }}" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" name="stok" id="stok" min="0" step="1"
                               class="form-control @error('stok') is-invalid @enderror"
                               value="{{ old('stok', $food->stok) }}" required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <div class="mb-2">
                            <img id="preview" src="{{ $food->gambar_url }}" class="rounded" style="max-width: 200px;" alt="{{ $food->nama }}">
                        </div>
                        <input type="file" name="gambar" id="gambar" accept="image/*"
                               class="form-control @error('gambar') is-invalid @enderror">
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</div>
                    </div>

                    <button type="submit" class="btn btn-md btn-primary">Simpan</button>
                    <a href="{{ route('admin-food.index') }}" class="btn btn-md btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </main>
@endsection

@section('scripts')
    <script>
        const preview = document.getElementById('preview');
        const gambarLama = preview.src;

        document.getElementById('gambar').addEventListener('change', function () {
            const file = this.files[0];
            preview.src = file ? URL.createObjectURL(file) : gambarLama;
        });
    </script>
@endsection
