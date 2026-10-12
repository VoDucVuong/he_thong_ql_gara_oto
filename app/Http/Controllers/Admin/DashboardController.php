<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $staffCount = User::where('role', 'staff')->count();
        $customerCount = Customer::count();
        $customerLinkedCount = Customer::whereNotNull('user_id')->count();
        $customerGuestCount = Customer::whereNull('user_id')->count();

        return view('admin.dashboard', compact(
            'staffCount',
            'customerCount',
            'customerLinkedCount',
            'customerGuestCount'
        ));
    }
}
