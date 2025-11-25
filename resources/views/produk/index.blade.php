@extends('layout.app')

@section('judulpage', 'Daftar Produk')

@section('konten')
    <h3>Daftar Produk</h3>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
    @foreach ($produk as $item)
    <tr>
        <th scope="row">{{ $loop->iteration }}</th>
        <td>{{ $item['nama'] }}</td>
        <td>{{ $item['deskripsi'] }}</td>
        <td class="text-end fw-bold text-success">{{ $item['harga'] }}</td>
    </tr>
    @endforeach
</tbody>
    </table>
@endsection


