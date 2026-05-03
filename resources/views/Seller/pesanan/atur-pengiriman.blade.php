<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <title>Atur Pengiriman - AYU-NE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --pk: #639922; --pk2: #4a7a1e; --pk-light: #eaf3de;
            --border: #c5e0a0; --text: #2d5016; --text2: #5a7a40;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { background:linear-gradient(180deg,#e8f5e0 0%,#f5fff5 100%); color:var(--text); min-height:100vh; }
        .wrap { max-width:680px; margin:0 auto; padding:30px 20px 60px; }

        .back-btn {
            display:inline-flex; align-items:center; gap:6px;
            font-size:13px; font-weight:600; color:var(--text2);
            text-decoration:none; margin-bottom:20px;
        }
        .back-btn:hover { color:var(--pk); }

        .page-title { font-size:22px; font-weight:800; margin-bottom:6px; }
        .page-sub { font-size:13px; color:var(--text2); margin-bottom:24px; }

        /* Order info card */
        .order-card {
            background:white; border:1px solid var(--border); border-radius:16px;
            padding:18px 20px; margin-bottom:20px;
        }
        .order-card-title { font-size:12px; font-weight:700; color:var(--text2); text-transform:uppercase; letter-spacing:.5px; margin-bottom:12px; }
        .order-item-row { display:flex; align-items:center; gap:12px; padding:8px 0; border-bottom:.5px solid #e8f3de; }
        .order-item-row:last-child { border-bottom:none; }
        .item-thumb {
            width:48px; height:48px; border-radius:10px; background:var(--pk-light);
            display:flex; align-items:center; justify-content:center;
            font-size:10px; color:var(--text2); overflow:hidden; flex-shrink:0;
        }
        .item-thumb img { width:100%; height:100%; object-fit:cover; }
        .item-name { font-size:13px; font-weight:600; }
        .item-qty { font-size:12px; color:var(--text2); margin-top:2px; }
        .item-price { margin-left:auto; font-size:13px; font-weight:700; flex-shrink:0; }
        .order-total-row { display:flex; justify-content:space-between; padding-top:12px; margin-top:4px; border-top:1px solid var(--border); }
        .order-total-label { font-size:13px; color:var(--text2); }
        .order-total-val { font-size:15px; font-weight:800; color:var(--pk); }

        /* Opsi pengiriman */
        .section-title { font-size:15px; font-weight:700; margin-bottom:14px; }

        .opsi-card {
            background:white; border:2px solid var(--border); border-radius:16px;
            padding:18px 20px; margin-bottom:12px; cursor:pointer;
            transition:all 0.2s; display:flex; align-items:flex-start; gap:14px;
        }
        .opsi-card:hover { border-color:var(--pk); }
        .opsi-card.selected { border-color:var(--pk); background:var(--pk-light); }

        .opsi-icon {
            width:44px; height:44px; border-radius:12px;
            background:var(--pk-light); display:flex; align-items:center;
            justify-content:center; flex-shrink:0;
        }
        .opsi-card.selected .opsi-icon { background:var(--pk); color:white; }
        .opsi-title { font-size:14px; font-weight:700; margin-bottom:4px; }
        .opsi-desc { font-size:12px; color:var(--text2); line-height:1.5; }
        .opsi-radio {
            margin-left:auto; flex-shrink:0;
            width:20px; height:20px; border-radius:50%;
            border:2px solid var(--border); display:flex; align-items:center; justify-content:center;
            transition:all 0.2s;
        }
        .opsi-card.selected .opsi-radio { border-color:var(--pk); background:var(--pk); }
        .opsi-radio-dot { width:8px; height:8px; border-radius:50%; background:white; display:none; }
        .opsi-card.selected .opsi-radio-dot { display:block; }

        /* Resi box (muncul kalau pilih counter) */
        .resi-box {
            background:white; border:1px solid var(--border); border-radius:16px;
            padding:24px 20px; margin-bottom:20px; text-align:center; display:none;
        }
        .resi-box.show { display:block; }
        .resi-label { font-size:12px; color:var(--text2); margin-bottom:8px; }
        .resi-number { font-size:28px; font-weight:800; color:var(--pk); letter-spacing:2px; margin-bottom:16px; }
        .resi-info { font-size:11px; color:var(--text2); line-height:1.6; background:var(--pk-light); border-radius:10px; padding:12px 16px; text-align:left; }

        .btn-cetak {
            display:inline-flex; align-items:center; gap:8px;
            padding:10px 22px; border:1.5px solid var(--pk);
            border-radius:10px; font-size:13px; font-weight:700;
            color:var(--pk); background:white; cursor:pointer;
            text-decoration:none; margin-top:14px; transition:all 0.2s;
        }
        .btn-cetak:hover { background:var(--pk-light); }

        /* Tombol konfirmasi */
        .btn-konfirmasi {
            width:100%; padding:15px; background:var(--pk);
            border:none; border-radius:14px; font-size:15px;
            font-weight:700; color:white; cursor:pointer;
            transition:background 0.2s; margin-top:8px;
        }
        .btn-konfirmasi:hover { background:var(--pk2); }
        .btn-konfirmasi:disabled { background:#c5e0a0; cursor:not-allowed; }

        /* Status berhasil */
        .success-box {
            background:white; border:1px solid var(--border); border-radius:16px;
            padding:32px 20px; text-align:center; display:none;
        }
        .success-box.show { display:block; }
        .success-icon { font-size:56px; margin-bottom:12px; }
        .success-title { font-size:18px; font-weight:800; margin-bottom:6px; }
        .success-sub { font-size:13px; color:var(--text2); margin-bottom:20px; line-height:1.6; }
        .btn-dashboard {
            display:inline-flex; align-items:center; gap:8px;
            padding:12px 28px; background:var(--pk); border-radius:12px;
            font-size:14px; font-weight:700; color:white; text-decoration:none;
        }
    </style>
</head>
<body>
<div class="wrap">

    <a href="{{ route('seller.pesanan.index') }}" class="back-btn">
        <iconify-icon icon="solar:arrow-left-linear" width="16"></iconify-icon>
        Kembali ke Pesanan
    </a>

    {{-- FORM SECTION (disembunyikan setelah berhasil) --}}
    <div id="formSection">
        <div class="page-title">Atur Pengiriman</div>
        <div class="page-sub">Pesanan #{{ $order->id }} · {{ $order->buyer->name ?? 'Pembeli' }}</div>

        {{-- Detail item --}}
        <div class="order-card">
            <div class="order-card-title">Detail Produk</div>
            @foreach($order->orderItems as $item)
                @php $prod = $item->product; @endphp
                <div class="order-item-row">
                    <div class="item-thumb">
                        @if($prod?->foto_utama)
                            <img src="{{ asset('storage/'.$prod->foto_utama) }}" alt="">
                        @else
                            <iconify-icon icon="solar:box-linear" width="22" style="color:var(--pk);"></iconify-icon>
                        @endif
                    </div>
                    <div>
                        <div class="item-name">{{ $prod->nama_produk ?? '-' }}</div>
                        <div class="item-qty">x{{ $item->quantity ?? 1 }}</div>
                    </div>
                    <div class="item-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                </div>
            @endforeach
            <div class="order-total-row">
                <span class="order-total-label">Total Pesanan</span>
                <span class="order-total-val">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Pilih opsi pengiriman --}}
        <div class="section-title">Pilih Metode Pengiriman</div>

        <div class="opsi-card" id="opsiCounter" onclick="pilihOpsi('counter')">
            <div class="opsi-icon">
                <iconify-icon icon="solar:buildings-linear" width="22" style="color:var(--pk);"></iconify-icon>
            </div>
            <div>
                <div class="opsi-title">Antar ke Counter</div>
                <div class="opsi-desc">Kamu mengantar paket ke kantor kurir terdekat. Nomor resi akan digenerate otomatis.</div>
            </div>
            <div class="opsi-radio"><div class="opsi-radio-dot"></div></div>
        </div>

        <div class="opsi-card" id="opsiPickup" onclick="pilihOpsi('pickup')">
            <div class="opsi-icon">
                <iconify-icon icon="solar:delivery-linear" width="22" style="color:var(--pk);"></iconify-icon>
            </div>
            <div>
                <div class="opsi-title">Pickup (Kurir Jemput)</div>
                <div class="opsi-desc">Kurir akan datang ke alamat tokomu untuk mengambil paket.</div>
            </div>
            <div class="opsi-radio"><div class="opsi-radio-dot"></div></div>
        </div>

        {{-- Resi box (muncul kalau pilih counter) --}}
        <div class="resi-box" id="resiBox">
            <div class="resi-label">No. Resi JNE Reguler</div>
            <div class="resi-number" id="nomorResi">{{ $nomorResi }}</div>
            <div class="resi-info">
                📦 Cetak dan tempelkan label pengiriman ke paketmu.<br>
                📍 Drop off di kantor agen JNE yang terletak di kecamatan yang sama dengan alamat tokomu.<br>
                💡 Mohon tidak membayar biaya pengiriman apapun saat drop off.
            </div>
            <a href="{{ route('seller.pesanan.cetak-label', $order->id) }}" target="_blank" class="btn-cetak">
                <iconify-icon icon="solar:printer-linear" width="16"></iconify-icon>
                Cetak Label
            </a>
        </div>

        <button class="btn-konfirmasi" id="btnKonfirmasi" disabled onclick="konfirmasi()">
            Konfirmasi Pengiriman
        </button>
    </div>

    {{-- SUCCESS SECTION --}}
    <div class="success-box" id="successSection">
        <div class="success-icon">🚚</div>
        <div class="success-title">Pesanan Sedang Dikirim!</div>
        <div class="success-sub">
            Status pesanan sudah diupdate ke <strong>Sedang Dikirim</strong>.<br>
            Pesanan akan segera diselesaikan secara otomatis.
        </div>
        <a href="{{ route('seller.pesanan.index') }}" class="btn-dashboard">
            <iconify-icon icon="solar:list-check-linear" width="16"></iconify-icon>
            Lihat Semua Pesanan
        </a>
    </div>

