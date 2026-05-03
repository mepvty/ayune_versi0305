<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <title>Produk Saya - AYU-NE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --pk: #639922; --pk2: #4a7a1e; --pk-light: #eaf3de;
            --border: #c5e0a0; --text: #2d5016; --text-secondary: #5a7a40;
            --grn-bg: #EAF3DE; --org: #E65100; --org-bg: #FFF3E0;
            --blu: #1565C0; --blu-bg: #E3F2FD;
            --red: #c62828; --red-bg: #FFEBEE;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { background:linear-gradient(180deg,#e8f5e0 0%,#f5fff5 50%,#e8f5e0 100%); color:var(--text); }
        .seller-page { max-width:1100px; margin:0 auto; padding:30px 40px 60px; }
        .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
        .page-title { font-size:24px; font-weight:800; }
        .page-title span { color:var(--pk); }
        .breadcrumb { font-size:12px; color:var(--text-secondary); margin-bottom:4px; }
        .breadcrumb a { color:var(--pk); text-decoration:none; }
        .header-actions { display:flex; gap:10px; align-items:center; }
        .btn-arsip-link { display:inline-flex; align-items:center; gap:6px; padding:9px 18px; border:1.5px solid var(--border); border-radius:10px; font-size:13px; font-weight:600; color:var(--text-secondary); background:white; text-decoration:none; transition:all 0.2s; }
        .btn-arsip-link:hover { border-color:var(--pk); color:var(--pk); }
        .btn-tambah { display:inline-flex; align-items:center; gap:6px; padding:9px 20px; background:var(--pk); border:none; border-radius:10px; font-size:13px; font-weight:700; color:white; text-decoration:none; cursor:pointer; transition:all 0.2s; }
        .btn-tambah:hover { background:var(--pk2); transform:translateY(-1px); }
        .alert-success { background:var(--grn-bg); border:1px solid var(--border); border-radius:12px; padding:12px 18px; margin-bottom:20px; font-size:13px; color:#2d7a4f; font-weight:500; display:flex; align-items:center; gap:8px; }
        .alert-tinjau { background:var(--red-bg); border:1px solid #ef9a9a; border-radius:12px; padding:12px 18px; margin-bottom:20px; font-size:13px; color:var(--red); font-weight:500; display:flex; align-items:center; gap:8px; }

        /* TAB BAR */
        .tab-bar { background:white; border:1px solid var(--border); border-radius:14px; display:flex; margin-bottom:20px; overflow:hidden; }
        .tab-item { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:14px 12px; text-decoration:none; border-right:1px solid var(--border); transition:all 0.2s; position:relative; }
        .tab-item:last-child { border-right:none; }
        .tab-item:hover { background:#f5fbf0; }
        .tab-num { font-size:22px; font-weight:800; color:#bbb; line-height:1; transition:color 0.2s; }
        .tab-lbl { font-size:11px; font-weight:600; color:var(--text-secondary); margin-top:3px; text-align:center; line-height:1.3; transition:color 0.2s; }
        .tab-dot { width:7px; height:7px; border-radius:50%; margin-bottom:4px; }
        .tab-item::after { content:''; position:absolute; bottom:0; left:0; right:0; height:3px; border-radius:3px 3px 0 0; opacity:0; transition:opacity 0.2s; }

        /* Active states per tab type */
        .tab-live.active { background:#f5fbf0; }
        .tab-live.active .tab-num { color:var(--pk); }
        .tab-live.active .tab-lbl { color:var(--pk2); }
        .tab-live.active::after { background:var(--pk); opacity:1; }
        .dot-live { background:var(--pk); }

        .tab-habis.active { background:#f5f0eb; }
        .tab-habis.active .tab-num { color:#795548; }
        .tab-habis.active .tab-lbl { color:#5d4037; }
        .tab-habis.active::after { background:#8d6e63; opacity:1; }
        .dot-habis { background:#8d6e63; }

        .tab-review.active { background:#fff8f0; }
        .tab-review.active .tab-num { color:#E65100; }
        .tab-review.active .tab-lbl { color:#bf360c; }
        .tab-review.active::after { background:#E65100; opacity:1; }
        .dot-review { background:#E65100; }

        .tab-ditinjau.active { background:var(--red-bg); }
        .tab-ditinjau.active .tab-num { color:var(--red); }
        .tab-ditinjau.active .tab-lbl { color:#b71c1c; }
        .tab-ditinjau.active::after { background:var(--red); opacity:1; }
        .dot-tinjau { background:var(--red); }

        /* PRODUK GRID */
        .produk-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:16px; }
        .produk-card { background:white; border:1px solid var(--border); border-radius:16px; overflow:hidden; transition:all 0.2s; box-shadow:0 2px 12px rgba(99,153,34,0.06); }
        .produk-card:hover { transform:translateY(-3px); box-shadow:0 6px 20px rgba(99,153,34,0.12); }
        .produk-card.diarsipkan { opacity:0.65; }
        .produk-card.perlu-tinjau { border-color:#ef9a9a; }
        .produk-img { width:100%; aspect-ratio:1; background:var(--pk-light); display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative; }
        .produk-img img { width:100%; height:100%; object-fit:cover; }
        .status-overlay { position:absolute; inset:0; background:rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center; }
        .status-overlay-text { background:rgba(0,0,0,0.6); color:white; font-size:11px; font-weight:700; padding:4px 10px; border-radius:20px; display:flex; align-items:center; gap:4px; }
        .overlay-red { background:rgba(198,40,40,0.85) !important; }
        .overlay-orange { background:rgba(230,81,0,0.85) !important; }
        .hapus-overlay { position:absolute; inset:0; background:rgba(0,0,0,0.45); display:flex; align-items:center; justify-content:center; opacity:0; transition:0.25s; }
        .produk-img:hover .hapus-overlay { opacity:1; }
        .btn-hapus-hover { display:inline-flex; align-items:center; gap:6px; background:#e74c3c; color:white; border:none; padding:8px 14px; border-radius:20px; font-size:12px; font-weight:600; cursor:pointer; transform:translateY(10px); transition:0.25s; }
        .produk-img:hover .btn-hapus-hover { transform:translateY(0); }
        .produk-body { padding:12px 14px; }
        .produk-header { display:flex; align-items:flex-start; justify-content:space-between; gap:6px; }
        .produk-nama { font-size:13px; font-weight:600; color:var(--text); line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; flex:1; }
        .produk-header .pill { flex-shrink:0; margin-top:2px; font-size:9px; padding:1px 6px; border-radius:12px; line-height:1.2; }
        .produk-kategori { font-size:11px; color:var(--text-secondary); margin-bottom:4px; }
        .produk-harga { font-size:15px; font-weight:700; color:var(--pk); margin-bottom:3px; }
        .produk-stok { font-size:10px; color:var(--text-secondary); margin-bottom:8px; }
        .stok-habis-lbl { color:#c62828; font-weight:600; }
        .pill { font-size:10px; font-weight:600; padding:2px 8px; border-radius:20px; display:inline-flex; align-items:center; gap:3px; }
        .pill-baru  { background:#eaf3de; color:#4a7a1e; }
        .pill-bekas { background:var(--org-bg); color:var(--org); }
        .tinjau-note { background:var(--red-bg); border-radius:8px; padding:8px 10px; font-size:10px; color:var(--red); font-weight:500; margin-bottom:8px; display:flex; align-items:flex-start; gap:6px; line-height:1.5; }
        .produk-actions { display:flex; gap:6px; }
        .btn-edit { flex:1; padding:7px 6px; border:1.5px solid var(--border); border-radius:8px; font-size:11px; font-weight:600; color:var(--text); background:white; text-decoration:none; text-align:center; transition:all 0.2s; cursor:pointer; font-family:'Poppins',sans-serif; display:inline-flex; align-items:center; justify-content:center; gap:4px; }
        .btn-edit:hover { border-color:var(--pk); color:var(--pk); }
        .btn-toggle { padding:7px 10px; border-radius:8px; font-size:11px; font-weight:600; cursor:pointer; font-family:'Poppins',sans-serif; transition:all 0.2s; display:inline-flex; align-items:center; gap:4px; border:none; white-space:nowrap; }
        .btn-toggle.arsipkan { background:#F3F1EE; color:#7a6a5f; border:1.5px solid #e0dbd8; }
        .btn-toggle.tampilkan { background:var(--grn-bg); color:#2d7a4f; border:1.5px solid var(--border); }
        .empty-state { text-align:center; padding:60px 20px; background:white; border:1px solid var(--border); border-radius:16px; }
        .empty-text { font-size:15px; font-weight:700; margin-bottom:6px; margin-top:12px; }
        .empty-sub { font-size:13px; color:var(--text-secondary); margin-bottom:20px; }
        .pagination-wrap { display:flex; justify-content:center; margin-top:24px; }
    </style>
</head>
<body>
<div class="seller-page">

    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('profil') }}">Profil</a> /
                <a href="{{ route('seller.dashboard') }}">Dashboard Penjual</a> /
                Produk Saya
            </div>
            <div class="page-title">Produk <span>Saya</span></div>
        </div>
        <div class="header-actions">
            <a href="{{ route('seller.produk.arsip') }}" class="btn-arsip-link">
                <iconify-icon icon="solar:archive-bold" width="15"></iconify-icon>
                Produk Diarsipkan
            </a>
            <a href="{{ route('seller.produk.create') }}" class="btn-tambah">
                <iconify-icon icon="solar:add-square-bold" width="16"></iconify-icon>
                Tambah Produk
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <iconify-icon icon="solar:check-circle-bold" width="16"></iconify-icon>
            {{ session('success') }}
        </div>
    @endif

    @if($counts['ditinjau'] > 0)
        <div class="alert-tinjau">
            <iconify-icon icon="solar:danger-bold" width="16"></iconify-icon>
            <div><strong>{{ $counts['ditinjau'] }} produk perlu ditinjau.</strong>
            Admin menolak produk tersebut — silakan edit atau hapus.</div>
        </div>
    @endif

    @php $tab = request('tab', 'live'); @endphp

    <div class="tab-bar">
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'live']) }}" class="tab-item tab-live {{ $tab === 'live' ? 'active' : '' }}">
            <div class="tab-dot dot-live"></div>
            <div class="tab-num">{{ $counts['live'] }}</div>
            <div class="tab-lbl">Live</div>
        </a>
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'habis']) }}" class="tab-item tab-habis {{ $tab === 'habis' ? 'active' : '' }}">
            <div class="tab-dot dot-habis"></div>
            <div class="tab-num">{{ $counts['habis'] }}</div>
            <div class="tab-lbl">Stok Habis</div>
        </a>
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'review']) }}" class="tab-item tab-review {{ $tab === 'review' ? 'active' : '' }}">
            <div class="tab-dot dot-review"></div>
            <div class="tab-num">{{ $counts['review'] }}</div>
            <div class="tab-lbl">Sedang Diperiksa</div>
        </a>
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'ditinjau']) }}" class="tab-item tab-ditinjau {{ $tab === 'ditinjau' ? 'active' : '' }}">
            <div class="tab-dot dot-tinjau"></div>
            <div class="tab-num">{{ $counts['ditinjau'] }}</div>
            <div class="tab-lbl">Perlu Ditinjau</div>
        </a>
    </div>

    @if($produk->isEmpty())
        <div class="empty-state">
            @if($tab === 'live')
                <iconify-icon icon="solar:box-bold" width="50" style="color:var(--border);"></iconify-icon>
                <div class="empty-text">Belum ada produk aktif</div>
                <div class="empty-sub">Yuk upload produk pertamamu!</div>
                <a href="{{ route('seller.produk.create') }}" class="btn-tambah" style="display:inline-flex; margin:0 auto;">
                    <iconify-icon icon="solar:add-square-bold" width="16"></iconify-icon>
                    Tambah Produk
                </a>
            @elseif($tab === 'habis')
                <iconify-icon icon="solar:tag-bold" width="50" style="color:var(--border);"></iconify-icon>
                <div class="empty-text">Tidak ada produk habis stok</div>
                <div class="empty-sub">Semua produkmu masih tersedia 🎉</div>
            @elseif($tab === 'review')
                <iconify-icon icon="solar:shield-check-bold" width="50" style="color:var(--border);"></iconify-icon>
                <div class="empty-text">Tidak ada produk yang diperiksa</div>
                <div class="empty-sub">Produk baru ditinjau admin sebelum live</div>
            @else
                <iconify-icon icon="solar:check-circle-bold" width="50" style="color:var(--border);"></iconify-icon>
                <div class="empty-text">Tidak ada produk yang perlu ditinjau</div>
                <div class="empty-sub">Semua produkmu sudah oke! 🌸</div>
            @endif
        </div>
    @else
        <div class="produk-grid">
            @foreach($produk as $item)
                @php
                    $fotoUtama = $item->foto[0] ?? null;
                    $statusVal = $item->status->value ?? $item->status;
                    $stokHabis = ($item->stok ?? 1) == 0 && $statusVal === 'aktif';
                    $isArsip   = in_array($statusVal, ['nonaktif','draft','arsip']);
                    $isTinjau  = $statusVal === 'perlu_ditinjau';
                    $isReview  = $statusVal === 'under_review';
                @endphp
                <div class="produk-card {{ $isArsip ? 'diarsipkan' : '' }} {{ $isTinjau ? 'perlu-tinjau' : '' }}">
                    <div class="produk-img">
                        @if($fotoUtama)
                            <img src="{{ asset('storage/'.$fotoUtama) }}" alt="{{ $item->nama_produk }}">
                        @else
                            <iconify-icon icon="solar:cosmetic-bold" width="40" style="color:var(--border);"></iconify-icon>
                        @endif

                        @if($isTinjau)
                            <div class="status-overlay">
                                <div class="status-overlay-text overlay-red">
                                    <iconify-icon icon="solar:danger-bold" width="12"></iconify-icon> Ditolak
                                </div>
                            </div>
                        @elseif($isReview)
                            <div class="status-overlay">
                                <div class="status-overlay-text overlay-orange">
                                    <iconify-icon icon="solar:shield-search-bold" width="12"></iconify-icon> Diperiksa
                                </div>
                            </div>
                        @elseif($stokHabis)
                            <div class="status-overlay">
                                <div class="status-overlay-text">
                                    <iconify-icon icon="solar:close-circle-bold" width="12"></iconify-icon> Stok Habis
                                </div>
                            </div>
                        @elseif($isArsip)
                            <div class="status-overlay">
                                <div class="status-overlay-text">
                                    <iconify-icon icon="solar:archive-bold" width="12"></iconify-icon> Diarsipkan
                                </div>
                            </div>
                        @endif

                        <div class="hapus-overlay">
                            <form action="{{ route('seller.produk.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Hapus produk ini? Tidak bisa dibatalkan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-hapus-hover">
                                    <iconify-icon icon="solar:trash-bin-trash-bold" width="18"></iconify-icon> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="produk-body">
                        <div class="produk-header">
                            <div class="produk-nama">{{ $item->nama_produk }}</div>
                            <span class="pill {{ $item->kondisi === 'baru' ? 'pill-baru' : 'pill-bekas' }}">
                                {{ ucfirst($item->kondisi) }}
                            </span>
                        </div>
                        <div class="produk-kategori">{{ $item->category->nama ?? '-' }}</div>
                        <div class="produk-harga">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        <div class="produk-stok">
                            Stok:
                            @if(($item->stok ?? 1) == 0)
                                <span class="stok-habis-lbl">Habis</span>
                            @else
                                {{ $item->stok }} unit
                            @endif
                        </div>

                        @if($isTinjau)
                            <div class="tinjau-note">
                                <iconify-icon icon="solar:danger-bold" width="12" style="flex-shrink:0;margin-top:1px;"></iconify-icon>
                                Produk ditolak admin. Edit sesuai ketentuan atau hapus.
                            </div>
                        @endif

                        <div class="produk-actions">
                            <a href="{{ route('seller.produk.edit', $item) }}" class="btn-edit">
                                <iconify-icon icon="solar:pen-bold" width="12"></iconify-icon> Edit
                            </a>
                            @if(!$isReview && !$isTinjau)
                                <form action="{{ route('seller.produk.toggle', $item) }}" method="POST" style="display:contents;">
                                    @csrf @method('PATCH')
                                    @if($isArsip)
                                        <button type="submit" class="btn-toggle tampilkan">
                                            <iconify-icon icon="solar:eye-bold" width="12"></iconify-icon> Tampilkan
                                        </button>
                                    @else
                                        <button type="submit" class="btn-toggle arsipkan"
                                            onclick="return confirm('Arsipkan produk ini?')">
                                            <iconify-icon icon="solar:archive-bold" width="12"></iconify-icon> Arsip
                                        </button>
                                    @endif
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="pagination-wrap">
            {{ $produk->appends(['tab' => $tab])->links() }}
        </div>
    @endif

</div>
</body>
</html>