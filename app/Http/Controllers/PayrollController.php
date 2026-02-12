<?php

namespace App\Http\Controllers;

use App\Http\Requests\RunPayrollRequest;
use App\Http\Resources\PayrollEntryResource;
use App\Models\PayrollEntry;
use App\Services\PayrollService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PayrollController extends Controller
{
    public function __construct(
        private readonly PayrollService $payrollService,
    ) {}

    public function run(RunPayrollRequest $request): JsonResponse
    {
        try {
            $entries = $this->payrollService->runForMonth($request->validated('month'));

            return response()->json([
                'message' => 'Payroll run successfully.',
                'data' => PayrollEntryResource::collection($entries->load('crewMember')),
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function show(string $month): AnonymousResourceCollection|JsonResponse
    {
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return response()->json([
                'message' => 'Invalid month format. Expected YYYY-MM.',
            ], 422);
        }

        $entries = PayrollEntry::with('crewMember')
            ->where('month', $month)
            ->get();

        return PayrollEntryResource::collection($entries);
    }
}
