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
                        <li class="breadcrumb-item active" aria-current="page">Tambah Food</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <h6 class="mb-0 text-uppercase">Tambah Food</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin-food.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" maxlength="100"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" id="kategori"
                                class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="" disabled @selected(old('kategori') === null)>-- Pilih Kategori --</option>
                            @foreach (\App\Models\Food::KATEGORI as $kategori)
                                <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ ucfirst($kategori) }}</option>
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
                                   value="{{ old('harga') }}" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" name="stok" id="stok" min="0" step="1"
                               class="form-control @error('stok') is-invalid @enderror"
                               value="{{ old('stok', 0) }}" required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" name="gambar" id="gambar" accept="image/*"
                               class="form-control @error('gambar') is-invalid @enderror" required>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format: JPG, PNG, GIF, WEBP. Maksimal 2 MB.</div>
                        <img id="preview" class="rounded mt-2 d-none" style="max-width: 200px;" alt="Pratinjau gambar">
                    </div>

                    <button type="submit" class="btn btn-md btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-md btn-warning" id="btn-reset">Reset</button>
                    <a href="{{ route('admin-food.index') }}" class="btn btn-md btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </main>
@endsection

@section('scripts')
    <script>
        const inputGambar = document.getElementById('gambar');
        const preview = document.getElementById('preview');

        inputGambar.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            } else {
                preview.classList.add('d-none');
            }
        });

        document.getElementById('btn-reset').addEventListener('click', function () {
            preview.classList.add('d-none');
        });
    </script>
@endsection
