<?php

namespace App\Http\Controllers;
use App\Models\MstPipelinePF;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;

class PipelinePFController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $pipelines = MstPipelinePF::orderBy('id', 'desc')->paginate(10);
        return view('pipeline_pf.index', compact('pipelines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pipeline_pf.create');
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pf_percent' => 'required|numeric|min:0|max:100|unique:mst_pipeline_pf,pf_percent',
            'pf_name' => 'required|string|max:255',
        ], [
            'pf_percent.unique' => 'Persentase :input% sudah digunakan. Silakan gunakan persentase yang berbeda.',
            'pf_percent.required' => 'PF Percent wajib diisi.',
            'pf_percent.numeric' => 'PF Percent harus berupa angka.',
            'pf_percent.min' => 'PF Percent minimal 0%.',
            'pf_percent.max' => 'PF Percent maksimal 100%.',
            'pf_name.required' => 'PF Name wajib diisi.',
            'pf_name.max' => 'PF Name maksimal 255 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.pipeline_pf.create')
                ->withErrors($validator)
                ->withInput();
        }

        MstPipelinePF::create([
            'pf_percent' => $request->pf_percent,
            'pf_name' => $request->pf_name,
        ]);

        return redirect()->route('admin.pipeline_pf.index')
            ->with('success', 'Pipeline PF berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $pipeline = MstPipelinePF::findOrFail($id);
        return view('pipeline_pf.show', compact('pipeline'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $pipeline = MstPipelinePF::findOrFail($id);
        return view('pipeline_pf.edit', compact('pipeline'));
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, string $id)  // ← Pastikan parameter $request ada
    {
        $validator = Validator::make($request->all(), [
            'pf_percent' => 'required|numeric|min:0|max:100|unique:mst_pipeline_pf,pf_percent,' . $id,
            'pf_name' => 'required|string|max:255',
        ], [
            'pf_percent.unique' => 'Persentase :input% sudah digunakan. Silakan gunakan persentase yang berbeda.',
            'pf_percent.required' => 'PF Percent wajib diisi.',
            'pf_percent.numeric' => 'PF Percent harus berupa angka.',
            'pf_percent.min' => 'PF Percent minimal 0%.',
            'pf_percent.max' => 'PF Percent maksimal 100%.',
            'pf_name.required' => 'PF Name wajib diisi.',
            'pf_name.max' => 'PF Name maksimal 255 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.pipeline_pf.edit', $id)  // ← Sesuaikan dengan route name Anda
                ->withErrors($validator)
                ->withInput();
        }

        $pipeline = MstPipelinePF::findOrFail($id);
        $pipeline->update([
            'pf_percent' => $request->pf_percent,
            'pf_name' => $request->pf_name,
        ]);

        return redirect()->route('admin.pipeline_pf.index')  // ← Sesuaikan dengan route name Anda
            ->with('success', 'Pipeline PF berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
     public function destroy(string $id)
    {
        $pipeline = MstPipelinePF::findOrFail($id);
        $pipeline->delete();

        return redirect()->route('admin.pipeline_pf.index')  // ← Sesuaikan dengan route name Anda
            ->with('success', 'Pipeline PF berhasil dihapus');
    }
}
