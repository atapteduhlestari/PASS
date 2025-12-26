<?php

namespace App\Http\Controllers;

use App\Models\BiayaOverhead;
use App\Models\BiayaOverheadDet;
use App\Models\TrnForecastSales;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BiayaOverheadController extends Controller
{
    // Tampilkan semua dokumen biaya overhead
    public function index()
    {
        $biayas = BiayaOverhead::with('forecast')->orderBy('tanggal', 'desc')->get();
        return view('biaya_overhead.index', compact('biayas'));
    }

    // Form input biaya overhead baru
    public function create()
    {
        $forecasts = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('biaya_overhead.create', compact('forecasts'));
    }

    // Simpan data biaya overhead baru beserta detailnya
    public function store(Request $request)
    {
        $request->validate([
            'forecast_id' => 'required|exists:trn_forecast_sales,forecast_id',
            'tanggal' => 'required|date',
            'names' => 'required|array',
            'names.*' => 'required|string',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // Generate nomor biaya unik, misal: BOH-20250609-xxxx
            $nomor_biaya = 'BOH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            // Simpan header
            $biaya = BiayaOverhead::create([
                'nomor_biaya' => $nomor_biaya,
                'forecast_id' => $request->forecast_id,
                'tanggal' => $request->tanggal,
            ]);

            // Simpan detail biaya banyak sekaligus
            foreach ($request->names as $idx => $name) {
                BiayaOverheadDet::create([
                    'biaya_id' => $biaya->id,
                    'name' => $name,
                    'amount' => $request->amounts[$idx],
                ]);
            }
        });

        return redirect()->route('biaya-overhead.index')->with('success', 'Data Biaya Overhead berhasil disimpan.');
    }

    // Tampilkan detail biaya overhead per dokumen
    public function show($id)
    {
        $biaya = BiayaOverhead::with('details', 'forecast')->findOrFail($id);
        return view('biaya_overhead.show', compact('biaya'));
    }

    // Form edit biaya overhead dan detailnya
    public function edit($id)
    {
        $biaya = BiayaOverhead::with('details')->findOrFail($id);
        $forecasts = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('biaya_overhead.edit', compact('biaya', 'forecasts'));
    }

    // Update data biaya overhead dan detailnya
    public function update(Request $request, $id)
    {
        $request->validate([
            'forecast_id' => 'required|exists:trn_forecast_sales,forecast_id',
            'tanggal' => 'required|date',
            'names' => 'required|array',
            'names.*' => 'required|string',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {
            $biaya = BiayaOverhead::findOrFail($id);
            $biaya->update([
                'forecast_id' => $request->forecast_id,
                'tanggal' => $request->tanggal,
            ]);

            // Hapus detail lama, kemudian insert ulang
            BiayaOverheadDet::where('biaya_id', $biaya->id)->delete();

            foreach ($request->names as $idx => $name) {
                BiayaOverheadDet::create([
                    'biaya_id' => $biaya->id,
                    'name' => $name,
                    'amount' => $request->amounts[$idx],
                ]);
            }
        });

        return redirect()->route('biaya-overhead.index')->with('success', 'Data Biaya Overhead berhasil diperbarui.');
    }

    // Hapus biaya overhead dan detailnya
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            BiayaOverheadDet::where('biaya_id', $id)->delete();
            BiayaOverhead::destroy($id);
        });

        return redirect()->route('biaya-overhead.index')->with('success', 'Data Biaya Overhead berhasil dihapus.');
    }
}
