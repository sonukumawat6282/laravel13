<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('details')->get();
  
        return view('employee.index' ,compact('employees'));
    }

    public function create()
    {
        return view('employee.create');
    }

    public function store(Request $request)
    { 
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|string|max:20',
            'salary' => 'required|numeric|min:0',
        ]);

        $employee = Employee::create([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $employee->details()->create([
            'phone' => $request->phone,
            'salary' => $request->salary,
        ]);

        return redirect()->route('employees.create')
            ->with('success', 'Employee created successfully!');
    }


   public function getEmployee(Request $request)
{
    $employees = Employee::with('details')
        ->paginate(10);

    return response()->json([
        'status' => true,
        'data' => $employees->items(),
        'current_page' => $employees->currentPage(),
        'last_page' => $employees->lastPage(),
        'per_page' => $employees->perPage(),
        'total' => $employees->total()
    ]);
}

public function destroy($id){
    $employee = Employee::findOrFail($id);
    $employee->delete();

    return response()->json(
        ['status' => true, 'message' => 'Employee deleted successfully!']
    );
}
}
