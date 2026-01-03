<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        return Employee::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:employees',
            'name' => 'required',
            'gender' => 'nullable',
            'email' => 'nullable|email',
            'phone' => 'nullable',

            'department_id' => 'nullable',
            'position_id' => 'nullable',
            'start_date' => 'nullable|date',
            'status' => 'nullable',
        ]);

        return Employee::create($data);
    }

    public function show($id)
    {
        return Employee::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return $employee;
    }

    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();

        return response()->json(['message' => 'Employee deleted']);
    }
}
