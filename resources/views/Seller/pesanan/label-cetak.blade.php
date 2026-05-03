<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Label Pengiriman #{{ $order->id }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Courier New', monospace; }
        body { background:white; }
        .label {
            width:100mm; border:2px solid #000; padding:8px;
            margin:20px auto; font-size:11px;
        }
        .label-header {
            display:flex; justify-content:space-between; align-items:center;
            border-bottom:1px solid #000; padding-bottom:6px; margin-bottom:6px;
        }
        .label-logo { font-size:16px; font-weight:900; }
        .label-type { font-size:13px; font-weight:700; }
        .resi-box { text-align:center; border:1px solid #000; padding:8px; margin-bottom:8px; }
        .resi-label { font-size:10px; margin-bottom:4px; }
        .resi-num { font-size:20px; font-weight:900; letter-spacing:2px; }
        .barcode { font-size:36px; letter-spacing:4px; text-align:center; margin:6px 0; font-family:'Libre Barcode 128', cursive; }
        .section { margin-bottom:8px; }
        .section-title { font-size:9px; font-weight:700; text-transform:uppercase; border-bottom:1px dashed #000; margin-bottom:4px; padding-bottom:2px; }
        .info-row { display:flex; gap:4px; margin-bottom:3px; }
        .info-label { font-size:9px; color:#555; min-width:60px; }
        .info-val { font-size:10px; font-weight:700; flex:1; }
        .footer { border-top:1px solid #000; padding-top:6px; font-size:9px; color:#555; text-align:center; }
        @media print {
            body { margin:0; }
            .no-print { display:none; }
            .label { margin:0; border:2px solid #000; }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128&display=swap" rel="stylesheet">
</head>
<body>

<div style="text-align:center; margin:20px 0;" class="no-print">
    <button onclick="window.print()" style="padding:10px 24px; background:#639922; color:white; border:none; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer;">
        🖨️ Cetak Label
    </button>
    <a href="{{ route('seller.pesanan.atur-pengiriman', $order->id) }}" style="display:inline-block; margin-left:12px; padding:10px 24px; border:1.5px solid #639922; color:#639922; border-radius:8px; font-size:14px; font-weight:700; text-decoration:none;">
        ← Kembali
    </a>
</div>

<div class="label">
    <div class="label-header">
        <div class="label-logo">AYU-NE</div>
        <div class="label-type">JNE Reguler</div>
    </div>

    <div class="resi-box">
        <div class="resi-label">No. Resi</div>
        <div class="resi-num">{{ $nomorResi }}</div>
        <div class="barcode">{{ $nomorResi }}</div>
    </div>

    <div class="section">
        <div class="section-title">Pengirim (Seller)</div>
        @php $store = \App\Models\Store::where('user_id', auth()->id())->with('addresses')->first(); @endphp
        <div class="info-row"><span class="info-label">Nama</span><span class="info-val">{{ $store?->nama_toko ?? auth()->user()->name }}</span></div>
        <div class="info-row"><span class="info-label">Alamat</span><span class="info-val">{{ $store?->addresses->first()?->alamat_lengkap ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Kota</span><span class="info-val">{{ $store?->addresses->first()?->kota ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">HP</span><span class="info-val">{{ $store?->nomor_hp ?? '-' }}</span></div>
    </div>

    <div class="section">
        <div class="section-title">Penerima (Pembeli)</div>
        <div class="info-row"><span class="info-label">Nama</span><span class="info-val">{{ $order->buyer->name ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Alamat</span><span class="info-val">{{ $order->alamat_pengiriman ?? '-' }}</span></div>
    </div>

    <div class="section">
        <div class="section-title">Isi Paket</div>
        @foreach($order->orderItems as $item)
        <div class="info-row">
            <span class="info-label">{{ $item->product->nama_produk ?? '-' }}</span>
            <span class="info-val">x{{ $item->quantity ?? 1 }}</span>
        </div>
        @endforeach
    </div>

    <div class="footer">
        No. Pesanan: #{{ $order->id }} · {{ $order->created_at->format('d/m/Y') }}<br>
        Penjual tidak perlu membayar ongkir ke kurir
    </div>
</div>

</body>
</html>