<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Transaksi;
use App\Models\Voucher;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Toko Dashboard
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $vouchers = Voucher::with('siswa')
        ->whereHas('siswa', function ($query) use ($search) {
            $query->whereNull('deleted_at');
            if ($search) {
                $query->where('nama_siswa', 'like', '%' . $search . '%');
            }
        })
        ->get();
   
        return view('toko.transaksi.index', compact('vouchers'));
    }

    public function create(Siswa $siswa)
    {
        return view('toko.transaksi.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jumlah_pengurangan' => 'required|numeric|min:1',
        ]);

        $voucher = Voucher::where('siswa_id', $request->siswa_id)->firstOrFail();

        // Jika saldo habis
        if ($voucher->sisa_saldo <= 0) {
            return redirect()->route('toko.dashboard')->with([
                'error' => 'Saldo habis. Tidak dapat melakukan transaksi.',
                'sisa_saldo' => $voucher->sisa_saldo
            ]);
        }

        // Jika saldo tidak cukup
        if ($voucher->sisa_saldo < $request->jumlah_pengurangan) {
            return redirect()->route('toko.dashboard')->with([
                'error' => 'Saldo tidak mencukupi untuk transaksi.',
                'sisa_saldo' => $voucher->sisa_saldo
            ]);
        }

        // Proses pengurangan saldo
        $voucher->sisa_saldo -= $request->jumlah_pengurangan;
        $voucher->save();

        // Jika saldo tersisa <= 5000
        if ($voucher->sisa_saldo <= 5000 && $voucher->sisa_saldo > 0) {
            Transaksi::create([
                'voucher_id' => $voucher->id,
                'jumlah_pengurangan' => $request->jumlah_pengurangan,
                'sisa_saldo' => $voucher->sisa_saldo,
                'tanggal_transaksi' => now('Asia/Jakarta'),
            ]);

            return redirect()->route('toko.dashboard')->with([
                'warning' => 'Saldo hampir habis!',
                'sisa_saldo' => $voucher->sisa_saldo
            ]);
        }

        // Jika saldo mencukupi
        Transaksi::create([
            'voucher_id' => $voucher->id,
            'jumlah_pengurangan' => $request->jumlah_pengurangan,
            'sisa_saldo' => $voucher->sisa_saldo,
            'tanggal_transaksi' => now('Asia/Jakarta'),
        ]);

        return redirect()->route('toko.dashboard')->with([
            'success' => 'Transaksi berhasil dilakukan.',
            'sisa_saldo' => $voucher->sisa_saldo
        ]);
    }

    // Admin Dashboard
    public function indexAdmin()
    {
        $transaksis = Transaksi::with('voucher.siswa')->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function destroy(Transaksi $transaksi)
    {
        $voucher = $transaksi->voucher;

        // Kembalikan saldo
        $voucher->sisa_saldo += $transaksi->jumlah_pengurangan;
        $voucher->save();

        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil di-cancel dan saldo dikembalikan.');
    }

    public function reset()
    {
        // Reset or delete all transactions
        Transaksi::query()->delete();

        // Redirect back with a success message
        return redirect()->route('admin.transaksi.index')
                         ->with('success', 'All transactions have been reset.');
    }
}