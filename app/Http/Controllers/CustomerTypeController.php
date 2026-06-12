<?php

namespace App\Http\Controllers;

use App\Models\CustomerType;
use Illuminate\Http\Request;

class CustomerTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customerTypes = CustomerType::orderBy('category')
            ->orderBy('name')
            ->paginate(10);


        return view('customer-types.index', compact('customerTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'kelompok' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $customerType = CustomerType::create($validated);

      return redirect()
    ->route('admin.customer-types.show', ['customer_type' => $customerType->id])
    ->with('success', 'Customer type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerType $customerType)
    {
        return view('customer-types.show', compact('customerType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerType $customerType)
    {
        return view('customer-types.edit', compact('customerType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomerType $customerType)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'updated_at' => now(),
        ]);

        $customerType->update($validated);

      return redirect()
    ->route('admin.customer-types.show', ['customer_type' => $customerType->id])
    ->with('success', 'Customer type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerType $customerType)
    {
        $customerType->delete();

        return redirect()
            ->route('admin.customer-types.index')
            ->with('success', 'Customer type deleted successfully.');
    }
    public function getByCategory(Request $request)
    {
        try {
            $category = $request->query('category');
            
            if (!$category) {
                return response()->json([]);
            }
            
            $types = CustomerType::where('category', $category)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
            
            return response()->json($types);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
