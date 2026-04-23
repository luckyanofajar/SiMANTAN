<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Alat - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; padding: 40px; }
        .card { background: white; max-width: 600px; margin: auto; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        h2 { color: #166534; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        input { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd; }
        .btn { padding: 10px 18px; background: #16a34a; color: white; border: none; border-radius: 8px; cursor: pointer; }
        .btn-back { display: inline-block; margin-top: 10px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Alat</h2>

    <form method="POST" action="{{ route('alat.update', $alat->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Alat</label>
            <input type="text" name="kode_alat" value="{{ $alat->kode_alat }}" required>
        </div>

        <div class="form-group">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" required>
        </div>

        <div class="form-group">
            <label>Merk</label>
            <input type="text" name="merk" value="{{ $alat->merk }}" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori" value="{{ $alat->kategori }}" required>
        </div>

        <div class="form-group">
            <label>Spesifikasi</label>
            <input type="text" name="spesifikasi" value="{{ $alat->spesifikasi }}">
        </div>

        <div class="form-group">
            <label>Harga Sewa per Hari</label>
            <input type="number" name="harga_sewa_per_hari" value="{{ $alat->harga_sewa_per_hari }}" required>
        </div>

        <button type="submit" class="btn">Update</button>
    </form>

    <a href="{{ route('alat.index') }}" class="btn-back">← Kembali</a>
</div>

</body>
</html>