<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller; //make middleware available in this file



class EmployeeController extends Controller
{
  public function __construct()
    {
      $this->middleware('auth'); // Ensures that only authenticated users can access this controller's methods
    }

    public function index()
    {
      if (Auth::user()->role === 'admin') {
        $employees = Employee::with('department')->get(); // Admin sees all employees (prepared statement)
        return view('dashboard', compact('employees'));
      } else {        
        $employee = Auth::user()->employee; // prepared statement
        return view('dashboard', compact('employee'));
      }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $departments = Department::all();
      return view('add', compact('departments')); // Pass departments to the view
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      // Validate data based on customised rules
      $validated = $request->validate([
        'fname' => 'required|string|max:100',
        'lname' => 'required|string|max:100',
        'email' => 'required|email|unique:employees,email',
        'position' => 'required|string|max:100',
        'department' => 'required|exists:departments,id',
        'employment_type' => 'required|string|max:50',
        'contract_type' => 'required|string|max:50',
        'status' => 'required|string|max:50',
        'date_of_birth' => 'required|date|before_or_equal:today',
        'date_of_employment' => 'required|date',
        'salary' => 'required|numeric|min:0',
        'phone' => ['required', 'string', 'regex:/^\+1 \(\d{3}\) \d{3}-\d{4}$/'],
      ]);

      // Sanitize input to prevent XSS and trim unnecessary spaces
      $validated['fname'] = htmlspecialchars(trim($validated['fname']), ENT_QUOTES, 'UTF-8');
      $validated['lname'] = htmlspecialchars(trim($validated['lname']), ENT_QUOTES, 'UTF-8');
      $validated['position'] = htmlspecialchars(trim($validated['position']), ENT_QUOTES, 'UTF-8');
      $validated['phone'] = $this->normalizePhone($validated['phone']);
      
      // Create the User account first (prepared statement)
      $user = User::create([
        'name' => $validated['fname'] . ' ' . $validated['lname'],
        'email' => $validated['email'], // Using the new email field
        'password' => bcrypt('password'), // Default password
        'role' => 'employee', // Assign 'employee' role by default
        ]);
        
      // Now create the Employee, including the user_id in the creation (prepared statement)
      $employee = Employee::create([
        'first_name' => $validated['fname'],
        'last_name' => $validated['lname'],
        'email' => $validated['email'],
        'position' => $validated['position'],
        'department_id' => $validated['department'],
        'employment_type' => $validated['employment_type'],
        'contract_type' => $validated['contract_type'],
        'status' => $validated['status'],
        'date_of_birth' => $validated['date_of_birth'],
        'date_of_employment' => $validated['date_of_employment'],
        'salary' => $validated['salary'],
        'phone' => $validated['phone'],
        'user_id' => $user->id, // Associate the created user with the employee
        ]);

      return redirect()->route('dashboard')->with('success', 'Employee created successfully and user account created.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
      // Check if an 'id' is provided in the request
      if ($request->has('id') && !empty($request->input('id'))) {
        // Validate the 'id' input
        $validated = $request->validate([
          'id' => 'required|integer|exists:employees,id',
        ]);
                
        $employee = Employee::find($validated['id']); // this prepared statement will be converted by Laravel to: SELECT * FROM employees WHERE id = :id;
        return view('dashboard', compact('employee'));
      }
      else {
      $employees = Employee::all();
      return view('dashboard', compact('employees'));
    }}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
      $employee = Employee::findOrFail($id); // Use findOrFail to ensure the employee exists
      
      $departments = Department::all();      
      
      return view('edit', compact('employee', 'departments'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
      $validated = $request->validate([
        'fname' => 'required|string|max:100',
        'lname' => 'required|string|max:100',
        'email' => 'required|email|unique:employees,email,' . $id,
        'position' => 'required|string|max:100',
        'department' => 'required|exists:departments,id',
        'employment_type' => 'required|string|max:50',
        'contract_type' => 'required|string|max:50',
        'status' => 'required|string|max:50',
        'date_of_birth' => 'required|date|before_or_equal:today',
        'date_of_employment' => 'required|date',
        'salary' => 'required|numeric|min:0',
        'phone' => ['required', 'string', 'regex:/^\+1 \(\d{3}\) \d{3}-\d{4}$/'],
      ]);

      // Sanitize input to prevent XSS and trim unnecessary spaces
      $validated['fname'] = htmlspecialchars(trim($validated['fname']), ENT_QUOTES, 'UTF-8');
      $validated['lname'] = htmlspecialchars(trim($validated['lname']), ENT_QUOTES, 'UTF-8');
      $validated['position'] = htmlspecialchars(trim($validated['position']), ENT_QUOTES, 'UTF-8');
      $validated['phone'] = $this->normalizePhone($validated['phone']);
      
      $employee = Employee::findOrFail($id);
      
      $employee->update([
        'first_name' => $validated['fname'],
        'last_name' => $validated['lname'],
        'email' => $validated['email'],
        'position' => $validated['position'],
        'department_id' => $validated['department'],
        'employment_type' => $validated['employment_type'],
        'contract_type' => $validated['contract_type'],
        'status' => $validated['status'],
        'date_of_birth' => $validated['date_of_birth'],
        'date_of_employment' => $validated['date_of_employment'],
        'salary' => $validated['salary'],
        'phone' => $validated['phone'],
      ]);
      
      // Update the user associated with the employee
      if ($employee->user) {
        $employee->user->update([
          'name' => $validated['fname'] . ' ' . $validated['lname'],
          'email' => $validated['email'],
        ]);
      }
        
      return redirect()->route('dashboard')->with('success', 'Employee record updated successfully and user account updated.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
      if (Auth::user()->role !== 'admin') {
        return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
      }

      // Delete the associated user account (if exists)
      if ($employee->user) {
        $employee->user->delete();  // This deletes the related User account
      }
            
      $employee->delete();
      
      return redirect()->route('dashboard')->with('success', 'Employee deleted successfully.');
    }


    /**
     * Normalize a phone number to +1 (XXX) XXX-XXXX.
     * Accepts digits-only strings (10 or 11 digits) or already-formatted strings.
     */
    private function normalizePhone(string $phone): string
    {
        // If already in correct format, return as-is
        if (preg_match('/^\+1 \(\d{3}\) \d{3}-\d{4}$/', $phone)) {
            return $phone;
        }

        // Strip all non-digits
        $digits = preg_replace('/\D/', '', $phone);

        // Drop leading country code 1 if 11 digits
        if (strlen($digits) === 11 && str_starts_with($digits, '1')) {
            $digits = substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            return '+1 (' . substr($digits, 0, 3) . ') ' . substr($digits, 3, 3) . '-' . substr($digits, 6, 4);
        }

        // Fallback: return sanitized original
        return htmlspecialchars(trim($phone), ENT_QUOTES, 'UTF-8');
    }
  }