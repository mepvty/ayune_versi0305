<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <title>Keuangan Toko - AYU-NE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --pk:#639922; --pk2:#4a7a1e; --pk-light:#eaf3de; --border:#c5e0a0; --text:#2d5016; --text2:#5a7a40; }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { background:linear-gradient(180deg,#e8f5e0 0%,#f5fff5 50%,#e8f5e0 100%); color:var(--text); }
        .page { max-width:1100px; margin:0 auto; padding:30px 40px 80px; }
        .breadcrumb { font-size:12px; color:var(--text2); margin-bottom:4px; }
        .breadcrumb a { color:var(--pk); text-decoration:none; }
        .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .page-title { font-size:24px; font-weight:800; }
        .page-title span { color:var(--pk); }
        .btn-back { display:inline-flex; align-items:center; gap:6px; padding:9px 18px; border:1.5px solid var(--border); border-radius:10px; font-size:13px; font-weight:600; color:var(--text2); background:white; text-decoration:none; transition:all 0.2s; }
        .btn-back:hover { border-color:var(--pk); color:var(--pk); }
        .alert { padding:12px 18px; border-radius:12px; font-size:13px; font-weight:500; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
        .alert-success { background:#e6f4d7; border:1px solid #a5d16a; color:#2d5016; }
        .alert-error { background:#fee2e2; border:1px solid #f87171; color:#7f1d1d; }
        .saldo-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:24px; }
        .saldo-card { background:white; border:1px solid var(--border); border-radius:16px; padding:22px; box-shadow:0 2px 12px rgba(99,153,34,0.06); }
        .saldo-card.highlight { background:linear-gradient(135deg,#e6f3de 0%,#a5d79184 50%,#e6f3de 100%); border-color:#7aab3a; }
        .saldo-num { font-size:24px; font-weight:800; color:var(--text); line-height:1; margin-bottom:4px; }
        .saldo-lbl { font-size:11px; color:var(--text2); font-weight:500; }
        .saldo-sub { font-size:10px; color:#668545; margin-top:4px; }
        .two-col { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:24px; }
        .card { background:white; border:1px solid var(--border); border-radius:16px; box-shadow:0 2px 12px rgba(99,153,34,0.06); overflow:hidden; }
        .card-header { padding:16px 22px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; }
        .card-title { font-size:14px; font-weight:700; }
        .card-body { padding:20px 22px; }
        .rekening-item { display:flex; align-items:center; gap:12px; padding:12px 14px; border:1px solid var(--border); border-radius:12px; margin-bottom:10px; background:#fafff6; }
        .rekening-item.primary { border-color:#7aab3a; background:var(--pk-light); }
        .rekening-logo { width:40px; height:40px; border-radius:10px; background:white; border:1px solid var(--border); display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
        .rekening-info { flex:1; min-width:0; }
        .rekening-provider { font-size:13px; font-weight:700; }
        .rekening-nomor { font-size:12px; color:var(--text2); margin-top:1px; }
        .rekening-pemilik { font-size:11px; color:#9ab87a; margin-top:1px; }
        .badge { font-size:10px; font-weight:600; padding:2px 8px; border-radius:20px; flex-shrink:0; }
        .badge-primary { background:#639922; color:white; }
        .badge-bank { background:#dbeafe; color:#1e40af; }
        .badge-ewallet { background:#f3e8ff; color:#7c3aed; }
        .btn-hapus { background:none; border:1px solid #fca5a5; color:#ef4444; border-radius:8px; padding:5px 10px; font-size:11px; font-weight:600; cursor:pointer; transition:all 0.2s; flex-shrink:0; }
        .btn-hapus:hover { background:#fee2e2; }
        .btn-tambah { display:flex; align-items:center; gap:5px; padding:7px 14px; background:linear-gradient(135deg,#639922,#4a7a1e); color:white; border:none; border-radius:10px; font-size:11px; font-weight:700; font-family:inherit; cursor:pointer; text-decoration:none; }
        .saldo-box { background:linear-gradient(135deg,#e6f3de,#c8e8a8); border:1px solid #7aab3a; border-radius:12px; padding:16px 18px; margin-bottom:18px; text-align:center; }
        .saldo-box-label { font-size:11px; font-weight:600; color:var(--text2); margin-bottom:4px; }
        .saldo-box-amount { font-size:26px; font-weight:800; color:var(--text); }
        .rek-radio-item { display:flex; align-items:center; gap:12px; padding:10px 14px; border:1.5px solid var(--border); border-radius:10px; cursor:pointer; margin-bottom:8px; background:white; transition:border 0.2s; }
        .rek-radio-item:hover { border-color:var(--pk); }
        .rek-radio-item input[type=radio] { accent-color:var(--pk); width:16px; height:16px; flex-shrink:0; }
        .rek-radio-logo { width:36px; height:36px; border-radius:8px; background:var(--pk-light); display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
        .rek-radio-info { flex:1; }
        .rek-radio-provider { font-size:12px; font-weight:700; }
        .rek-radio-nomor { font-size:11px; color:var(--text2); }
        .form-group { margin-bottom:14px; }
        .form-label { font-size:12px; font-weight:600; color:var(--text2); margin-bottom:6px; display:block; }
        .form-control { width:100%; padding:10px 14px; border:1.5px solid var(--border); border-radius:10px; font-size:13px; font-family:inherit; color:var(--text); outline:none; transition:border 0.2s; }
        .form-control:focus { border-color:var(--pk); }
        .info-h1 { background:#f0fdf4; border:1px solid #86efac; border-radius:10px; padding:10px 14px; font-size:12px; color:#166534; display:flex; align-items:center; gap:8px; margin-top:14px; }
        .btn-submit { width:100%; padding:12px; background:linear-gradient(135deg,#639922,#4a7a1e); color:white; border:none; border-radius:12px; font-size:13px; font-weight:700; font-family:inherit; cursor:pointer; transition:all 0.2s; margin-top:14px; }
        .btn-submit:hover { opacity:0.9; }
        .btn-submit:disabled { opacity:0.4; cursor:not-allowed; }
        .warn-box { border-radius:12px; padding:16px; text-align:center; font-size:12px; }
        .warn-orange { background:#fff7ed; border:1px solid #fed7aa; color:#92400e; }
        .warn-green { background:#f0fdf4; border:1px solid #86efac; color:#166534; }
        .riwayat-card { background:white; border:1px solid var(--border); border-radius:16px; box-shadow:0 2px 12px rgba(99,153,34,0.06); overflow:hidden; margin-bottom:24px; }
        .riwayat-header { padding:18px 22px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; }
        .riwayat-title { font-size:15px; font-weight:700; }
        .trx-row { display:flex; align-items:center; gap:14px; padding:14px 22px; border-bottom:0.5px solid #e8f3de; transition:background 0.15s; }
        .trx-row:last-child { border-bottom:none; }
        .trx-row:hover { background:#f9fdf5; }
        .trx-icon { width:40px; height:40px; border-radius:10px; background:var(--pk-light); display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
        .trx-main { flex:1; min-width:0; }
        .trx-buyer { font-size:13px; font-weight:600; }
        .trx-produk { font-size:11px; color:var(--text2); margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .trx-tanggal { font-size:10px; color:#9ab87a; margin-top:2px; }
        .trx-amount { font-size:14px; font-weight:700; color:#2d6a2d; flex-shrink:0; }
        .wd-row { display:flex; align-items:center; gap:14px; padding:14px 22px; border-bottom:0.5px solid #e8f3de; }
        .wd-row:last-child { border-bottom:none; }
        .wd-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
        .wd-icon.pending { background:#fef9c3; }
        .wd-icon.diproses { background:#dbeafe; }
        .wd-icon.selesai { background:#dcfce7; }
        .wd-icon.ditolak { background:#fee2e2; }
        .wd-main { flex:1; }
        .wd-rek { font-size:13px; font-weight:600; }
        .wd-nomor { font-size:11px; color:var(--text2); margin-top:1px; }
        .wd-tgl { font-size:10px; color:#9ab87a; margin-top:1px; }
        .wd-right { text-align:right; flex-shrink:0; }
        .wd-amount { font-size:14px; font-weight:700; }
        .wd-status { font-size:10px; font-weight:600; padding:2px 8px; border-radius:20px; display:inline-block; margin-top:3px; }
        .status-pending { background:#fef9c3; color:#854d0e; }
        .status-diproses { background:#dbeafe; color:#1e40af; }
        .status-selesai { background:#dcfce7; color:#166534; }
        .status-ditolak { background:#fee2e2; color:#991b1b; }
        .empty-state { text-align:center; padding:36px 20px; }
        .empty-text { font-size:14px; font-weight:600; margin-top:10px; }
        .empty-sub { font-size:12px; color:var(--text2); margin-top:4px; }
        .pagination-wrap { display:flex; justify-content:center; margin-top:24px; }
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:999; align-items:center; justify-content:center; }
        .modal-overlay.open { display:flex; }
        .modal-box { background:white; border-radius:20px; width:100%; max-width:460px; max-height:90vh; overflow-y:auto; padding:28px; box-shadow:0 20px 60px rgba(0,0,0,0.2); margin:16px; }
        .modal-title { font-size:17px; font-weight:800; margin-bottom:20px; display:flex; align-items:center; gap:8px; }
        .modal-close { margin-left:auto; background:none; border:none; cursor:pointer; color:var(--text2); font-size:20px; line-height:1; padding:2px 6px; }
        .tipe-toggle { display:flex; gap:8px; margin-bottom:16px; }
        .tipe-btn { flex:1; padding:10px; border:1.5px solid var(--border); border-radius:10px; background:white; font-size:12px; font-weight:600; color:var(--text2); cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; font-family:inherit; transition:all 0.2s; }
        .tipe-btn.active { border-color:var(--pk); background:var(--pk-light); color:var(--pk); }
        select.form-control { appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%235a7a40' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 14px center; padding-right:36px; }
        .checkbox-row { display:flex; align-items:center; gap:8px; font-size:12px; color:var(--text2); margin-bottom:14px; }
        .checkbox-row input { width:15px; height:15px; accent-color:var(--pk); }
        @media(max-width:768px) { .page{padding:20px 16px 60px;} .saldo-grid{grid-template-columns:1fr;} .two-col{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<div class="page">

    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('profil') }}">Profil</a> /
                <a href="{{ route('seller.dashboard') }}">Dashboard Penjual</a> /
                Keuangan
            </div>
            <div class="page-title">Keuangan <span>Toko</span></div>
        </div>
        <a href="{{ route('seller.dashboard') }}" class="btn-back">
            <iconify-icon icon="solar:arrow-left-linear" width="15"></iconify-icon>
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <iconify-icon icon="solar:check-circle-bold" width="18"></iconify-icon>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            <iconify-icon icon="solar:close-circle-bold" width="18"></iconify-icon>
            {{ session('error') }}
        </div>
    @endif

    {{-- SALDO CARDS --}}
    <div class="saldo-grid">
        <div class="saldo-card highlight">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
                <div class="saldo-num">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                <iconify-icon icon="solar:wallet-money-bold" width="38" style="color:#639922;opacity:0.5;"></iconify-icon>
            </div>
            <div class="saldo-lbl">Total Pendapatan</div>
            <div class="saldo-sub">Dari {{ $jumlahTransaksi }} transaksi selesai</div>
        </div>
        <div class="saldo-card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
                <div class="saldo-num">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                <iconify-icon icon="solar:calendar-bold" width="38" style="color:#639922;opacity:0.5;"></iconify-icon>
            </div>
            <div class="saldo-lbl">Pendapatan Bulan Ini</div>
            <div class="saldo-sub">{{ now()->isoFormat('MMMM Y') }}</div>
        </div>
        <div class="saldo-card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
                <div class="saldo-num" style="color:#639922;">Rp {{ number_format($saldoDapatDitarik, 0, ',', '.') }}</div>
                <iconify-icon icon="solar:transfer-horizontal-bold" width="38" style="color:#639922;opacity:0.5;"></iconify-icon>
            </div>
            <div class="saldo-lbl">Saldo Dapat Ditarik</div>
            <div class="saldo-sub">Pending diproses: Rp {{ number_format($pendingIncome, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- REKENING & TARIK DANA --}}
    <div class="two-col">

        {{-- Rekening Tersimpan --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <iconify-icon icon="solar:card-bold" width="15" style="color:var(--pk);vertical-align:-2px;margin-right:5px;"></iconify-icon>
                    Rekening Tersimpan
                </div>
                <button class="btn-tambah" onclick="openModal('modalRekening')">
                    <iconify-icon icon="solar:add-circle-bold" width="14"></iconify-icon>
                    Tambah
                </button>
            </div>
            <div class="card-body">
                @if($rekeningList->isEmpty())
                    <div class="empty-state" style="padding:24px 10px;">
                        <iconify-icon icon="solar:card-bold" width="40" style="color:var(--border);"></iconify-icon>
                        <div class="empty-text" style="font-size:13px;">Belum ada rekening</div>
                        <div class="empty-sub">Tambah rekening bank atau e-wallet untuk bisa tarik dana</div>
                    </div>
                @else
                    @foreach($rekeningList as $rek)
                        @php
                            $emoji = match(strtolower($rek->provider)) {
                                'gopay'=>'💚','ovo'=>'💜','dana'=>'💙',
                                'shopeepay'=>'🧡','linkaja'=>'❤️',
                                default=> $rek->tipe==='ewallet' ? '📱' : '🏦'
                            };
                        @endphp
                        <div class="rekening-item {{ $rek->is_primary ? 'primary' : '' }}">
                            <div class="rekening-logo">{{ $emoji }}</div>
                            <div class="rekening-info">
                                <div class="rekening-provider">{{ $rek->provider }}</div>
                                <div class="rekening-nomor">{{ $rek->nomor_rekening }}</div>
                                <div class="rekening-pemilik">{{ $rek->nama_pemilik }}</div>
                            </div>
                            <span class="badge {{ $rek->tipe==='bank' ? 'badge-bank' : 'badge-ewallet' }}">
                                {{ strtoupper($rek->tipe) }}
                            </span>
                            @if($rek->is_primary)
                                <span class="badge badge-primary">Utama</span>
                            @endif
                            <form method="POST" action="{{ route('seller.keuangan.rekening.destroy', $rek) }}"
                                  onsubmit="return confirm('Hapus rekening ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Tarik Dana --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <iconify-icon icon="solar:transfer-horizontal-bold" width="15" style="color:var(--pk);vertical-align:-2px;margin-right:5px;"></iconify-icon>
                    Tarik Dana
                </div>
            </div>
            <div class="card-body">
                <div class="saldo-box">
                    <div class="saldo-box-label">Saldo Tersedia untuk Ditarik</div>
                    <div class="saldo-box-amount">Rp {{ number_format($saldoDapatDitarik, 0, ',', '.') }}</div>
                </div>

                @if($rekeningList->isEmpty())
                    <div class="warn-box warn-orange">
                        <iconify-icon icon="solar:danger-triangle-bold" width="22" style="display:block;margin:0 auto 6px;"></iconify-icon>
                        Tambahkan rekening terlebih dahulu<br>sebelum bisa menarik dana.
                    </div>
                @elseif($saldoDapatDitarik <= 0)
                    <div class="warn-box warn-green">
                        <iconify-icon icon="solar:wallet-bold" width="22" style="display:block;margin:0 auto 6px;"></iconify-icon>
                        Belum ada saldo yang bisa ditarik saat ini.
                    </div>
                @else
                    <form method="POST" action="{{ route('seller.keuangan.withdraw') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Pilih Rekening Tujuan</label>
                            @foreach($rekeningList as $rek)
                                @php
                                    $emoji = match(strtolower($rek->provider)) {
                                        'gopay'=>'💚','ovo'=>'💜','dana'=>'💙',
                                        'shopeepay'=>'🧡','linkaja'=>'❤️',
                                        default=> $rek->tipe==='ewallet' ? '📱' : '🏦'
                                    };
                                @endphp
                                <label class="rek-radio-item">
                                    <input type="radio" name="bank_account_id" value="{{ $rek->id }}"
                                        {{ $rek->is_primary ? 'checked' : '' }} required>
                                    <div class="rek-radio-logo">{{ $emoji }}</div>
                                    <div class="rek-radio-info">
                                        <div class="rek-radio-provider">
                                            {{ $rek->provider }}
                                            @if($rek->is_primary)
                                                <span class="badge badge-primary" style="margin-left:4px;">Utama</span>
                                            @endif
                                        </div>
                                        <div class="rek-radio-nomor">{{ $rek->nomor_rekening }} · {{ $rek->nama_pemilik }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <div class="form-group">
                            <label class="form-label">Jumlah Penarikan</label>
                            <input type="number" name="jumlah" class="form-control"
                                   placeholder="Min. Rp 10.000"
                                   min="10000" max="{{ $saldoDapatDitarik }}" required>
                        </div>

                        <div class="info-h1">
                            <iconify-icon icon="solar:clock-circle-bold" width="16"></iconify-icon>
                            Dana masuk dalam <strong style="margin:0 3px;">H+1 hari kerja</strong> setelah diproses.
                        </div>

                        <button type="submit" class="btn-submit">
                            <iconify-icon icon="solar:transfer-horizontal-bold" width="15" style="vertical-align:-2px;margin-right:5px;"></iconify-icon>
                            Ajukan Penarikan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- RIWAYAT PENARIKAN --}}
    @if($riwayatWithdrawal->isNotEmpty())
    <div class="riwayat-card">
        <div class="riwayat-header">
            <div class="riwayat-title">
                <iconify-icon icon="solar:history-bold" width="15" style="color:var(--pk);vertical-align:-2px;margin-right:5px;"></iconify-icon>
                Riwayat Penarikan
            </div>
            <span style="font-size:12px;color:var(--text2);">{{ $riwayatWithdrawal->count() }} terakhir</span>
        </div>
        @foreach($riwayatWithdrawal as $wd)
            @php
                $wdIcon = match($wd->status) {
                    'pending'=>'⏳','diproses'=>'🔄','selesai'=>'✅','ditolak'=>'❌',default=>'⏳'
                };
            @endphp
            <div class="wd-row">
                <div class="wd-icon {{ $wd->status }}">{{ $wdIcon }}</div>
                <div class="wd-main">
                    <div class="wd-rek">{{ $wd->bankAccount?->provider ?? '-' }}</div>
                    <div class="wd-nomor">{{ $wd->bankAccount?->nomor_rekening ?? '-' }} · {{ $wd->bankAccount?->nama_pemilik ?? '' }}</div>
                    <div class="wd-tgl">{{ $wd->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div class="wd-right">
                    <div class="wd-amount">-Rp {{ number_format($wd->jumlah, 0, ',', '.') }}</div>
                    <span class="wd-status status-{{ $wd->status }}">{{ ucfirst($wd->status) }}</span>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="riwayat-card">
        <div class="riwayat-header">
            <div class="riwayat-title">Riwayat Transaksi Penjualan</div>
            <span style="font-size:12px;color:var(--text2);">{{ $riwayatTransaksi->total() }} transaksi</span>
        </div>
        @if($riwayatTransaksi->isEmpty())
            <div class="empty-state">
                <iconify-icon icon="solar:wallet-money-bold" width="48" style="color:var(--border);"></iconify-icon>
                <div class="empty-text">Belum ada transaksi selesai</div>
                <div class="empty-sub">Pendapatan dari pesanan selesai akan muncul di sini</div>
            </div>
        @else
            @foreach($riwayatTransaksi as $trx)
                @php
                    $firstItem = $trx->orderItems->first();
                    $product   = $firstItem?->product;
                    $buyerName = $trx->buyer->name ?? 'Pembeli';
                    $itemCount = $trx->orderItems->count();
                @endphp
                <div class="trx-row">
                    <div class="trx-icon">✅</div>
                    <div class="trx-main">
                        <div class="trx-buyer">{{ $buyerName }}</div>
                        <div class="trx-produk">
                            {{ $product->nama_produk ?? '-' }}
                            @if($itemCount > 1)
                                <span style="color:var(--pk);font-weight:600;">+{{ $itemCount-1 }} lainnya</span>
                            @endif
                        </div>
                        <div class="trx-tanggal">{{ $trx->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <div class="trx-amount">+Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                </div>
            @endforeach
        @endif
    </div>

    <div class="pagination-wrap">{{ $riwayatTransaksi->links() }}</div>
</div>

{{-- MODAL TAMBAH REKENING --}}
<div class="modal-overlay" id="modalRekening" onclick="closeModalBg(event,'modalRekening')">
    <div class="modal-box">
        <div class="modal-title">
            <iconify-icon icon="solar:card-bold" width="20" style="color:var(--pk);"></iconify-icon>
            Tambah Rekening
            <button class="modal-close" onclick="closeModal('modalRekening')">✕</button>
        </div>

        <form method="POST" action="{{ route('seller.keuangan.rekening.store') }}">
            @csrf

            <div class="tipe-toggle">
                <button type="button" class="tipe-btn active" data-tipe="bank" onclick="setTipe('bank')">
                    <iconify-icon icon="solar:bank-bold" width="15"></iconify-icon> Bank
                </button>
                <button type="button" class="tipe-btn" data-tipe="ewallet" onclick="setTipe('ewallet')">
                    <iconify-icon icon="solar:smartphone-bold" width="15"></iconify-icon> E-Wallet
                </button>
            </div>
            <input type="hidden" name="tipe" id="inputTipe" value="bank">

            <div id="groupBank" class="form-group">
                <label class="form-label">Pilih Bank</label>
                <select id="selBank" name="provider" class="form-control" onchange="validateRek()">
                    <option value="">-- Pilih Bank --</option>
                    <option value="BCA">BCA</option>
                    <option value="BRI">BRI</option>
                    <option value="BNI">BNI</option>
                    <option value="Mandiri">Mandiri</option>
                    <option value="CIMB Niaga">CIMB Niaga</option>
                    <option value="BTN">BTN</option>
                    <option value="BSI">BSI</option>
                    <option value="Permata">Permata Bank</option>
                    <option value="Danamon">Danamon</option>
                    <option value="Maybank">Maybank</option>
                </select>
            </div>

            <div id="groupEwallet" class="form-group" style="display:none;">
                <label class="form-label">Pilih E-Wallet</label>
                <select id="selEwallet" name="provider" class="form-control" disabled onchange="validateRek()">
                    <option value="">-- Pilih E-Wallet --</option>
                    <option value="GoPay">GoPay</option>
                    <option value="OVO">OVO</option>
                    <option value="DANA">DANA</option>
                    <option value="ShopeePay">ShopeePay</option>
                    <option value="LinkAja">LinkAja</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" id="lblNomor">Nomor Rekening</label>
                <input type="text" name="nomor_rekening" id="inpNomor" class="form-control"
                       placeholder="Contoh: 1234567890" required oninput="validateRek()">
            </div>

            <div class="form-group">
                <label class="form-label">Nama Pemilik Rekening</label>
                <input type="text" name="nama_pemilik" class="form-control"
                       placeholder="Sesuai nama di rekening" required>
            </div>

            <div class="checkbox-row">
                <input type="checkbox" name="is_primary" id="chkPrimary" value="1"
                    {{ $rekeningList->isEmpty() ? 'checked disabled' : '' }}>
                <label for="chkPrimary">Jadikan rekening utama</label>
            </div>

            <button type="submit" class="btn-submit" id="btnSimpan" disabled>
                <iconify-icon icon="solar:diskette-bold" width="14" style="vertical-align:-2px;margin-right:5px;"></iconify-icon>
                Simpan Rekening
            </button>
        </form>
    </div>
</div>

<script>
function setTipe(tipe) {
    document.getElementById('inputTipe').value = tipe;
    document.querySelectorAll('.tipe-btn').forEach(b => b.classList.toggle('active', b.dataset.tipe === tipe));
    const isBank = tipe === 'bank';
    document.getElementById('groupBank').style.display    = isBank ? '' : 'none';
    document.getElementById('groupEwallet').style.display = isBank ? 'none' : '';
    document.getElementById('selBank').disabled    = !isBank;
    document.getElementById('selEwallet').disabled = isBank;
    document.getElementById('lblNomor').textContent = isBank ? 'Nomor Rekening' : 'Nomor HP Terdaftar';
    document.getElementById('inpNomor').placeholder = isBank ? 'Contoh: 1234567890' : 'Contoh: 08123456789';
    validateRek();
}
function validateRek() {
    const tipe  = document.getElementById('inputTipe').value;
    const prov  = tipe === 'bank' ? document.getElementById('selBank').value : document.getElementById('selEwallet').value;
    const nomor = document.getElementById('inpNomor').value.trim();
    document.getElementById('btnSimpan').disabled = !(prov && nomor);
}
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function closeModalBg(e, id) { if (e.target.id === id) closeModal(id); }

@if($errors->has('provider') || $errors->has('nomor_rekening') || $errors->has('nama_pemilik'))
    document.addEventListener('DOMContentLoaded', () => openModal('modalRekening'));
@endif
</script>
</body>
</html>