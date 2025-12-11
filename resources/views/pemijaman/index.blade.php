<table border="1">
<tr>
  <th>No</th>
  <th>Nama Peminjam</th>
  <th>Barang</th>
  <th>Jumlah</th>
  <th>Tanggal Pinjam</th>
  <th>Tanggal Kembali</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>
@foreach($pinjam as $p)
<tr>
  <td>{{ $loop->iteration }}</td>
  <td>{{ $p->nama_peminjam }}</td>
  <td>{{ $p->nama_barang }}</td>
  <td>{{ $p->jumlah_barang }}</td>
  <td>{{ $p->tanggal_pinjam }}</td>
  <td>{{ $p->tanggal_kembali }}</td>
  <td>{{ $p->status }}</td>
  <td>
    <form method="POST" action="/peminjaman/{{ $p->id }}/approve">
      @csrf <button type="submit">Approve</button>
    </form>
    <form method="POST" action="/peminjaman/{{ $p->id }}/decline">
      @csrf <button type="submit">Decline</button>
    </form>
  </td>
</tr>
@endforeach
</table>
