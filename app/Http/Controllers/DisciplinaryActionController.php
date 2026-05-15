<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Models\DisciplinaryAction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisciplinaryActionController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $query = DisciplinaryAction::byCompany($companyId)
            ->with(['employee', 'actionBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $actions = $query->latest()->paginate(20);

        $activeCounts = DisciplinaryAction::byCompany($companyId)
            ->whereIn('status', ['pending_acknowledgment', 'acknowledged'])
            ->selectRaw('employee_id, count(*) as total')
            ->groupBy('employee_id')
            ->pluck('total', 'employee_id');

        $employees = User::where('company_id', $companyId)
            ->whereIn('employment_status', ['active', 'onboarding', 'suspended'])
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => DisciplinaryAction::byCompany($companyId)->count(),
            'pending' => DisciplinaryAction::byCompany($companyId)->where('status', 'pending_acknowledgment')->count(),
            'serious' => DisciplinaryAction::byCompany($companyId)->whereIn('action_type', ['termination', 'suspension'])->count(),
            'acknowledged' => DisciplinaryAction::byCompany($companyId)->where('status', 'acknowledged')->count(),
        ];

        return view('admin.disciplinary.index', compact('actions', 'employees', 'stats', 'activeCounts'));
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $data = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'action_type' => 'required|in:verbal_warning,written_warning,final_warning,suspension,termination',
            'violation_type' => 'required|string',
            'description' => 'required|string',
            'hr_notes' => 'nullable|string',
            'is_immediate' => 'boolean',
            'suspension_days' => 'nullable|integer|min:1|max:365',
            'suspension_start_date' => 'nullable|date',
        ]);

        $employee = User::findOrFail($data['employee_id']);
        abort_if($employee->company_id !== $companyId, 403);

        $suspensionEnd = null;
        if (!empty($data['suspension_days']) && !empty($data['suspension_start_date'])) {
            $suspensionEnd = \Carbon\Carbon::parse($data['suspension_start_date'])
                ->addDays((int)$data['suspension_days']);
        }

        $action = DisciplinaryAction::create([
            'company_id' => $companyId,
            'employee_id' => $employee->id,
            'action_by' => Auth::id(),
            'action_type' => $data['action_type'],
            'violation_type' => $data['violation_type'],
            'description' => $data['description'],
            'hr_notes' => $data['hr_notes'] ?? null,
            'is_immediate' => $data['is_immediate'] ?? false,
            'suspension_days' => $data['suspension_days'] ?? null,
            'suspension_start_date' => $data['suspension_start_date'] ?? null,
            'suspension_end_date' => $suspensionEnd,
            'status' => 'pending_acknowledgment',
        ]);

        if ($data['action_type'] === 'termination') {
            $employee->update(['employment_status' => 'terminated']);
        } elseif ($data['action_type'] === 'suspension' && $suspensionEnd) {
            $employee->update(['employment_status' => 'suspended']);
        }

        $actionTypeLabel = __("disciplinary.{$data['action_type']}");
        $violationLabel = __("disciplinary.{$data['violation_type']}");
        NotificationHelper::warning(
            $employee->id,
            __('disciplinary.page_title'),
            __('disciplinary.notify_created', [
                'type' => $actionTypeLabel,
                'reason' => $violationLabel,
            ]),
            route('admin.disciplinary.index')
        );

        return redirect()->route('admin.disciplinary.index')->with('success', __('disciplinary.action_created'));
    }

    public function acknowledge(Request $request, DisciplinaryAction $action)
    {
        abort_if($action->company_id !== Auth::user()->company_id, 403);
        abort_if($action->employee_id !== Auth::id(), 403);
        abort_if($action->status !== 'pending_acknowledgment', 403);

        $data = $request->validate([
            'employee_notes' => 'nullable|string',
        ]);

        $action->update([
            'status' => 'acknowledged',
            'acknowledged_at' => now(),
            'employee_notes' => $data['employee_notes'] ?? null,
        ]);

        return redirect()->back()->with('success', __('disciplinary.acknowledged_success'));
    }

    public function show(DisciplinaryAction $action)
    {
        abort_if($action->company_id !== Auth::user()->company_id, 403);
        $action->load(['employee', 'actionBy']);
        return response()->json($action);
    }

    public function destroy(DisciplinaryAction $action)
    {
        abort_if($action->company_id !== Auth::user()->company_id, 403);
        $action->delete();

        return redirect()->route('admin.disciplinary.index')->with('success', __('disciplinary.action_deleted'));
    }
}
