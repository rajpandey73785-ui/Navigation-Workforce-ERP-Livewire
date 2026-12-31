<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Client;
use App\Models\Employee;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $companyId = auth()->user()->company_id;

        $totalEmployees = 0;
        $totalClients = 0;
        $todayAttendance = 0;

        if ($companyId !== null) {
            $totalEmployees = Employee::where('company_id', $companyId)->count();

            $totalClients = Client::where('company_id', $companyId)->count();

            $todayAttendance = Attendance::where('company_id', $companyId)
                ->whereDate('date', today())
                ->count();
        }

        return view('dashboard', [
            'totalEmployees' => $totalEmployees,
            'totalClients' => $totalClients,
            'todayAttendance' => $todayAttendance,
        ]);
    }
}
