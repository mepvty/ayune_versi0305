<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SellerOrderController extends Controller
{
    public function index(): View
    {   
          Order::where('seller_id', Auth::id())
        ->where('status', 'dikirim')
        ->where('updated_at', '<=', now()->subMinute())
        ->update(['status' => 'selesai']);
        
        $query = Order::where('seller_id', Auth::id())
            ->with(['orderItems.product', 'buyer']);

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $pesanan = $query->latest()->paginate(15);

        $jumlahBaru     = Order::where('seller_id', Auth::id())->where('status', 'diproses')->count();
        $jumlahDiproses = Order::where('seller_id', Auth::id())->where('status', 'diproses')->count();
        $jumlahDikirim  = Order::where('seller_id', Auth::id())->where('status', 'dikirim')->count();

        return view('Seller.pesanan.index', compact('pesanan', 'jumlahBaru', 'jumlahDiproses', 'jumlahDikirim'));
    }

    public function aturPengiriman(int $id): View
    {
        $order = Order::where('seller_id', Auth::id())
            ->with(['orderItems.product', 'buyer'])
            ->findOrFail($id);

        $nomorResi = 'CM' . strtoupper(substr(md5($order->id . $order->created_at), 0, 10));

        return view('Seller.pesanan.atur-pengiriman', compact('order', 'nomorResi'));
    }

    public function konfirmasiKirim(Request $request, int $id)
    {
        $order = Order::where('seller_id', Auth::id())->findOrFail($id);

        $order->update([
            'status'  => 'dikirim',
            'catatan' => trim($order->catatan . ' | Resi: ' . ($request->nomor_resi ?? '-') . ' | Metode: ' . ($request->metode ?? '-')),
        ]);

        return response()->json(['success' => true]);
    }

    public function selesaikan(int $id)
    {
        $order = Order::where('seller_id', Auth::id())->findOrFail($id);

        if ($order->status === 'dikirim') {
            $order->update(['status' => 'selesai']);
        }

        return response()->json(['success' => true]);
    }

    public function cetakLabel(int $id)
    {
        $order = Order::where('seller_id', Auth::id())
            ->with(['orderItems.product', 'buyer'])
            ->findOrFail($id);

        $nomorResi = 'CM' . strtoupper(substr(md5($order->id . $order->created_at), 0, 10));

        return view('Seller.pesanan.label-cetak', compact('order', 'nomorResi'));
    }
}