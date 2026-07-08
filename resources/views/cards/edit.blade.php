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
                    <i class="bi bi-pencil-square me-2"></i>EDIT KARTU
                </h4>
            </div>

            <div class="card-body p-4 p-lg-5 bg-white">
                @php $img = $card->image; @endphp
                <div class="text-center mb-4">
                    <img src="{{ filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/'.$img) }}"
                         class="rounded-4 shadow-sm mb-2"
                         style="width: 130px; height: 130px; object-fit: contain; background:#f8f9fa;"
                         onerror="this.onerror=null;this.src='https://placehold.co/130x130?text=PokeCard';">
                    <p class="text-muted small mb-0">{{ $card->name }}</p>
                </div>

                <form action="{{ route('cards.update', $card->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-bold text-success small text-uppercase">Nama Pokemon</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-success text-success"><i class="bi bi-person-badge"></i></span>
                            <input type="text" name="name" class="form-control border-success shadow-none" value="{{ old('name', $card->name) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-success small text-uppercase">Tipe / Kategori</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-success text-success"><i class="bi bi-tag"></i></span>
                            <select name="category_id" class="form-select border-success shadow-none" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $card->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-success small text-uppercase">PSA Grade (1-10)</label>
                            <input type="number" name="psa" class="form-control border-success shadow-none" min="1" max="10" value="{{ old('psa', $card->psa) }}">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold text-success small text-uppercase">Harga (IDR)</label>
                            <input type="number" name="price" class="form-control border-success shadow-none" value="{{ old('price', $card->price) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-success small text-uppercase">Ganti Gambar (Opsional)</label>

                        <div class="input-group mb-2">
                            <span class="input-group-text bg-light border-success text-success"><i class="bi bi-link-45deg"></i></span>
                            <input type="url" name="image_url" class="form-control border-success shadow-none" value="{{ old('image_url', filter_var($img, FILTER_VALIDATE_URL) ? $img : '') }}" placeholder="Tempel URL gambar baru di sini">
                        </div>

                        <div class="text-center my-2 text-muted fw-bold small">--- ATAU ---</div>

                        <div class="border border-success border-2 border-dashed rounded-3 p-3 text-center bg-light">
                            <input type="file" name="image_file" class="form-control d-none" id="imageUpload" accept="image/*">
                            <label for="imageUpload" class="mb-0" style="cursor: pointer;">
                                <i class="bi bi-cloud-arrow-up text-success fs-3"></i>
                                <p class="mb-0 small text-success fw-bold">Klik untuk upload file baru</p>
                                <p id="fileNameDisplay" class="text-muted extra-small mb-0 text-truncate">Kosongkan jika tidak ingin ganti gambar</p>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between gap-2">
                        <a href="{{ route('cards.index') }}" class="btn btn-light px-4 fw-bold">Batal</a>
                        <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm" style="background-color: #2d6a4f;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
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
