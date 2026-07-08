@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-3" style="border-radius: 12px;">
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header border-0 py-4" style="background: linear-gradient(45deg, #2d6a4f, #52b788);">
                    <h4 class="text-white text-center mb-0 fw-bold">
                        <i class="bi bi-plus-circle-dotted me-2"></i>TAMBAH KARTU BARU
                    </h4>
                </div>

                <div class="card-body p-4 p-lg-5 bg-white">
                    <form action="{{ route('cards.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Nama Kartu -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-success small text-uppercase">Nama Pokemon</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-success text-success"><i class="bi bi-person-badge"></i></span>
                                <input type="text" name="name" class="form-control border-success shadow-none" value="{{ old('name') }}" placeholder="Contoh: Pikachu" required>
                            </div>
                        </div>

                        <!-- Tipe / Kategori -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-success small text-uppercase">Tipe / Kategori</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-success text-success"><i class="bi bi-tag"></i></span>
                                <select name="category_id" class="form-select border-success shadow-none" required>
                                    <option value="" {{ old('category_id') ? '' : 'selected' }} disabled>Pilih Tipe Pokemon</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-success small text-uppercase">PSA Grade (1-10)</label>
                                <input type="number" name="psa" class="form-control border-success shadow-none" min="1" max="10" value="{{ old('psa') }}" placeholder="10" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-success small text-uppercase">Harga (IDR)</label>
                                <input type="number" name="price" class="form-control border-success shadow-none" value="{{ old('price') }}" placeholder="150000" required>
                            </div>
                        </div>

                        <!-- Bagian Gambar: URL atau Upload -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-success small text-uppercase">Gambar Kartu</label>
                            
                            <!-- Input URL -->
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light border-success text-success"><i class="bi bi-link-45deg"></i></span>
                                <input type="url" name="image_url" class="form-control border-success shadow-none" value="{{ old('image_url') }}" placeholder="Tempel URL gambar di sini (opsional)">
                            </div>

                            <div class="text-center my-2 text-muted fw-bold small">--- ATAU ---</div>

                            <!-- Input File -->
                            <div class="border border-success border-2 border-dashed rounded-3 p-3 text-center bg-light">
                                <input type="file" name="image_file" class="form-control d-none" id="imageUpload" accept="image/*">
                                <label for="imageUpload" class="mb-0" style="cursor: pointer;">
                                    <i class="bi bi-cloud-arrow-up text-success fs-3"></i>
                                    <p class="mb-0 small text-success fw-bold">Klik untuk upload file</p>
                                    <p id="fileNameDisplay" class="text-muted extra-small mb-0 text-truncate">Maks. 2MB (JPG, PNG, WEBP)</p>
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success py-3 fw-bold shadow-sm" style="border-radius: 12px; background-color: #2d6a4f;">
                                SIMPAN KARTU
                            </button>
                            <a href="{{ route('cards.index') }}" class="btn btn-link text-decoration-none text-muted fw-bold">
                                Batalkan & Kembali
                            </a>
                        </div>
                    </form>
                </div>
        </div>
    </div>
</div>

<script>
    // Script sederhana untuk menampilkan nama file yang dipilih
    document.getElementById('imageUpload').onchange = function() {
        const fileName = this.files[0].name;
        document.getElementById('fileNameDisplay').innerHTML = "Terpilih: " + fileName;
    };
</script>

<style>
    .extra-small { font-size: 0.75rem; }
    .border-dashed { border-style: dashed !important; }
    input:focus, select:focus {
        border-color: #52b788 !important;
        box-shadow: 0 0 0 0.25rem rgba(82, 183, 136, 0.25) !important;
    }
</style>
@endsection