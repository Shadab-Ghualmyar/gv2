<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // DISPLAY SUPPLIERS

// DISPLAY SUPPLIERS WITH SEARCH
public function index(Request $request)
{
    $search = $request->input('search');

    $suppliers = Supplier::query()

        ->when($search, function ($query, $search) {

            $query->where(function ($q) use ($search) {

                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('notes', 'LIKE', "%{$search}%");

            });

        })

        ->latest()
        ->paginate(15)
        ->withQueryString();


    // AJAX REQUEST
    if ($request->ajax()) {

        return response()->json([

            'suppliers' => $suppliers->getCollection()
                ->values()
                ->map(function ($supplier, $index) use ($suppliers) {

                    return [
                        'id' => $supplier->id,
                        'row_number' => $suppliers->firstItem() + $index,
                        'name' => $supplier->name,
                        'phone' => $supplier->phone,
                        'notes' => $supplier->notes,
                        'update_url' => route('suppliers.update', $supplier),
                        'delete_url' => route('suppliers.destroy', $supplier),
                    ];

                }),

            'pagination' => $suppliers->links()->render(),

            'total' => $suppliers->total(),

        ]);

    }

    return view('suppliers.index', compact('suppliers'));
}



    // CREATE PAGE (KEEP FOR NORMAL RESOURCE ROUTE)
    public function create()
    {
        return view('suppliers.form', [
            'supplier' => new Supplier
        ]);
    }


    // SAVE SUPPLIER
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:190',
            'phone' => 'nullable|string|max:40',
            'notes' => 'nullable|string',
        ]);

        Supplier::create($data);

        return response()->json([
            'success' => true,
            'message' => __('Supplier saved successfully.'),
        ]);
    }


    // EDIT PAGE (KEEP FOR NORMAL RESOURCE ROUTE)
    public function edit(Supplier $supplier)
    {
        return view('suppliers.form', compact('supplier'));
    }


    // UPDATE SUPPLIER
    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => 'required|string|max:190',
            'phone' => 'nullable|string|max:40',
            'notes' => 'nullable|string',
        ]);

        $supplier->update($data);

        return response()->json([
            'success' => true,
            'message' => __('Supplier updated successfully.'),
        ]);
    }


    // DELETE SUPPLIER
    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchases()->exists()) {
            return response()->json(['success' => false, 'message' => __('This supplier has purchase history and cannot be deleted.')], 422);
        }

        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => __('Supplier deleted successfully.'),
        ]);
    }
}
