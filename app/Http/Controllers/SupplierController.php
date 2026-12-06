<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaginateResource;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use Illuminate\Http\Request;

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

    public function createSupplier()
    {

    }
}
