<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreCustomerRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        protected CustomerService $customerService
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Customer::class);

        $customers = $this->customerService->getActiveList(15, $request->input('search'));

        return view('staff.customers.index', compact('customers'));
    }

    public function show(Customer $customer): View
    {
        $this->authorize('view', $customer);

        $customer->load(['user', 'vehicles', 'repairOrders']);

        return view('staff.customers.show', compact('customer'));
    }

    public function create(): View
    {
        $this->authorize('create', Customer::class);

        return view('staff.customers.create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $this->authorize('create', Customer::class);

        $customer = $this->customerService->create($request->validated());

        return redirect()->route('staff.customers.index')
            ->with('success', "Đã thêm khách hàng {$customer->name} (Mã: {$customer->code}) thành công!");
    }
}
