<form     method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>Nama</label>
        {{-- Ubah name menjadi "nama" agar sesuai dengan $request->nama di controller --}}
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" required
            value="{{ old('nama', $category->name ?? '') }}">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mt-2">
        <label>Kode</label>
        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
            value="{{ old('kode', $category->code ?? '') }}" required>
        @error('kode')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary mt-3">Submit</button>
</form>