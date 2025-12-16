<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    /**
     * LIST + PAGINATION
     */
    public function index()
    {
        // PAGINATOR agar ->links() tidak error
        $employees = User::orderBy('name')->paginate(10);

        return view('admin.payroll.salary.index', compact('employees'));
    }

    /**
     * UPDATE SALARY
     */
    public function update(Request $request, $userId)
    {
        $request->validate([
            'salary' => 'required|numeric|min:0'
        ]);

        $user = User::findOrFail($userId);
        $user->salary = $request->salary;
        $user->save();

        return redirect()
            ->back()
            ->with('success', 'Gaji karyawan berhasil diperbarui.');
    }
}
