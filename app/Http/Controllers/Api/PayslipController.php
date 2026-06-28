<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PayslipResource;
use App\Models\Payslip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    /**
     * List payslips for the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->integer('per_page', 20), 100);

        $payslips = Payslip::where('user_id', $request->user()->id)
            ->with('payrollRun:id,period,payment_date,status')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PayslipResource::collection($payslips->getCollection()),
            'meta' => [
                'current_page' => $payslips->currentPage(),
                'last_page' => $payslips->lastPage(),
                'per_page' => $payslips->perPage(),
                'total' => $payslips->total(),
            ],
        ]);
    }

    /**
     * Show a specific payslip.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $payslip = Payslip::where('user_id', $request->user()->id)
            ->with('payrollRun:id,period,payment_date,start_date,end_date,status')
            ->findOrFail($id);

        // Mark as viewed
        $payslip->markAsViewed();

        return response()->json([
            'success' => true,
            'data' => new PayslipResource($payslip),
        ]);
    }

    /**
     * Download payslip as PDF.
     */
    public function download(Request $request, int $id): JsonResponse
    {
        $payslip = Payslip::where('user_id', $request->user()->id)
            ->with(['payrollRun', 'user', 'employeeSalary'])
            ->findOrFail($id);

        // Mark as viewed
        $payslip->markAsViewed();

        // Return the download URL so the mobile app can fetch the PDF
        return response()->json([
            'success' => true,
            'data' => [
                'download_url' => route('payroll.webhook.payslip-pdf', $payslip->id),
                'payslip_number' => $payslip->payslip_number,
                'period' => $payslip->payrollRun?->period,
            ],
        ]);
    }
}
