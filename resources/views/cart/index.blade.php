<x-app-layout>

    <h1>Keranjang Belanja</h1>

    @if (session('sukses'))
        <div>
            {{ session('sukses') }}
        </div>
    @endif

    <a href="/produk">Kembali ke Produk</a>

    @if (count($cart) > 0)

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($cart as $id => $item)
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ $item['harga'] }}</td>
                        <td>{{ $item['qty'] }}</td>
                        <td>
                            {{ $item['harga'] * $item['qty'] }}
                        </td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Total Belanja: Rp {{ number_format($total, 0, ',', '.') }}</h3>
@php
    $pesan = "Halo, saya ingin memesan:\n";

    foreach ($cart as $item) {
        $pesan .= "- {$item['nama']} x{$item['qty']} = Rp "
            . number_format($item['harga'] * $item['qty'], 0, ',', '.')
            . "\n";
    }

    $pesan .= "\nTotal: Rp " . number_format($total, 0, ',', '.');

    $waLink = "https://wa.me/62895601338660?text=" . urlencode($pesan);
@endphp

<a href="{{ $waLink }}" target="_blank">
    📱 Checkout via WhatsApp
</a>
        <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit">
                Kosongkan Keranjang
            </button>
        </form>

    @else
        <p>Keranjang masih kosong.</p>
    @endif

</x-app-layout>