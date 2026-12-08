<x-app-layout>

    <h1>Katalog Produk</h1>

    @if (session('sukses'))
        <div>
            {{ session('sukses') }}
        </div>
    @endif

<a href="/produk/create">+ Tambah Produk</a>
<form action="{{ route('produk.index') }}" method="GET" style="margin-bottom:20px;">
    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari produk..."
        style="padding:8px; width:300px;"
    >

    <button type="submit" style="padding:8px 15px;">
        Cari
    </button>

    @if (request('q'))
        <a href="{{ route('produk.index') }}">Reset</a>
    @endif
</form>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($produks as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    @if($p->gambar)
                        <img src="{{ asset('storage/' . $p->gambar) }}"
                             width="70"
                            alt="Gambar Produk">
                    @else
                        Belum ada gambar
                    @endif
</td>

<td>{{ $p->nama_produk }}</td>
                <td>{{ $p->kategori->nama ?? '-' }}</td>
                <td>{{ $p->harga }}</td>
                <td>{{ $p->stok }}</td>

                <td>
                    <form action="{{ route('cart.add', $p->id) }}" method="POST">
                        @csrf
                        <button type="submit">
                            Masukkan ke Keranjang
                        </button>
                    </form>
                    <a href="/produk/{{ $p->id }}/edit">
                        Edit
                    </a>

                    <form action="/produk/{{ $p->id }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada produk.</td>
            </tr>
        @endforelse
    </tbody>
</table>
<div style="margin-top:20px;">
    {{ $produks->links() }}
</div>

</x-app-layout>