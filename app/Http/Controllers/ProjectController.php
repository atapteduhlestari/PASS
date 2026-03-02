<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $partner = Auth::user()->partner;

        $projects = Project::where('partner_id', $partner->id)->get();

        return view('mitra.projects.index', compact('projects', 'partner'));
    }

    public function create()
    {
        $partner = Auth::user()->partner;

        if (!$partner) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }

        return view('mitra.projects.create', compact('partner'));
    }


    public function store(Request $request)
    {
        $partner = Auth::user()->partner;

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'type' => 'required|string|max:100',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'maps_address' => 'nullable|string',
        ]);

        $validated['partner_id'] = $partner->id;
        $validated['sbu_koordinator_id'] = $partner->sbu_koordinator_id ?? null;

        Project::create($validated);

        return redirect()
            ->route('mitra.projects.index')
            ->with('success', 'Data proyek berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $partner = Auth::user()->partner;

        if ($project->partner_id !== $partner->id) {
            abort(403);
        }

        return view('mitra.projects.show', compact('project'));
    }


    public function edit(Project $project)
    {
        $partner = Auth::user()->partner;

        if ($project->partner_id !== $partner->id) {
            abort(403);
        }

        return view('mitra.projects.edit', compact('project', 'partner'));
    }


    public function update(Request $request, Project $project)
    {
        $partner = Auth::user()->partner;

        if ($project->partner_id !== $partner->id) {
            abort(403);
        }

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'client_name'  => 'required|string|max:255',
            'category'     => 'required|string|max:255',
            'type'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:20',
            'address'      => 'required|string',
            'latitude'     => 'nullable|numeric',
            'longitude'    => 'nullable|numeric',
            'maps_address' => 'nullable|string',
        ]);

        $project->update($validated);

        return redirect()
            ->route('mitra.projects.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }



    public function destroy(Project $project)
    {
        $this->authorizePartner($project);

        $project->delete();

        return redirect()
            ->route('mitra.projects.index')
            ->with('success', 'Data proyek berhasil dihapus.');
    }

    private function authorizePartner(Project $project)
    {
        if ($project->partner_id !== Auth::user()->partner->id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
