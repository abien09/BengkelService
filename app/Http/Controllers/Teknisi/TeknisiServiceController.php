<?php

namespace App\Http\Controllers\Teknisi;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceProgress;
use App\Models\DiagnosisItem;
use App\Models\Inventory;
use Illuminate\Support\Facades\Auth;

class TeknisiServiceController extends Controller
{
    // 1. Melihat daftar pekerjaan yang ditugaskan ke teknisi login
    public function index()
    {
        $services = Service::with(['reservation.device', 'reservation.user'])
                    ->where('teknisi_id', Auth::id())
                    ->get();
        return view('teknisi.service.index', compact('services'));
    }

    // 2. Detail pekerjaan untuk eksekusi
    public function show($id)
    {
        $service = Service::with(['reservation.device', 'reservation.user', 'diagnosisItems.inventory', 'serviceProgresses'])
                ->where('teknisi_id', Auth::id())
                ->findOrFail($id);

        $this->generateRootCauseIfNeeded($service);
        $service->load('diagnosisItems.inventory');

        $deviceType = $service->reservation->device->jenis ?? 'Laptop';

        // Hanya tampilkan stok yang sesuai dengan jenis perangkat (Tablet/Laptop/HP)
        $inventories = Inventory::where('stok', '>', 0)
                        ->where('device_type', $deviceType)
                        ->get();

        $jenisService = $service->reservation->jenis_service ?? 'Umum';
        $progresOptions = $this->getProgressOptionsByService($jenisService);

        return view('teknisi.service.show', compact('service', 'inventories', 'progresOptions'));
    }

    private function generateRootCauseIfNeeded(Service $service)
    {
        $existingRoot = $service->diagnosisItems()->where('tipe_cause', 'Root Cause')->exists();

        if (!$existingRoot) {
            $jenisService = $service->reservation->jenis_service ?? '';
            $deviceType   = $service->reservation->device->jenis ?? ''; // Contoh: 'Tablet', 'Laptop', 'HP'
            $partsToDeduct = [];

            // Deteksi kata kunci komponen secara fleksibel (case-insensitive)
            $serviceLower = strtolower($jenisService);

            if (str_contains($serviceLower, 'kipas')) {
                $partsToDeduct = [
                    ['keyword' => 'Kipas', 'qty' => 1],
                    ['keyword' => 'Thermal Paste', 'qty' => 1],
                ];
            } elseif (str_contains($serviceLower, 'lcd') || str_contains($serviceLower, 'layar')) {
                $partsToDeduct = [
                    ['keyword' => 'LCD', 'qty' => 1],
                ];
            } elseif (str_contains($serviceLower, 'baterai') || str_contains($serviceLower, 'batre')) {
                $partsToDeduct = [
                    ['keyword' => 'Baterai', 'qty' => 1],
                ];
            } elseif (str_contains($serviceLower, 'ram') || str_contains($serviceLower, 'memori')) {
                $partsToDeduct = [
                    ['keyword' => 'RAM', 'qty' => 1],
                ];
            } elseif (str_contains($serviceLower, 'ssd') || str_contains($serviceLower, 'harddisk') || str_contains($serviceLower, 'storage')) {
                $partsToDeduct = [
                    ['keyword' => 'SSD', 'qty' => 1],
                ];
            } elseif (str_contains($serviceLower, 'keyboard') || str_contains($serviceLower, 'tombol')) {
                $partsToDeduct = [
                    ['keyword' => 'Keyboard', 'qty' => 1],
                ];
            } elseif (str_contains($serviceLower, 'charger') || str_contains($serviceLower, 'konektor') || str_contains($serviceLower, 'port') || str_contains($serviceLower, 'cas')) {
                $partsToDeduct = [
                    ['keyword' => 'Konektor Charger', 'qty' => 1],
                ];
            }

            foreach ($partsToDeduct as $rule) {
                // Wajib mencocokkan device_type DAN kata kunci di nama_part + stok mencukupi
                $inventory = Inventory::where('device_type', $deviceType)
                    ->where('stok', '>=', $rule['qty'])
                    ->where('nama_part', 'like', '%' . $rule['keyword'] . '%')
                    ->first();

                if ($inventory) {
                    $biayaPart = $inventory->harga_satuan * $rule['qty'];
                    $estimasiBiaya = $biayaPart + 50000;

                    DiagnosisItem::create([
                        'service_id'         => $service->id,
                        'inventory_id'       => $inventory->id,
                        'nama_tindakan'      => 'Root Cause (Otomatis): ' . $inventory->nama_part,
                        'tipe_cause'         => 'Root Cause',
                        'qty_part'           => $rule['qty'],
                        'estimasi_biaya'     => $estimasiBiaya,
                        'status_persetujuan' => 'Auto Approved',
                        'alasan'             => 'Terdeteksi otomatis untuk perangkat ' . $deviceType . ' (' . $jenisService . ')'
                    ]);

                    $inventory->decrement('stok', $rule['qty']);

                    // Catat ke linimasa hanya menggunakan kolom deskripsi_progres
                    $service->serviceProgresses()->create([
                        'deskripsi_progres' => '[ROOT CAUSE] Otomatis menyiapkan ' . $inventory->nama_part . ' (' . $deviceType . ')',
                    ]);
                }
            }
        }
    }

