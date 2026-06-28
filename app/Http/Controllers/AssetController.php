<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $this->authorize('viewAny', Asset::class);

        $query = Asset::where('company_id', $companyId);

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($searchQuery) use ($q) {
                $searchQuery->where('name', 'like', "%{$q}%")
                    ->orWhere('serial_number', 'like', "%{$q}%");
            });
        }

        $assets = $query->orderBy('name')->paginate($request->get('per_page', 20));

        return view('admin.assets.index', compact('assets'));
    }

    public function edit(Asset $asset)
    {
        $this->authorize('update', $asset);

        $users = User::where('company_id', $asset->company_id)->orderBy('name')->get();

        return view('admin.assets.edit', compact('asset', 'users'));
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $this->authorize('create', Asset::class);

        $data = $request->validate([
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'asset_type' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'notes.ar' => 'nullable|string',
            'notes.en' => 'nullable|string',
        ]);

        $data['company_id'] = $companyId;
        $data['created_by'] = Auth::id();
        $asset = Asset::create($data + ['status' => 'available']);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => __('hr_assets.asset_created'), 'asset' => $asset], 201);
        }

        return redirect()->route('admin.assets.index')->with('success', __('hr_assets.asset_created'));
    }

    public function show(Asset $asset)
    {
        $this->authorize('view', $asset);

        $asset->load(['assignee', 'assignments.assignedBy']);
        $users = User::where('company_id', $asset->company_id)->orderBy('name')->get();

        return view('admin.assets.show', compact('asset', 'users'));
    }

    public function update(Request $request, Asset $asset)
    {
        $this->authorize('update', $asset);

        $data = $request->validate([
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'asset_type' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'notes.ar' => 'nullable|string',
            'notes.en' => 'nullable|string',
            'status' => 'nullable|in:available,assigned,maintenance,lost',
        ]);

        $asset->update($data);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => __('hr_assets.asset_updated'), 'asset' => $asset]);
        }

        return redirect()->route('admin.assets.show', $asset)->with('success', __('hr_assets.asset_updated'));
    }

    public function destroy(Request $request, Asset $asset)
    {
        $this->authorize('delete', $asset);

        $asset->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => __('hr_assets.asset_deleted')]);
        }

        return redirect()->route('admin.assets.index')->with('success', __('hr_assets.asset_deleted'));
    }

    // Assign asset to a user
    public function assign(Request $request, Asset $asset)
    {
        $this->authorize('assign', $asset);

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'notes' => 'nullable|array',
            'notes.en' => 'nullable|string',
            'notes.ar' => 'nullable|string',
        ]);

        $user = User::find($data['user_id']);
        if (! $user || $user->company_id !== $asset->company_id) {
            return response()->json(['success' => false, 'message' => __('hr_assets.user_not_in_company')], 422);
        }

        // Create assignment record
        $assignment = AssetAssignment::create([
            'asset_id' => $asset->id,
            'user_id' => $user->id,
            'assigned_by' => Auth::id(),
            'assigned_at' => now(),
            'notes' => $data['notes'] ?? null,
        ]);

        // Update asset
        $asset->update([
            'assigned_to' => $user->id,
            'status' => 'assigned',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => __('hr_assets.asset_assigned'), 'assignment' => $assignment]);
        }

        return redirect()->route('admin.assets.show', $asset)->with('success', __('hr_assets.asset_assigned'));
    }

    // Unassign asset
    public function unassign(Request $request, Asset $asset)
    {
        $this->authorize('unassign', $asset);

        $data = $request->validate([
            'condition_on_return' => 'nullable|string|max:255',
            'notes' => 'nullable|array',
            'notes.en' => 'nullable|string',
            'notes.ar' => 'nullable|string',
        ]);

        // Find latest active assignment
        $assignment = $asset->assignments()->whereNull('returned_at')->latest()->first();
        if ($assignment) {
            $assignment->update([
                'returned_at' => now(),
                'condition_on_return' => $data['condition_on_return'] ?? null,
                'notes' => ($assignment->notes ?? '').'\n'.($data['notes'] ?? ''),
            ]);
        }

        $asset->update([
            'assigned_to' => null,
            'status' => 'available',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => __('hr_assets.asset_unassigned')]);
        }

        return redirect()->route('admin.assets.show', $asset)->with('success', __('hr_assets.asset_unassigned'));
    }
}
