<?php

namespace App\Http\Controllers;

use App\Models\ProjectRegister;
use App\Models\MstPipeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarProjectsController extends Controller
{
    /**
     * Display a listing of projects shared with the logged-in partner.
     */
   public function index(Request $request)
{
    $user = Auth::user();
    $partnerId = $user->partner_id;
    
    // Query: ambil project yang:
    // 1. Memiliki stakeholder dengan customer partner_id = partner yang login ATAU
    // 2. Project dengan collaboration = 'C' dan memiliki stakeholder lain
    $query = ProjectRegister::with([
            'wilayah',
            'bci',
            'stakeholders.customer',
            'stakeholders.customer.customerType',
            'stakeholders.customer.partner',
            'documents'
        ])
        ->where(function($q) use ($partnerId) {
            // Project yang memiliki stakeholder dengan customer partner_id = partner yang login
            $q->whereHas('stakeholders', function($subQuery) use ($partnerId) {
                $subQuery->where('send_status', 'S')
                  ->whereHas('customer', function($customerQuery) use ($partnerId) {
                      $customerQuery->where('partner_id', $partnerId);
                  });
            })
            // ATAU project kolaborasi yang memiliki stakeholder lain
            ->orWhere(function($collabQuery) use ($partnerId) {
                $collabQuery->where('collaboration', 'C')
                    ->whereHas('stakeholders', function($shQuery) use ($partnerId) {
                        $shQuery->where('send_status', 'S')
                            ->whereHas('customer', function($custQuery) {
                                // Ada stakeholder dengan partner manapun
                            });
                    });
            });
        });
    
    // Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('projectreg_name', 'ilike', "%{$search}%")
              ->orWhere('projectreg_code', 'ilike', "%{$search}%");
        });
    }
    
    // Filter by type
    if ($request->filled('projectreg_type')) {
        $query->where('projectreg_type', $request->projectreg_type);
    }
    
    // Order by
    $query->orderBy('created_at', 'desc');
    
    // Pagination
    $projects = $query->paginate(15)->withQueryString();
    
    return view('daftar_projects.index', compact('projects'));
}
    
    /**
     * Display the specified project.
     */
public function show($slug)
{
    $user = Auth::user();
    $partnerId = $user->partner_id;
    
    $project = ProjectRegister::where('slug', $slug)
        ->with([
            'wilayah',
            'bci',
            'stakeholders.customer',
            'stakeholders.customer.customerType',
            'stakeholders.customer.partner',
            'documents.documentType'
        ])
        ->where(function($q) use ($partnerId) {
            // Project yang memiliki stakeholder dengan customer partner_id = partner yang login
            $q->whereHas('stakeholders', function($subQuery) use ($partnerId) {
                $subQuery->where('send_status', 'S')
                  ->whereHas('customer', function($customerQuery) use ($partnerId) {
                      $customerQuery->where('partner_id', $partnerId);
                  });
            })
            // ATAU project kolaborasi
            ->orWhere('collaboration', 'C');
        })
        ->firstOrFail();
    
    // CEK PIPELINE UNTUK SETIAP STAKEHOLDER
    foreach ($project->stakeholders as $stakeholder) {
        if ($stakeholder->customer) {
            // Cek apakah stakeholder ini milik partner yang login
            $stakeholder->is_my_customer = ($stakeholder->customer->partner_id == $partnerId);
            
            // Cek apakah sudah ada pipeline untuk kombinasi customer_id + project_id
            $existingPipeline = MstPipeline::where('cust_id', $stakeholder->customer->id)
                ->where('projectreg_id', $project->id)
                ->first();
            
            if ($existingPipeline) {
                $stakeholder->has_pipeline = true;
                $stakeholder->pipeline = $existingPipeline;
            } else {
                $stakeholder->has_pipeline = false;
                $stakeholder->pipeline = null;
            }
        } else {
            $stakeholder->is_my_customer = false;
            $stakeholder->has_pipeline = false;
            $stakeholder->pipeline = null;
        }
    }
    
    // Tandai apakah project ini kolaborasi
    $isCollaboration = ($project->collaboration == 'C' || $project->collaboration == 'Y');
    
    return view('daftar_projects.show', compact('project', 'isCollaboration'));
}
}