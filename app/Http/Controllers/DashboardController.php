<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the dashboard page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('pages.dashboard');
    }

    public function getCustomerStats()
    {
        $newCustomers = Customer::where('status', 'NEW CUSTOMER')->count();
        $loyalCustomers = Customer::where('status', 'LOYAL CUSTOMER')->count();

        return response()->json([
            'new' => $newCustomers,
            'loyal' => $loyalCustomers
        ]);
    }
}
