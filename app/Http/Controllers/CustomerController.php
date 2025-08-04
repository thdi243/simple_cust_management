<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Mail\NewCustomerMail;
use App\Mail\LoyalCustomerMail;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        // just authenticated users can access this page
        if (!Auth::check()) {
            return redirect()->route('/login');
        }

        return view('pages.customers.index');
    }

    public function store(Request $request)
    {
        $last = Customer::latest('user_id')->first();
        $increment = $last ? (int)substr($last->user_id, 8) + 1 : 1;
        $userId = now()->format('dmY') . str_pad($increment, 3, '0', STR_PAD_LEFT);

        $customer = Customer::create([
            'user_id' => $userId,
            'name' => $request->name,
            'email' => $request->email,
        ]);

        Mail::to($customer->email)->queue(new NewCustomerMail($customer));

        return response()->json(['message' => 'Customer berhasil ditambahkan']);
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $query = Customer::query();
            return DataTables::of($query)->make(true);
        }
    }

    public function edit($id)
    {
        $customer =  Customer::where('user_id', $id)->first();
        // var_dump($customer);

        if ($customer->status === 'LOYAL CUSTOMER') {
            return response()->json(['message' => 'Customer sudah loyal'], 400);
        }

        $customer->status = 'LOYAL CUSTOMER';
        $customer->save();

        // Kirim email via queue
        Mail::to($customer->email)->queue(new LoyalCustomerMail($customer));

        return response()->json(['message' => 'Status berhasil diubah dan email dikirim!']);
    }

    public function destroy(Customer $user)
    {
        $user->delete();
        return response()->json(['message' => 'Customer berhasil dihapus']);
    }
}
