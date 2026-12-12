<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Menu</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 18px; margin: 0; color: #008c15; }
        .sub { color: #666; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #008c15; color: #fff; padding: 6px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        .r { text-align: right; }
        .summary { margin-top: 14px; }
        .summary td { border: none; padding: 2px 0; }
    </style>
</head>
<body>
    <h1>Laporan Data Menu / Produk</h1>
    <div class="sub">{{ $profile->name }} &middot; Dicetak: {{ $printedAt }}</div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th>Nama Menu</th>
                <th style="width:14%">Kategori</th>
                <th style="width:16%" class="r">Harga</th>
                <th style="width:12%" class="r">Kalori</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $i => $m)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->category }}</td>
                    <td class="r">Rp {{ number_format($m->price, 0, ',', '.') }}</td>
                    <td class="r">{{ $m->calories }} kcal</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary" style="width:50%">
        <tr><td>Total menu</td><td>: {{ $menus->count() }}</td></tr>
        <tr><td>Harga rata-rata</td><td>: Rp {{ number_format($menus->avg('price') ?? 0, 0, ',', '.') }}</td></tr>
        <tr><td>Harga termurah</td><td>: Rp {{ number_format($menus->min('price') ?? 0, 0, ',', '.') }}</td></tr>
        <tr><td>Harga termahal</td><td>: Rp {{ number_format($menus->max('price') ?? 0, 0, ',', '.') }}</td></tr>
    </table>
</body>
</html>
