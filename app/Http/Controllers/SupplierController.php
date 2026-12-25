<?php

namespace App\Http\Controllers;

use App\Enums\City;
use App\Http\Requests\createSupplierRequest;
use App\Http\Requests\updateSupplierRequest;
use App\Http\Resources\PaginateResource;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    public function getAllSupplier(Request $request)
    {
        $query = Supplier::with('ingredients');

        $sortBy = $request->input('sortBy', 'created_at');
        $sortDir = strtoupper($request->input('sortDir', 'DESC'));
        if (!in_array($sortDir, ['ASC', 'DESC'])) {
            $sortDir = 'DESC';
        }

        switch ($sortBy) {
            case 'name':
                $query->orderBy('name', $sortDir);
                break;
            default:
                $query->orderBy('created_at', 'DESC');
                break;
        }
        $supplier = $query->paginate($request->size);
        return $this->okRes(PaginateResource::make($supplier, SupplierResource::class));
    }
    
    public function searchSupplier(Request $request)
    {
        $search = $request->search;

        $query = Supplier::with('ingredients:id,name');

        $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('phone', 'LIKE', "%{$search}%")
                ->orWhere('street', 'LIKE', "%{$search}%");
        });

        $items = $query->get([
            'id',
            'name',
            'phone',
            'street',
            'ward',
            'city',
        ]);

        return $this->okRes(compact('items'));
    }

    public function createSupplier(createSupplierRequest $request)
    {
        try {
            DB::beginTransaction();

            $supplier = Supplier::create([
                'name' => $request->name,
                'street' => $request->street,
                'ward' => $request->ward,
                'city' => City::DA_NANG->value,
                'phone' => $request->phone,
            ]);
            $supplier->ingredients()->attach($request->ingredient_ids);
            DB::commit();
            return $this->okRes();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Create Customer Error:', ['exception' => $th->getMessage()]);

            return $this->badRequestRes();
        }
    }

    public function getById(Supplier $supplier)
    {
        $supplier->load('ingredients');

        return $this->okRes(SupplierResource::make($supplier));
    }

    public function updateSupplier (updateSupplierRequest $request, Supplier $supplier)
    {
        try {
            DB::beginTransaction();
            $supplier->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'street' => $request->street,
                'ward' => $request->ward,
            ]);
            $supplier->ingredients()->sync($request->ingredient_ids);
            DB::commit();
            return $this->okRes([ 'item' => new SupplierResource($supplier->load('ingredients'))]);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Create Customer Error:', ['exception' => $th->getMessage()]);

            return $this->badRequestRes();
        }
    }
    
}
