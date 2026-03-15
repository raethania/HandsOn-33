<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class ProductController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Buat querynya
        $query = Product::query();

        // Bikin product dengan bantuan query
        if (request()->has("min_price")) {
            $query->where('price', '>', $request->min_price);
        }

        $product = $query->paginate(10);

        // Return API
        return $this->successResponse([
            'data' => $product,
            'meta' => [
                'current_page' => $product->currentPage(),
                'last_page' => $product->lastPage(),
                'per_page' => $product->lastPage(),
                'total' => $product->total()
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'price' => 'required|integer|min:0',
            'qty' => 'required|integer|min:0',
            'stock'=>'required|integer|min:0'
        ],
        [
            'name.required' => 'Nama harus di isi',
        ]);
    
        // Simpan ke dalam database
        $product = Product::create($validated);
    
        // Return Response
        return response()->json([
            'success' => true,
            'messagge' => 'data berhasil dikirim',
            'data' => $product
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, Product $product)
    // {
    //     // Validasi
    //     $validated = $request->validate([
    //         'name' => 'sometimes|string|min:3|max:255',
    //         'price' => 'sometimes|integer|min:0',
    //         'qty' => 'sometimes|integer|min:0',
    //         'stock'=>'sometimes|integer|min:0'
    //     ],
    //     [
    //         'name.min' => 'Nama minimal 3 karakter',
    //     ]);

    //     $product->update($validated);

    //     // Return API
    //     return $this->successResponse($product, "produk berhasil dikirim");
    // }
    public function update(Request $request, int $id)
    {
        // Validasi
        $validated = $request->validate([
            'name' => 'sometimes|string|min:3|max:255',
            'price' => 'sometimes|integer|min:0',
            'qty' => 'sometimes|integer|min:0',
            'stock'=>'sometimes|integer|min:0'
        ],
        [
            'name.min' => 'Nama minimal 3 karakter',
        ]);

        $product = Product::findOrFail($id);

        $product->update($validated);

        // Return API
        return $this->successResponse($product, "produk berhasil dikirim");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $productName = $product->name;
        $product->delete();

        return $this->successResponse(null,"produk $productName berhasil di hapus");
    }

    public function trashed()
    {
        $deletedProduct = Product::onlyTrashed()->get();

        return $this->successResponse($deletedProduct, "Berhasil mendapatkan data");
    }
}
