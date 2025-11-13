<x-layouts.app title="Tambah Jadwal Periksa Dokter">
    <!-- ALERT FLASH MESSAGE -->
    <div class="container-fluid px-4 mt-4">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h1 class="mb-4">Tambah Jadwal Periksa</h1>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('jadwal-periksa.store') }}" method="POST">
                            @csrf

                            <!-- Pilih Dokter -->
                            <div class="form-group mb-3">
                                <label for="id_dokter" class="form-label">Dokter</label>
                                <select name="id_dokter" id="id_dokter"
                                    class="form-select @error('id_dokter') is-invalid @enderror" required>
                                    <option value="">Pilih Dokter</option>
                                    @foreach ($dokters as $dokter)
                                        <option value="{{ $dokter->id }}"
                                            {{ old('id_dokter') == $dokter->id ? 'selected' : '' }}>
                                            {{ $dokter->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_dokter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Pilih Poli -->
                            <div class="form-group mb-3">
                                <label for="id_poli" class="form-label">Poli</label>
                                <select name="id_poli" id="id_poli"
                                    class="form-select @error('id_poli') is-invalid @enderror" required>
                                    <option value="">Pilih Poli</option>
                                    @foreach ($polis as $poli)
                                        <option value="{{ $poli->id }}"
                                            {{ old('id_poli') == $poli->id ? 'selected' : '' }}>
                                            {{ $poli->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_poli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Hari -->
                            <div class="form-group mb-3">
                                <label for="hari" class="form-label">Hari</label>
                                <select name="hari" id="hari"
                                    class="form-select @error('hari') is-invalid @enderror" required>
                                    <option value="">Pilih Hari</option>
                                    @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                                        <option value="{{ $day }}" {{ old('hari') == $day ? 'selected' : '' }}>
                                            {{ $day }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jam Mulai -->
                            <div class="form-group mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai" id="jam_mulai"
                                    class="form-control @error('jam_mulai') is-invalid @enderror"
                                    value="{{ old('jam_mulai') }}" required>
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jam Selesai -->
                            <div class="form-group mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai" id="jam_selesai"
                                    class="form-control @error('jam_selesai') is-invalid @enderror"
                                    value="{{ old('jam_selesai') }}" required>
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                                <a href="{{ route('jadwal-periksa.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
