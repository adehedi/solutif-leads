<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use App\Models\Product;
use Illuminate\Http\Request;

class LovController extends Controller
{
    /**
     * Get all provinces
     */
    public function provinces()
    {
        $provinces = Province::select('id', 'code', 'name')->get();
        return response()->json(['data' => $provinces]);
    }

    /**
     * Get regencies by province
     */
    public function regencies(Request $request)
    {
        $query = Regency::select('id', 'province_id', 'code', 'name');
        
        if ($request->has('province_id')) {
            $query->where('province_id', $request->province_id);
        }
        
        $regencies = $query->get();
        return response()->json(['data' => $regencies]);
    }

    /**
     * Get districts by regency
     */
    public function districts(Request $request)
    {
        $query = District::select('id', 'regency_id', 'code', 'name');
        
        if ($request->has('regency_id')) {
            $query->where('regency_id', $request->regency_id);
        }
        
        $districts = $query->get();
        return response()->json(['data' => $districts]);
    }

    /**
     * Get villages by district
     */
    public function villages(Request $request)
    {
        $query = Village::select('id', 'district_id', 'code', 'name');
        
        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        
        $villages = $query->get();
        return response()->json(['data' => $villages]);
    }

    /**
     * Get all products
     */
    public function products(Request $request)
    {
        $query = Product::select('id', 'code', 'name', 'price');
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        $products = $query->get();
        return response()->json(['data' => $products]);
    }

    /**
     * Get available statuses
     */
    public function statuses()
    {
        $statuses = [
            ['value' => 'new', 'label' => 'New'],
            ['value' => 'contacted', 'label' => 'Contacted'],
            ['value' => 'unqualified', 'label' => 'Unqualified'],
            ['value' => 'in_progress', 'label' => 'In Progress'],
            ['value' => 'converted', 'label' => 'Converted'],
            ['value' => 'closed', 'label' => 'Closed'],
        ];
        
        return response()->json(['data' => $statuses]);
    }
}
