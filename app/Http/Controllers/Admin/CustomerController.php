<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::customers(); // Only get users with role 'user'
        
        // Apply search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }
        
        // Apply status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        $customers = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Append query parameters to pagination links
        $customers->appends($request->query());
        
        // Get customer statistics
        $customerCounts = [
            'total' => User::customers()->count(),
            'active' => User::customers()->where('status', 'active')->count(),
            'inactive' => User::customers()->where('status', 'inactive')->count(),
            'this_month' => User::customers()->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return view('admin.customers.index', compact('customers', 'customerCounts'));
    }

    public function show(User $customer)
    {
        // Ensure this is a customer (user role)
        if ($customer->role !== 'user') {
            abort(404);
        }
        
        $customer->load(['appointments']);
        return view('admin.customers.show', compact('customer'));
    }

    
    
    public function destroy(User $customer)
    {
        // Ensure this is a customer (user role)
        if ($customer->role !== 'user') {
            abort(404);
        }
        
        $customer->delete();
        
        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully!');
    }
}
