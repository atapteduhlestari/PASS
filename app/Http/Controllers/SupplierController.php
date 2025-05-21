<?php


namespace App\Http\Controllers;


use App\Models\Unit;
use App\Models\Supplier;
use App\Models\MstProduct;
use Illuminate\Http\Request;
use App\Models\SupplierDetail;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::with(['products' => function ($query) {
            $query->select('mst_product.product_id', 'product_name')
                ->withPivot(['unit_price', 'qty', 'unit_id', 'convertion_value', 'qty_small']);
        }]);

        if ($request->has('search') && !empty($request->search)) {
            $searchTerms = explode(' ', $request->search);

            $query->where(function ($q) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $term = '%' . strtolower($term) . '%';

                    $q->orWhereHas('products', function ($q) use ($term) {
                        $q->whereRaw('LOWER(product_name) LIKE ?', [$term]);
                    })
                        ->orWhereRaw('LOWER(supplier_name) LIKE ?', [$term]);
                }
            });
        }

        $suppliers = $query->paginate(10);

        return view('suplier.index', compact('suppliers'));
    }


    public function create()
    {
        $products = MstProduct::with(['productUnits.unit', 'productUnits.unitSmall'])
            ->where('product_type', 'Raw Materials')
            ->get();

        $units = Unit::all(); // 

        return view('suplier.create', compact('products', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supplier_address' => 'required|string',
            'phone' => 'required|string|max:20',
            'is_active' => 'boolean',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:mst_product,product_id',
            'products.*.unit_price' => 'required|numeric|min:0',
            'products.*.qty' => 'required|numeric|min:0',
            'products.*.unit_id' => 'required|exists:mst_unit,unit_id',
            'products.*.convertion_value' => 'required|numeric|min:1',
            'products.*.qty_small' => 'required|numeric|min:0',
        ]);

        
        $supplier = Supplier::create([
            'supplier_name' => $validated['supplier_name'],
            'supplier_address' => $validated['supplier_address'],
            'phone' => $validated['phone'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        
        foreach ($request->products as $product) {
            SupplierDetail::create([
                'supplier_id' => $supplier->supplier_id,
                'product_id' => $product['product_id'],
                'unit_price' => $product['unit_price'],
                'qty' => $product['qty'],
                'unit_id' => $product['unit_id'],
                'convertion_value' => $product['convertion_value'],
                'qty_small' => $product['qty_small'],
            ]);
        }

        return redirect()->route('suplier.index')->with('success', 'Supplier created successfully.');
    }
    public function show($id)
    {
        $supplier = Supplier::with('supplierDetails.product', 'supplierDetails.unit')->findOrFail($id);

        logger()->info('Supplier Data:', $supplier->toArray());
        logger()->info('Supplier Details:', $supplier->supplierDetails->toArray());

        return view('suplier.show', compact('supplier'));
    }

    public function edit(Supplier $suplier)
    {
        $suplier->load(['products', 'supplierProducts.product']);

        $products = MstProduct::where('product_type', 'Raw Materials')->get();
        $units = Unit::all(); 

        return view('suplier.edit', compact('suplier', 'products', 'units'));
    }


    public function update(Request $request, Supplier $suplier)
    {
        $request->validate([
            'supplier_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'supplier_address' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

        $suplier->update([
            'supplier_name' => $request->supplier_name,
            'phone' => $request->phone,
            'supplier_address' => $request->supplier_address,
            'is_active' => $request->is_active,
        ]);

        $syncData = [];
        if ($request->has('products')) {
            foreach ($request->products as $prod) {
                if (isset($prod['id']) && isset($prod['unit_price'])) {
                    $syncData[$prod['id']] = [
                        'unit_price' => $prod['unit_price'],
                        'qty' => $prod['qty'] ?? null,
                        'unit_id' => $prod['unit_id'] ?? null,
                        'convertion_value' => $prod['convertion_value'] ?? null,
                        'qty_small' => $prod['qty_small'] ?? null,
                    ];
                }
            }
        }

        $suplier->products()->sync($syncData);

        return redirect()->route('suplier.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->products()->detach();
        $supplier->delete();
        return redirect()->route('suplier.index')->with('success', 'Supplier deleted successfully.');
    }
}