    private function getProgressOptionsByService($jenisService)
    {
        $serviceLower = strtolower($jenisService);

        if (str_contains($serviceLower, 'kipas')) {
            return [
                'Membongkar casing belakang perangkat',
                'Melepaskan soket kipas lama dan membersihkan debu heatsink',
                'Mengaplikasikan thermal paste baru',
                'Memasang kipas baru dan merakit kembali'
            ];
        } elseif (str_contains($serviceLower, 'lcd') || str_contains($serviceLower, 'layar')) {
            return [
                'Membongkar bezel / panel layar perangkat',
                'Melepaskan kabel fleksibel LCD yang rusak',
                'Memasang LCD pengganti baru',
                'Pengujian tampilan layar dan sentuhan (touchscreen)'
            ];
        } elseif (str_contains($serviceLower, 'baterai') || str_contains($serviceLower, 'batre')) {
            return [
                'Membongkar perangkat untuk akses baterai',
                'Melepaskan baterai lama yang bermasalah',
                'Memasang baterai baru dan menguji daya',
                'Merakit kembali perangkat dengan presisi'
            ];
        } elseif (str_contains($serviceLower, 'ram') || str_contains($serviceLower, 'memori')) {
            return [
                'Membongkar penutup kompartemen memori perangkat',
                'Melepaskan modul RAM lama / membersihkan slot RAM',
                'Memasang modul RAM baru sesuai spesifikasi perangkat',
                'Pengujian pembacaan kapasitas RAM dan stabilitas sistem'
            ];
        }

        return [
            'Membongkar perangkat dan pengecekan fisik',
            'Pembersihan komponen internal',
            'Penggantian komponen / perbaikan jalur',
            'Pengujian fungsionalitas akhir'
        ];
    }

    // 3. Update progres 1-Klik / Manual
    public function updateProgress(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $teksProgresTeknisi = $request->input('catatan_teknisi') 
            ?? $request->input('status_pengerjaan') 
            ?? $request->input('deskripsi_progres') 
            ?? $request->input('keterangan') 
            ?? $request->input('catatan') 
            ?? $request->input('status_perbaikan') 
            ?? $request->input('status');

        if (empty($teksProgresTeknisi)) {
            return back()->with('error', 'Pembaruan gagal. Teks progres tidak boleh kosong.');
        }

        $service->update([
            'status_perbaikan' => 'Dikerjakan',
            'catatan_teknisi'  => $teksProgresTeknisi,
        ]);

        $service->serviceProgresses()->create([
            'deskripsi_progres' => $teksProgresTeknisi,
        ]);

        return back()->with('success', 'Progres pengerjaan berhasil diperbarui!');
    }

    // 4. Menambahkan Diagnosis & Auto-Deduction Stok
    public function addDiagnosis(Request $request, $id)
    {
        $request->validate([
            'inventory_id'  => 'nullable|exists:inventories,id',
            'nama_tindakan' => 'required|string',
            'tipe_cause'    => 'required|in:Primary Cause,Secondary Cause',
            'qty_part'      => 'required|integer|min:1',
            'alasan'        => 'nullable|string'
        ]);

        $service = Service::findOrFail($id);
        
        $biayaPart = 0;
        if ($request->inventory_id) {
            $inventory = Inventory::find($request->inventory_id);
            $biayaPart = ($inventory->harga_satuan ?? 0) * $request->qty_part;
        }
        
        $estimasiBiaya = $biayaPart + 50000;

        $isPrimary = str_contains($request->tipe_cause, 'Primary');
        $statusPersetujuan = $isPrimary ? 'Auto Approved' : 'Menunggu';

        DiagnosisItem::create([
            'service_id'         => $service->id,
            'inventory_id'       => $request->inventory_id,
            'nama_tindakan'      => $request->nama_tindakan,
            'tipe_cause'         => $request->tipe_cause,
            'qty_part'           => $request->qty_part,
            'estimasi_biaya'     => $estimasiBiaya,
            'status_persetujuan' => $statusPersetujuan,
            'alasan'             => $request->alasan
        ]);

        if ($request->inventory_id && $statusPersetujuan == 'Auto Approved') {
            Inventory::find($request->inventory_id)?->decrement('stok', $request->qty_part);
        }

        if ($request->tipe_cause == 'Secondary Cause') {
            $service->update(['status_perbaikan' => 'Menunggu Persetujuan']);
        }

        $teksLinimasa = "[{$request->tipe_cause}] {$request->nama_tindakan}. Alasan: " . ($request->alasan ?? 'Pemeriksaan teknisi.');
        $service->serviceProgresses()->create([
            'deskripsi_progres' => $teksLinimasa,
        ]);

        return back()->with('success', $request->tipe_cause . ' berhasil ditambahkan.');
    }

    // 5. Menyelesaikan Pekerjaan
    public function finishService($id)
    {
        $service = Service::findOrFail($id);
        $service->update(['status_perbaikan' => 'Selesai']);
        
        $service->serviceProgresses()->create([
            'deskripsi_progres' => 'Pekerjaan telah selesai. Menunggu pembuatan invoice oleh Admin.'
        ]);

        return back()->with('success', 'Service berhasil diselesaikan!');
    }

    // 0. Dashboard Metrik KPI Teknisi
    public function dashboard()
    {
        $teknisiId = Auth::id();

        $activeTasksCount = Service::where('teknisi_id', $teknisiId)
            ->whereIn('status_perbaikan', ['Menunggu Teknisi', 'Dikerjakan'])
            ->count();

        $pendingApprovalCount = Service::where('teknisi_id', $teknisiId)
            ->where('status_perbaikan', 'Menunggu Persetujuan')
            ->count();

        $completedTodayCount = Service::where('teknisi_id', $teknisiId)
            ->where('status_perbaikan', 'Selesai')
            ->whereDate('updated_at', \Carbon\Carbon::today())
            ->count();

        $totalCompletedCount = Service::where('teknisi_id', $teknisiId)
            ->where('status_perbaikan', 'Selesai')
            ->count();

        return view('teknisi.dashboard', compact(
            'activeTasksCount',
            'pendingApprovalCount',
            'completedTodayCount',
            'totalCompletedCount'
        ));
    }
}