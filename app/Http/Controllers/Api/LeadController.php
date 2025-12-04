<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadPhone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Lead::with([
            'user:id,name,email',
            'province:id,code,name',
            'regency:id,code,name',
            'district:id,code,name',
            'village:id,code,name',
            'product:id,code,name,price',
            'phones'
        ]);

        // Role-based access: Admin can see all, User can only see their own
        if ($user->role->name !== 'Admin') {
            $query->ownedBy($user->id);
        }

        // Filter by status if provided
        if ($request->has('status')) {
            $query->byStatus($request->status);
        }

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lead_name', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $leads = $query->latest()->paginate(15);

        return response()->json($leads);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_name' => 'required|string|max:255',
            'lead_description' => 'nullable|string',
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'nullable|string',
            'province_id' => 'nullable|exists:provinces,id',
            'regency_id' => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',
            'postal_code' => 'nullable|string|max:10',
            'product_id' => 'nullable|exists:products,id',
            'phone_numbers' => 'required|array|min:1',
            'phone_numbers.*' => 'required|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            $lead = Lead::create([
                'user_id' => $request->user()->id,
                'lead_name' => $validated['lead_name'],
                'lead_description' => $validated['lead_description'] ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_address' => $validated['customer_address'] ?? null,
                'province_id' => $validated['province_id'] ?? null,
                'regency_id' => $validated['regency_id'] ?? null,
                'district_id' => $validated['district_id'] ?? null,
                'village_id' => $validated['village_id'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'product_id' => $validated['product_id'] ?? null,
                'status' => 'new',
            ]);

            // Add phone numbers
            foreach ($validated['phone_numbers'] as $phone) {
                LeadPhone::create([
                    'lead_id' => $lead->id,
                    'phone_number' => $phone,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Lead created successfully',
                'data' => $lead->load([
                    'user:id,name,email',
                    'province:id,code,name',
                    'regency:id,code,name',
                    'district:id,code,name',
                    'village:id,code,name',
                    'product:id,code,name,price',
                    'phones'
                ])
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create lead',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $user = $request->user();
        $lead = Lead::with([
            'user:id,name,email',
            'province:id,code,name',
            'regency:id,code,name',
            'district:id,code,name',
            'village:id,code,name',
            'product:id,code,name,price',
            'phones'
        ])->findOrFail($id);

        // Role-based access: Admin can see all, User can only see their own
        if ($user->role->name !== 'Admin' && $lead->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized to access this lead'
            ], 403);
        }

        return response()->json([
            'data' => $lead
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = $request->user();
        $lead = Lead::findOrFail($id);

        // Role-based access: Admin can update all, User can only update their own
        if ($user->role->name !== 'Admin' && $lead->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized to update this lead'
            ], 403);
        }

        // Check if status is converted (cannot be modified)
        if ($lead->status === 'converted') {
            return response()->json([
                'message' => 'Cannot update lead with status converted'
            ], 422);
        }

        $validated = $request->validate([
            'lead_name' => 'sometimes|required|string|max:255',
            'lead_description' => 'nullable|string',
            'customer_name' => 'sometimes|required|string|max:255',
            'customer_address' => 'nullable|string',
            'province_id' => 'nullable|exists:provinces,id',
            'regency_id' => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',
            'postal_code' => 'nullable|string|max:10',
            'product_id' => 'nullable|exists:products,id',
            'phone_numbers' => 'sometimes|array|min:1',
            'phone_numbers.*' => 'required|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            $lead->update($validated);

            // Update phone numbers if provided
            if (isset($validated['phone_numbers'])) {
                // Delete old phones
                LeadPhone::where('lead_id', $lead->id)->delete();
                
                // Add new phones
                foreach ($validated['phone_numbers'] as $phone) {
                    LeadPhone::create([
                        'lead_id' => $lead->id,
                        'phone_number' => $phone,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Lead updated successfully',
                'data' => $lead->fresh()->load([
                    'user:id,name,email',
                    'province:id,code,name',
                    'regency:id,code,name',
                    'district:id,code,name',
                    'village:id,code,name',
                    'product:id,code,name,price',
                    'phones'
                ])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update lead',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update lead status
     */
    public function updateStatus(Request $request, string $id)
    {
        $user = $request->user();
        $lead = Lead::findOrFail($id);

        // Role-based access: Admin can update all, User can only update their own
        if ($user->role->name !== 'Admin' && $lead->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized to update this lead'
            ], 403);
        }

        // Check if status is converted (cannot be modified)
        if ($lead->status === 'converted') {
            return response()->json([
                'message' => 'Cannot update status of a converted lead'
            ], 422);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'contacted', 'unqualified', 'in_progress', 'converted', 'closed'])]
        ]);

        $lead->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Lead status updated successfully',
            'data' => $lead->fresh()->load([
                'user:id,name,email',
                'province:id,code,name',
                'regency:id,code,name',
                'district:id,code,name',
                'village:id,code,name',
                'product:id,code,name,price',
                'phones'
            ])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        $lead = Lead::findOrFail($id);

        // Role-based access: Admin can delete all, User can only delete their own
        if ($user->role->name !== 'Admin' && $lead->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized to delete this lead'
            ], 403);
        }

        $lead->delete();

        return response()->json([
            'message' => 'Lead deleted successfully'
        ]);
    }
}