</div>

<script>
    const csrfToken = '{{ csrf_token() }}';
    const orderId   = {{ $order->id }};
    let opsiDipilih = null;

    function pilihOpsi(opsi) {
        opsiDipilih = opsi;

        document.getElementById('opsiCounter').classList.toggle('selected', opsi === 'counter');
        document.getElementById('opsiPickup').classList.toggle('selected', opsi === 'pickup');

        // Tampilkan resi box kalau pilih counter
        document.getElementById('resiBox').classList.toggle('show', opsi === 'counter');

        document.getElementById('btnKonfirmasi').disabled = false;
    }

    async function konfirmasi() {
        const btn = document.getElementById('btnKonfirmasi');
        btn.disabled = true;
        btn.innerHTML = '<iconify-icon icon="ph:spinner-gap-bold" width="18" style="animation:spin 1s linear infinite;vertical-align:middle;"></iconify-icon> Memproses...';

        try {
            const res = await fetch('{{ route("seller.pesanan.kirim", $order->id) }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ metode: opsiDipilih, nomor_resi: document.getElementById('nomorResi')?.textContent ?? '' })
            });

            const data = await res.json();
            if (data.success) {
                document.getElementById('formSection').style.display = 'none';
                document.getElementById('successSection').classList.add('show');

                // Auto selesai setelah 60 detik (background, tidak ditampilkan ke user)
                setTimeout(async () => {
                    await fetch('{{ route("seller.pesanan.selesai", $order->id) }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                }, 60000);
            } else {
                alert('Gagal: ' + (data.message ?? 'Terjadi kesalahan'));
                btn.disabled = false;
                btn.textContent = 'Konfirmasi Pengiriman';
            }
        } catch (e) {
            alert('Terjadi kesalahan, coba lagi.');
            btn.disabled = false;
            btn.textContent = 'Konfirmasi Pengiriman';
        }
    }
</script>
<style>
    @keyframes spin { from { transform:rotate(0deg); } to { transform:rotate(360deg); } }
</style>
</body>
</html>