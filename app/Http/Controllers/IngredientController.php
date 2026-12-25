<?php

namespace App\Http\Controllers;

use App\Http\Requests\IngredientRequest;
use App\Http\Resources\IngredientResource;
use App\Http\Resources\PaginateResource;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IngredientController extends Controller
{
    public function getAllIngredient(Request $request)
    {
        // 1. Bắt đầu truy vấn
        $query = Ingredient::query();

        // 2. Tìm kiếm nguyên liệu
        $search = $request->input('search');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        // 3. Nhận thông tin sắp xếp
        $sortBy = $request->input('sortBy', 'created_at');
        $sortDir = strtoupper($request->input('sortDir', 'DESC'));

        if (!in_array($sortDir, ['ASC', 'DESC'])) {
            $sortDir = 'DESC';
        }

        // 4. Sắp xếp
        switch ($sortBy) {
            case 'name':
                $query->orderBy('name', $sortDir);
                break;

            case 'unit':
                $query->orderBy('unit', $sortDir);
                break;

            default:
                $query->orderBy('id', 'ASC');
                break;
        }

        // 5. Phân trang
        $ingredient = $query->paginate(
            $request->input('size', 20)
        );

        // 6. Trả response
        return $this->okRes(
            PaginateResource::make(
                $ingredient,
                IngredientResource::class
            )
        );
    }

    public function searchIngredient(Request $request)
    {
        $search = $request->search;
        $query = Ingredient::query();
        $query->where("name", "LIKE", "%{$search}%");

        $items = $query->get(["id", "name", "unit"]);

        return $this->okRes(compact("items"));
    }

    public function createIngredient(IngredientRequest $request) 
    {
        try {
            DB::beginTransaction();
            
            $ingredient = Ingredient::create([
                'name' => $request->name,
                'unit' => $request->unit
            ]);
            DB::commit();
            return $this->okRes(['item' => new IngredientResource($ingredient)]);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Create Customer Error:', ['exception' => $th->getMessage()]);

            return $this->badRequestRes();
        }
    }

    public function getById(Ingredient $ingredient)
    {
        return $this->okRes(IngredientResource::make($ingredient));
    }
    
    public function updateIngredient (IngredientRequest $request, Ingredient $ingredient)
    {
        try {
            DB::beginTransaction();

            $ingredient->update([
                'name' => $request->name,
                'unit' => $request->unit
            ]);
            DB::commit();
            return $this->okRes(['item' => new IngredientResource($ingredient)]);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Create Customer Error:', ['exception' => $th->getMessage()]);

            return $this->badRequestRes();
        }
    }
}
