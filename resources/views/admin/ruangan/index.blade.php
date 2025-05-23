@extends('adminlte::page')

@section('title', 'Data Ruangan')

@section('content_header')
    <h1>Data Ruangan</h1>
@stop

@section('content')
    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Button tambah -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalTambah">Tambah Ruangan</button>

    <!-- Tabel -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kapasitas</th>
                <th>Deskripsi</th>
                <th>Fasilitas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($data as $ruangan)
            <tr>
                <td>{{ $ruangan->nama }}</td>
                <td>{{ $ruangan->kapasitas }}</td>
                <td>{{ $ruangan->deskripsi }}</td>
                <td>{{ $ruangan->fasilitas }}</td>
                <td>
                    <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $ruangan->id }}">Edit</button>
                    <form action="{{ route('ruangan.destroy', $ruangan->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="modalEdit{{ $ruangan->id }}" tabindex="-1">
              <div class="modal-dialog">
                <form method="POST" action="{{ route('ruangan.update', $ruangan->id) }}">
                    @csrf @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="modal-title">Edit Ruangan</h5></div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control" value="{{ $ruangan->nama }}">
                            </div>
                            <div class="form-group">
                                <label>Kapasitas</label>
                                <input type="number" name="kapasitas" class="form-control" value="{{ $ruangan->kapasitas }}">
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control">{{ $ruangan->deskripsi }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Fasilitas</label>
                                <input type="text" name="fasilitas" class="form-control" value="{{ $ruangan->fasilitas }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
              </div>
            </div>
        @endforeach
        </tbody>
    </table>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
      <div class="modal-dialog">
        <form method="POST" action="{{ route('ruangan.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Tambah Ruangan</h5></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Fasilitas</label>
                        <input type="text" name="fasilitas" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
      </div>
    </div>
@stop
