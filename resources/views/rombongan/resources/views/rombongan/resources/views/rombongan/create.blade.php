<h2>Tambah Data Rombongan</h2>

<form action="/rombongan/store" method="POST">
    @csrf

    <input type="text" name="nama_instansi" placeholder="Nama Instansi"><br><br>
    <input type="number" name="jumlah" placeholder="Jumlah"><br><br>
    <input type="text" name="kategori" placeholder="Kategori"><br><br>
    <input type="date" name="tanggal"><br><br>

    <select name="layanan">
        <option value="umum">Umum</option>
        <option value="anak">Anak</option>
        <option value="teater">Teater</option>
    </select><br><br>

    <button type="submit">Simpan</button>
</form>