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
                        <li class="breadcrumb-item active" aria-current="page">Detail Food</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <h6 class="mb-0 text-uppercase">Detail Food</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <img src="{{ $food->gambar_url }}" class="rounded shadow-sm" style="width: 100%;" alt="{{ $food->nama }}">
                    </div>
                    <div class="col-md-8">
                        <h3>{{ $food->nama }}</h3>
                        <span class="badge {{ $food->kategori_badge }}">{{ ucfirst($food->kategori) }}</span>
                        <hr/>
                        <table class="table table-borderless" style="max-width: 420px;">
                            <tr>
                                <th style="width: 130px;">Harga</th>
                                <td>{{ $food->harga_rupiah }}</td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>
                                    <span class="badge {{ $food->stok_badge }}">
                                        {{ $food->stok > 0 ? $food->stok : 'Habis' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Ditambahkan</th>
                                <td>{{ $food->created_at?->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui</th>
                                <td>{{ $food->updated_at?->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                        <hr/>
                        <a href="{{ route('admin-food.edit', $food->id) }}" class="btn btn-warning">Edit</a>
                        <a href="{{ route('admin-food.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
