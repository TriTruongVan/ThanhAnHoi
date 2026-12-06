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

    public function createSupplier()
    {

    }
}
