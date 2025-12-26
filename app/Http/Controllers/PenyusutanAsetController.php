<?php

namespace App\Http\Controllers;

use App\Models\PenyusutanAset;
use App\Models\PenyusutanAsetDet;
use App\Models\TrnForecastSales;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PenyusutanAsetController extends Controller
{
    // Tampilkan daftar dokumen penyusutan aset
    public function index()
    {
        $aset = PenyusutanAset::with('forecast')->orderBy('tanggal', 'desc')->get();
        return view('penyusutan_aset.index', compact('aset'));
    }

    // Form input penyusutan aset baru
    public function create()
    {
        $forecasts = TrnForecastSales::select('forecast_id', 'forecast_no', 'forecast_date')->get();
        // dd($forecasts);
        return view('penyusutan_aset.create', compact('forecasts'));
    }

    // Simpan data penyusutan aset dan detailnya
    public function store(Request $request)
    {
        $request->validate([
            'forecast_id' => 'required|exists:trn_forecast_sales,forecast_id',
            'tanggal' => 'required|date',
            'names' => 'required|array',
            'names.*' => 'required|string',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0',
            'umur_bulans' => 'required|array',
            'umur_bulans.*' => 'required|integer|min:1',
            'penyusutan_perbulans' => 'required|array',
            'penyusutan_perbulans.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // Generate nomor biaya unik, misal: PSA-20250609-xxxx
            $nomor_biaya = 'PSA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            // Simpan header
            $aset = PenyusutanAset::create([
                'nomor_biaya' => $nomor_biaya,
                'forecast_id' => $request->forecast_id,
                'tanggal' => $request->tanggal,
            ]);

            // Simpan detail
            foreach ($request->names as $idx => $name) {
                PenyusutanAsetDet::create([
                    'biaya_id' => $aset->id,
                    'name' => $name,
                    'amount' => $request->amounts[$idx],
                    'umur_bulan' => $request->umur_bulans[$idx],
                    'penyusutan_perbulan' => $request->penyusutan_perbulans[$idx],
                ]);
            }
        });

        return redirect()->route('penyusutan-aset.index')->with('success', 'Data Penyusutan Aset berhasil disimpan.');
    }

    // Tampilkan detail penyusutan aset per dokumen
    public function show($id)
    {
        $aset = PenyusutanAset::with('details', 'forecast')->findOrFail($id);
        return view('penyusutan_aset.show', compact('aset'));
    }

    // Form edit penyusutan aset dan detailnya
    public function edit($id)
    {
        $aset = PenyusutanAset::with('details')->findOrFail($id);
        $forecasts = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('penyusutan_aset.edit', compact('aset', 'forecasts'));
    }

    // Update data penyusutan aset dan detailnya
    public function update(Request $request, $id)
    {
        $request->validate([
            'forecast_id' => 'required|exists:trn_forecast_sales,forecast_id',
            'tanggal' => 'required|date',
            'names' => 'required|array',
            'names.*' => 'required|string',
            'amounts' => 'required|array',
            'amounts.*' => 'required|numeric|min:0',
            'umur_bulans' => 'required|array',
            'umur_bulans.*' => 'required|integer|min:1',
            'penyusutan_perbulans' => 'required|array',
            'penyusutan_perbulans.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {
            $aset = PenyusutanAset::findOrFail($id);
            $aset->update([
                'forecast_id' => $request->forecast_id,
                'tanggal' => $request->tanggal,
            ]);

            // Hapus detail lama
            PenyusutanAsetDet::where('biaya_id', $aset->id)->delete();

            // Insert ulang detail baru
            foreach ($request->names as $idx => $name) {
                PenyusutanAsetDet::create([
                    'biaya_id' => $aset->id,
                    'name' => $name,
                    'amount' => $request->amounts[$idx],
                    'umur_bulan' => $request->umur_bulans[$idx],
                    'penyusutan_perbulan' => $request->penyusutan_perbulans[$idx],
                ]);
            }
        });

        return redirect()->route('penyusutan-aset.index')->with('success', 'Data Penyusutan Aset berhasil diperbarui.');
    }

    // Hapus data penyusutan aset dan detailnya
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            PenyusutanAsetDet::where('biaya_id', $id)->delete();
            PenyusutanAset::destroy($id);
        });

        return redirect()->route('penyusutan-aset.index')->with('success', 'Data Penyusutan Aset berhasil dihapus.');
    }
}
