<h2>Data Rombongan</h2>

<table border="1">
    <tr>
        <th>Tanggal</th>
        <th>Instansi</th>
        <th>Jumlah</th>
        <th>Layanan</th>
        <th>Sesi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->tanggal }}</td>
        <td>{{ $d->instansi }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>{{ $d->layanan }}</td>
        <td>{{ $d->sesi }}</td>
    </tr>
    @endforeach
</table>