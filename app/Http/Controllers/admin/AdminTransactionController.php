<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\KelasBerhasilMail;

class AdminTransactionController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'week');

        $pendingTransactions = Transaksi::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $successQuery = Transaksi::where('status', 'success');

        if ($period === 'month') {
            $successQuery->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year);

            $periodLabel = 'Bulan Ini';

            $chartData = Transaksi::where('status', 'success')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(harga) as total')
                )
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();

        } elseif ($period === 'year') {
            $successQuery->whereYear('created_at', now()->year);

            $periodLabel = 'Tahun Ini';

            $chartData = Transaksi::where('status', 'success')
                ->whereYear('created_at', now()->year)
                ->select(
                    DB::raw("DATE_FORMAT(created_at, '%Y-%m') as date"),
                    DB::raw('SUM(harga) as total')
                )
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();

        } else {
            $successQuery->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);

            $periodLabel = 'Minggu Ini';

            $chartData = Transaksi::where('status', 'success')
                ->whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(harga) as total')
                )
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
        }

        $omzetPeriode = $successQuery->sum('harga');

        return view('admin.transaksi', compact(
            'pendingTransactions',
            'omzetPeriode',
            'chartData',
            'period',
            'periodLabel'
        ));
    }

    public function approve($id)
    {
        $transaction = Transaksi::with(['user', 'course.activeBatch'])
            ->findOrFail($id);

        // 🔒 Cegah double approve
        if ($transaction->status === 'success') {
            return back()->with('info', 'Transaksi sudah disetujui sebelumnya.');
        }

        try {
            DB::beginTransaction();

            // ✅ Update status transaksi
            $transaction->update([
                'status' => 'success',
                'expired_at' => now()->addYear()
            ]);

            $expiredDate = $transaction->expired_at;

            // ✅ Insert / update ke pivot course_user
            DB::table('course_user')->updateOrInsert(
                [
                    'user_id' => $transaction->user_id,
                    'course_id' => $transaction->course_id
                ],
                [
                    'expired_at' => $expiredDate,
                    'status' => 'active',
                    'transaksi_id' => $transaction->id,
                    'updated_at' => now(),
                    'created_at' => now()
                ]
            );

            DB::commit();

            // 🔥 AMBIL LINK WA DARI BATCH AKTIF
            $linkWA = optional($transaction->course->activeBatch)->whatsapp_link;

            // ✅ Kirim email (tidak bikin error kalau gagal)
            try {
                Mail::to($transaction->user->email)
                    ->send(new KelasBerhasilMail($transaction, $linkWA));

                $msg = 'Pembayaran disetujui & email berhasil dikirim.';
            } catch (\Exception $e) {
                $msg = 'Pembayaran disetujui, tapi email gagal dikirim.';
            }

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updateExpired(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:transaksi,id',
            'expired_at' => 'required|date'
        ]);

        $transaction = Transaksi::findOrFail($request->id);

        $transaction->update([
            'expired_at' => $request->expired_at
        ]);

        DB::table('course_user')
            ->where('user_id', $transaction->user_id)
            ->where('course_id', $transaction->course_id)
            ->update([
                'expired_at' => $request->expired_at,
                'status' => now()->gt($request->expired_at) ? 'expired' : 'active',
                'updated_at' => now()
            ]);

        return back()->with('success', 'Masa aktif berhasil diperbarui.');
    }
}