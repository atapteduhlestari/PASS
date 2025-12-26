<?php

namespace App\Http\Controllers;

use App\Models\BiayaOperasional;
use App\Models\BiayaOperasionalDet;
use App\Models\TrnForecastSales;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BiayaOperasionalController extends Controller
{
    // Tampilkan semua dokumen biaya operasional
    public function index()
    {
        $biayas = BiayaOperasional::with('forecast')->orderBy('tanggal', 'desc')->get();
        return view('biaya_operasional.index', compact('biayas'));
    }

    // Form input biaya operasional baru
    public function create()
    {
        $forecasts = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('biaya_operasional.create', compact('forecasts'));
    }

    // Simpan data biaya operasional baru beserta detailnya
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
            // Generate nomor biaya unik, misal: BO-20250609-xxxx
            $nomor_biaya = 'BO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            // Simpan header
            $biaya = BiayaOperasional::create([
                'nomor_biaya' => $nomor_biaya,
                'forecast_id' => $request->forecast_id,
                'tanggal' => $request->tanggal,
            ]);

            // Simpan detail biaya banyak sekaligus
            foreach ($request->names as $idx => $name) {
                BiayaOperasionalDet::create([
                    'biaya_id' => $biaya->id,
                    'name' => $name,
                    'amount' => $request->amounts[$idx],
                ]);
            }
        });

        return redirect()->route('biaya-operasional.index')->with('success', 'Data Biaya Operasional berhasil disimpan.');
    }

    // Tampilkan detail biaya operasional per dokumen
    public function show($id)
    {
        $biaya = BiayaOperasional::with('details', 'forecast')->findOrFail($id);
        return view('biaya_operasional.show', compact('biaya'));
    }

    // Form edit biaya operasional dan detailnya
    public function edit($id)
    {
        $biaya = BiayaOperasional::with('details')->findOrFail($id);
        $forecasts = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('biaya_operasional.edit', compact('biaya', 'forecasts'));
    }

    // Update data biaya operasional dan detailnya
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
            $biaya = BiayaOperasional::findOrFail($id);
            $biaya->update([
                'forecast_id' => $request->forecast_id,
                'tanggal' => $request->tanggal,
            ]);

            // Hapus detail lama, kemudian insert ulang
            BiayaOperasionalDet::where('biaya_id', $biaya->id)->delete();

            foreach ($request->names as $idx => $name) {
                BiayaOperasionalDet::create([
                    'biaya_id' => $biaya->id,
                    'name' => $name,
                    'amount' => $request->amounts[$idx],
                ]);
            }
        });

        return redirect()->route('biaya-operasional.index')->with('success', 'Data Biaya Operasional berhasil diperbarui.');
    }

    // Hapus biaya operasional dan detailnya
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            BiayaOperasionalDet::where('biaya_id', $id)->delete();
            BiayaOperasional::destroy($id);
        });

        return redirect()->route('biaya-operasional.index')->with('success', 'Data Biaya Operasional berhasil dihapus.');
    }
}
