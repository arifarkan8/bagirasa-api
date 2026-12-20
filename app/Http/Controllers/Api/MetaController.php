<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\Item;
use App\Models\Notifikasi;
use App\Models\Report;
use Illuminate\Http\JsonResponse;

class MetaController extends Controller
{
    /**
     * Data referensi dan batas aturan untuk frontend. Rute ini publik.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'server_time' => now()->toIso8601String(),
            'jenis' => array_keys(ItemController::KATEGORI),
            'kategori' => ItemController::KATEGORI,
            'kondisi' => ItemController::KONDISI,
            'makanan' => [
                'durasi_bawaan_jam' => ItemController::DEFAULT_JAM,
                'durasi_maks_jam' => ItemController::MAKS_JAM,
            ],
            'posting' => [
                'maks_per_hari' => ItemController::MAKS_POSTING_PER_HARI,
            ],
            'klaim' => [
                'maks_aktif' => Claim::MAKS_KLAIM_AKTIF,
                'durasi_lock_menit' => Claim::DURASI_LOCK_MENIT,
            ],
            'alasan_laporan' => Report::ALASAN,
            'status' => [
                'item' => [
                    Item::STATUS_AVAILABLE,
                    Item::STATUS_LOCKED,
                    Item::STATUS_COMPLETED,
                    Item::STATUS_EXPIRED,
                    Item::STATUS_CANCELLED,
                    Item::STATUS_HIDDEN,
                ],
                'klaim' => [
                    Claim::STATUS_ACTIVE,
                    Claim::STATUS_COMPLETED,
                    Claim::STATUS_CANCELLED,
                    Claim::STATUS_EXPIRED,
                ],
                'akun' => ['aktif', 'dibatasi', 'diblokir'],
                'laporan' => [
                    Report::STATUS_PENDING,
                    Report::STATUS_DITERIMA,
                    Report::STATUS_DITOLAK,
                ],
            ],
            'tipe_notifikasi' => [
                Notifikasi::TIPE_ITEM_DIKLAIM,
                Notifikasi::TIPE_KLAIM_DIBATALKAN,
                Notifikasi::TIPE_KLAIM_SELESAI,
                Notifikasi::TIPE_LOCK_HAMPIR_HABIS,
                Notifikasi::TIPE_KLAIM_KEDALUWARSA,
                'item_disembunyikan',
            ],
        ]);
    }
}
