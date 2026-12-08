@php $employee = $employee ?? null; @endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', $employee->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $employee->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jabatan</label>
        <input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan ?? '') }}" class="form-control @error('jabatan') is-invalid @enderror" placeholder="cth. System Engineer">
        @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Tim <span class="text-danger">*</span></label>
        <select name="tim" class="form-select @error('tim') is-invalid @enderror" required>
            @foreach (['PSI', 'AVIRO', 'Lainnya'] as $tim)
                <option value="{{ $tim }}" {{ old('tim', $employee->tim ?? '') === $tim ? 'selected' : '' }}>{{ $tim }}</option>
            @endforeach
        </select>
        @error('tim') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="aktif" {{ old('status', $employee->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status', $employee->status ?? '') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
