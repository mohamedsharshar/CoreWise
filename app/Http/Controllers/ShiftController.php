<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ShiftController extends Controller
{
    /**
     * Display a listing of the shifts.
     */
    public function index()
    {
        return view('admin.shifts.index');
    }

    /**
     * Create a new shift and calculate expected work minutes automatically.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'shift_type' => 'required|in:fixed,flexible',
            'color' => 'nullable|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'is_overnight' => 'boolean',
            'grace_before' => 'integer|min:0',
            'grace_after' => 'integer|min:0',
            'attendance_cutoff_minutes' => 'integer|min:0',
            'late_grace_time' => 'integer|min:0',
            'early_leave_grace_time' => 'integer|min:0',
            'break_duration' => 'integer|min:0',
            'working_days' => 'nullable|array',
            'is_overtime_allowed' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // تطبيق النصيحة الإضافية رقم 1: حساب مدة الشيفت
        $start = Carbon::parse($validated['start_time']);
        $end = Carbon::parse($validated['end_time']);

        // إذا كان الشيفت ليلى (بيمتد لليوم التاني)
        $isOvernight = $request->boolean('is_overnight');
        if ($isOvernight) {
            $end->addDay();
        }

        // حساب الدقائق وخصم وقت الراحة
        $breakDuration = $request->input('break_duration', 0);
        $expectedMinutes = $start->diffInMinutes($end) - $breakDuration;

        // دمج المدة المحسوبة مع البيانات المدخلة
        $validated['expected_work_minutes'] = $expectedMinutes;
        $validated['is_overnight'] = $isOvernight;
        
        // ربط الشيفت بالشركة الحالية
        $validated['company_id'] = auth()->user()->company_id;

        $shift = Shift::create($validated);

        return response()->json([
            'message' => 'تم إنشاء الشيفت بنجاح!',
            'shift' => $shift
        ]);
    }

    /**
     * Assign a shift to an employee, handling history logic.
     */
    public function assignToEmployee(Request $request, User $employee)
    {
        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'start_date' => 'required|date',
        ]);

        $newShiftId = $request->shift_id;
        $startDate = Carbon::parse($request->start_date);

        // تطبيق النصيحة الإضافية رقم 2: إغلاق الشيفت القديم
        // البحث عن الشيفت الحالي النشط للموظف
        $currentShift = $employee->currentShift()->first();

        if ($currentShift) {
            // لو الموظف عنده شيفت نفس اللي بنختاره، مفيش داعي للعملية
            if ($currentShift->id == $newShiftId) {
                return response()->json(['message' => 'الموظف موجود بالفعل في هذا الشيفت']);
            }

            // إغلاق الشيفت القديم بتحديث الـ end_date ليكون يوم قبل بداية الشيفت الجديد
            // و تحويل is_active إلى false
            $employee->shifts()->updateExistingPivot($currentShift->id, [
                'end_date' => $startDate->copy()->subDay()->toDateString(),
                'is_active' => false,
            ]);
        }

        // إضافة الشيفت الجديد
        $employee->shifts()->attach($newShiftId, [
            'start_date' => $startDate->toDateString(),
            'end_date' => null, // null تعني أنه مستمر
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'تم تعيين الشيفت للموظف بنجاح'
        ]);
    }
}
