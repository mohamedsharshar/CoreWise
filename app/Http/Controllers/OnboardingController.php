<?php

namespace App\Http\Controllers;

use App\Models\EmployeeOnboarding;
use App\Models\EmployeeOnboardingTask;
use App\Models\OnboardingTemplate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $templates = OnboardingTemplate::byCompany($companyId)
            ->with('items')
            ->orderBy('title')
            ->get();

        $query = EmployeeOnboarding::byCompany($companyId)
            ->with(['employee', 'template', 'assigner', 'tasks']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $onboardings = $query->latest()->paginate(20);

        $employees = User::where('company_id', $companyId)
            ->whereIn('employment_status', ['active', 'onboarding'])
            ->orderBy('name')
            ->get();

        $stats = [
            'total_onboardings' => EmployeeOnboarding::byCompany($companyId)->count(),
            'active_templates' => $templates->where('is_active', true)->count(),
            'in_progress' => EmployeeOnboarding::byCompany($companyId)->where('status', 'in_progress')->count(),
            'completed' => EmployeeOnboarding::byCompany($companyId)->where('status', 'completed')->count(),
        ];

        return view('admin.onboarding.index', compact('templates', 'onboardings', 'employees', 'stats'));
    }

    public function storeTemplate(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $data = $request->validate([
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'type' => 'required|in:onboarding,offboarding',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.title' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.is_required' => 'boolean',
        ]);

        $template = OnboardingTemplate::create([
            'company_id' => $companyId,
            'title' => $data['title'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'created_by' => Auth::id(),
        ]);

        foreach ($data['items'] as $i => $item) {
            $template->items()->create([
                'title' => $item['title'],
                'description' => $item['description'] ?? null,
                'is_required' => $item['is_required'] ?? true,
                'order' => $i,
            ]);
        }

        return redirect()->route('admin.onboarding.index')->with('success', __('onboarding.template_created'));
    }

    public function updateTemplate(Request $request, OnboardingTemplate $template)
    {
        $this->authorizeTemplate($template);

        $data = $request->validate([
            'title.ar' => 'required|string|max:255',
            'title.en' => 'required|string|max:255',
            'type' => 'required|in:onboarding,offboarding',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|exists:onboarding_template_items,id',
            'items.*.title' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.is_required' => 'boolean',
        ]);

        $template->update([
            'title' => $data['title'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $existingIds = [];
        foreach ($data['items'] as $i => $item) {
            $itemData = [
                'title' => $item['title'],
                'description' => $item['description'] ?? null,
                'is_required' => $item['is_required'] ?? true,
                'order' => $i,
            ];

            if (!empty($item['id'])) {
                /** @var \App\Models\OnboardingTemplateItem|null $templateItem */
                $templateItem = $template->items()->find((int) $item['id']);
                if ($templateItem) {
                    $templateItem->update($itemData);
                    $existingIds[] = $templateItem->id;
                }
            } else {
                /** @var \App\Models\OnboardingTemplateItem $new */
                $new = $template->items()->create($itemData);
                $existingIds[] = $new->id;
            }
        }

        $template->items()->whereNotIn('id', $existingIds)->delete();

        return redirect()->route('admin.onboarding.index')->with('success', __('onboarding.template_updated'));
    }

    public function showTemplate(OnboardingTemplate $template)
    {
        abort_if($template->company_id !== Auth::user()->company_id, 403);
        $template->load('items');
        return response()->json($template);
    }

    public function templatesList()
    {
        $companyId = Auth::user()->company_id;

        $templates = OnboardingTemplate::byCompany($companyId)
            ->where('type', 'onboarding')
            ->where(function ($query) {
                $query->whereNull('is_active')->orWhere('is_active', true);
            })
            ->withCount('items')
            ->orderBy('title')
            ->get(['id', 'title']);

        return response()->json([
            'templates' => $templates,
        ]);
    }

    public function showTasks(EmployeeOnboarding $onboarding)
    {
        abort_if($onboarding->company_id !== Auth::user()->company_id, 403);
        $onboarding->load(['tasks.completedBy', 'employee', 'template']);

        return response()->json([
            'assigner_name' => $onboarding->assigner->name ?? '-',
            'template_name' => $onboarding->template->title ?? '-',
            'status' => $onboarding->status,
            'total_tasks' => $onboarding->tasks->count(),
            'done_tasks' => $onboarding->tasks->where('is_completed', true)->count(),
            'tasks' => $onboarding->tasks->map(function ($t) {
                return [
                    'id' => $t->id,
                    'title' => $t->title,
                    'description' => $t->description,
                    'is_required' => $t->is_required,
                    'is_completed' => $t->is_completed,
                    'completed_by_name' => $t->completedBy->name ?? '-',
                    'completed_at_formatted' => $t->completed_at ? $t->completed_at->format('Y-m-d H:i') : '',
                ];
            }),
        ]);
    }

    public function destroyTemplate(OnboardingTemplate $template)
    {
        $this->authorizeTemplate($template);
        $template->delete();

        return redirect()->route('admin.onboarding.index')->with('success', __('onboarding.template_deleted'));
    }

    public function assignOnboarding(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $data = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'template_id' => 'required|exists:onboarding_templates,id',
            'start_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $employee = User::findOrFail($data['employee_id']);
        abort_if($employee->company_id !== $companyId, 403);

        $template = OnboardingTemplate::findOrFail((int) $data['template_id']);
        abort_if($template->company_id !== $companyId, 403);

        $onboarding = EmployeeOnboarding::create([
            'company_id' => $companyId,
            'employee_id' => $employee->id,
            'template_id' => $template->id,
            'type' => $template->type,
            'status' => 'in_progress',
            'start_date' => $data['start_date'] ?? now(),
            'assigned_by' => Auth::id(),
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($template->items as $item) {
            $onboarding->tasks()->create([
                'template_item_id' => $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'is_required' => $item->is_required,
                'order' => $item->order,
                'is_completed' => false,
            ]);
        }

        if ($employee->employment_status === 'active' && $template->type === 'onboarding') {
            $employee->update(['employment_status' => 'onboarding']);
        }

        return redirect()->route('admin.onboarding.index')->with('success', __('onboarding.onboarding_created'));
    }

    public function toggleTask(Request $request, EmployeeOnboardingTask $task)
    {
        $onboarding = $task->employeeOnboarding;
        abort_if($onboarding->company_id !== Auth::user()->company_id, 403);

        $task->update([
            'is_completed' => !$task->is_completed,
            'completed_at' => $task->is_completed ? null : now(),
            'completed_by' => $task->is_completed ? null : Auth::id(),
            'notes' => $request->filled('notes') ? $request->notes : ($task->is_completed ? null : $task->notes),
        ]);

        $this->updateOnboardingStatus($onboarding);

        return redirect()->back()->with('success', __('onboarding.completed_success'));
    }

    public function completeOnboarding(EmployeeOnboarding $onboarding)
    {
        abort_if($onboarding->company_id !== Auth::user()->company_id, 403);

        $onboarding->tasks()->update([
            'is_completed' => true,
            'completed_at' => now(),
            'completed_by' => Auth::id(),
        ]);

        $onboarding->update([
            'status' => 'completed',
            'completed_date' => now(),
        ]);

        if ($onboarding->type === 'onboarding') {
            $onboarding->employee()->update(['employment_status' => 'active']);
        } elseif ($onboarding->type === 'offboarding') {
            $onboarding->employee()->update(['employment_status' => 'terminated']);
        }

        return redirect()->back()->with('success', __('onboarding.onboarding_completed'));
    }

    public function cancelOnboarding(EmployeeOnboarding $onboarding)
    {
        abort_if($onboarding->company_id !== Auth::user()->company_id, 403);

        $onboarding->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', __('onboarding.onboarding_cancelled'));
    }

    protected function updateOnboardingStatus(EmployeeOnboarding $onboarding)
    {
        $total = $onboarding->tasks->count();
        $completed = $onboarding->tasks->where('is_completed', true)->count();

        if ($total === 0) return;

        if ($completed === $total) {
            $onboarding->update([
                'status' => 'completed',
                'completed_date' => now(),
            ]);
            if ($onboarding->type === 'onboarding') {
                $onboarding->employee()->update(['employment_status' => 'active']);
            } elseif ($onboarding->type === 'offboarding') {
                $onboarding->employee()->update(['employment_status' => 'terminated']);
            }
        } elseif ($onboarding->status === 'pending') {
            $onboarding->update(['status' => 'in_progress']);
        }
    }

    protected function authorizeTemplate(OnboardingTemplate $template)
    {
        abort_if($template->company_id !== Auth::user()->company_id, 403);
    }
}
