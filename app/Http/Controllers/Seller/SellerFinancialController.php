<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerBankAccount;
use App\Models\SellerWithdrawal;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerFinancialController extends Controller
{
    // ──────────────── Simpan Rekening ────────────────

    public function storeRekening(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tipe'           => 'required|in:bank,ewallet',
            'provider'       => 'required|string|max:50',
            'nomor_rekening' => 'required|string|max:30',
            'nama_pemilik'   => 'required|string|max:100',
            'is_primary'     => 'nullable|boolean',
        ]);

        $userId = Auth::id();

        // Kalau dijadiin utama, reset yang lain dulu
        if ($request->boolean('is_primary')) {
            SellerBankAccount::where('user_id', $userId)->update(['is_primary' => false]);
        }

        // Kalau baru pertama, otomatis jadi utama
        $isFirst = SellerBankAccount::where('user_id', $userId)->count() === 0;

        SellerBankAccount::create([
            'user_id'        => $userId,
            'tipe'           => $validated['tipe'],
            'provider'       => $validated['provider'],
            'nomor_rekening' => $validated['nomor_rekening'],
            'nama_pemilik'   => $validated['nama_pemilik'],
            'is_primary'     => $isFirst || $request->boolean('is_primary'),
        ]);

        return redirect()->route('seller.keuangan')
            ->with('success', 'Rekening berhasil ditambahkan! 🌸');
    }

    // ──────────────── Hapus Rekening ────────────────

    public function destroyRekening(SellerBankAccount $rekening): RedirectResponse
    {
        abort_if($rekening->user_id !== Auth::id(), 403);
        $rekening->delete();

        return redirect()->route('seller.keuangan')
            ->with('success', 'Rekening berhasil dihapus.');
    }

    // ──────────────── Tarik Dana ────────────────

    public function withdraw(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_account_id' => 'required|exists:seller_bank_accounts,id',
            'jumlah'          => 'required|numeric|min:10000',
        ]);

        $userId = Auth::id();

        // Pastikan rekening milik seller ini
        $rekening = SellerBankAccount::where('id', $validated['bank_account_id'])
            ->where('user_id', $userId)->firstOrFail();

        // Hitung saldo tersedia
        $totalPendapatan = Order::where('seller_id', $userId)
            ->where('status', 'selesai')->sum('total_harga');

        $totalDitarik = SellerWithdrawal::where('user_id', $userId)
            ->whereIn('status', ['pending', 'diproses', 'selesai'])
            ->sum('jumlah');

        $saldoTersedia = max(0, $totalPendapatan - $totalDitarik);

        if ($validated['jumlah'] > $saldoTersedia) {
            return redirect()->route('seller.keuangan')
                ->with('error', 'Jumlah melebihi saldo yang tersedia.');
        }

        SellerWithdrawal::create([
            'user_id'         => $userId,
            'bank_account_id' => $rekening->id,
            'jumlah'          => $validated['jumlah'],
            'status'          => 'pending',
        ]);

        return redirect()->route('seller.keuangan')
            ->with('success', 'Permintaan penarikan dana berhasil! Dana akan masuk dalam H+1 hari kerja. 🌸');
    }
}