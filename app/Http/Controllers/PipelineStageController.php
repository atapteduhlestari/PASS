<?php

namespace App\Http\Controllers;

use App\Models\MstPipelineStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PipelineStageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stages = MstPipelineStage::orderBy('id', 'desc')->paginate(10);
        return view('pipeline_stage.index', compact('stages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pipeline_stage.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'stage_name' => 'required|string|max:255|unique:mst_pipeline_stage,stage_name',
            'stage_percent' => 'required|numeric|min:0|max:100|unique:mst_pipeline_stage,stage_percent',
        ], [
            'stage_name.required' => 'Stage Name wajib diisi.',
            'stage_name.unique' => 'Nama stage sudah digunakan. Silakan gunakan nama yang berbeda.',
            'stage_name.max' => 'Stage Name maksimal 255 karakter.',
            'stage_percent.required' => 'Stage Percent wajib diisi.',
            'stage_percent.unique' => 'Persentase :input% sudah digunakan. Silakan gunakan persentase yang berbeda.',
            'stage_percent.numeric' => 'Stage Percent harus berupa angka.',
            'stage_percent.min' => 'Stage Percent minimal 0%.',
            'stage_percent.max' => 'Stage Percent maksimal 100%.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.pipeline_stage.create')
                ->withErrors($validator)
                ->withInput();
        }

        MstPipelineStage::create([
            'stage_name' => $request->stage_name,
            'stage_percent' => $request->stage_percent,
        ]);

        return redirect()->route('admin.pipeline_stage.index')
            ->with('success', 'Pipeline Stage berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stage = MstPipelineStage::findOrFail($id);
        return view('pipeline_stage.show', compact('stage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stage = MstPipelineStage::findOrFail($id);
        return view('pipeline_stage.edit', compact('stage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'stage_name' => 'required|string|max:255|unique:mst_pipeline_stage,stage_name,' . $id,
            'stage_percent' => 'required|numeric|min:0|max:100|unique:mst_pipeline_stage,stage_percent,' . $id,
        ], [
            'stage_name.required' => 'Stage Name wajib diisi.',
            'stage_name.unique' => 'Nama stage sudah digunakan. Silakan gunakan nama yang berbeda.',
            'stage_name.max' => 'Stage Name maksimal 255 karakter.',
            'stage_percent.required' => 'Stage Percent wajib diisi.',
            'stage_percent.unique' => 'Persentase :input% sudah digunakan. Silakan gunakan persentase yang berbeda.',
            'stage_percent.numeric' => 'Stage Percent harus berupa angka.',
            'stage_percent.min' => 'Stage Percent minimal 0%.',
            'stage_percent.max' => 'Stage Percent maksimal 100%.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.pipeline_stage.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        $stage = MstPipelineStage::findOrFail($id);
        $stage->update([
            'stage_name' => $request->stage_name,
            'stage_percent' => $request->stage_percent,
        ]);

        return redirect()->route('admin.pipeline_stage.index')
            ->with('success', 'Pipeline Stage berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stage = MstPipelineStage::findOrFail($id);
        $stage->delete();

        return redirect()->route('admin.pipeline_stage.index')
            ->with('success', 'Pipeline Stage berhasil dihapus');
    }
}