<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Return a paginated list of employees.
     */
    public function index(Request $request): JsonResponse
    {
        $employees = User::orderBy('name')->paginate(15);

        $data = $employees->getCollection()
            ->transform(fn (User $employee) => $employee->toPublicArray())
            ->all();

        return response()->json([
            'data' => $data,
            'pagination' => [
                'current_page' => $employees->currentPage(),
                'per_page' => $employees->perPage(),
                'total' => $employees->total(),
                'last_page' => $employees->lastPage(),
            ],
        ]);
    }

    /**
     * Return a single employee record.
     */
    public function show(User $employee): JsonResponse
    {
        return response()->json([
            'data' => $employee->toPublicArray(),
        ]);
    }
}
