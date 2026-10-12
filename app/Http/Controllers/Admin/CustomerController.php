<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCustomerRequest;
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

        $customers = $this->customerService->getList(15, $request->input('search'));

        return view('admin.customers.index', compact('customers'));
    }

    public function show(Customer $customer): View
    {
        $this->authorize('view', $customer);

        $customer->load(['user', 'vehicles' => fn($q) => $q->withTrashed(), 'repairOrders']);

        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        $this->authorize('update', $customer);

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $this->authorize('update', $customer);

        $this->customerService->update($customer, $request->validated());

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', "Đã cập nhật thông tin khách hàng {$customer->name}!");
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $this->authorize('delete', $customer);

        $this->customerService->hide($customer);

        return redirect()->route('admin.customers.index')
            ->with('success', "Đã ẩn khách hàng {$customer->name}!");
    }

    public function restore(int $id): RedirectResponse
    {
        $customer = Customer::withTrashed()->findOrFail($id);
        $this->authorize('restore', $customer);

        $this->customerService->restore($customer);

        return redirect()->route('admin.customers.index')
            ->with('success', "Đã khôi phục khách hàng {$customer->name}!");
    }
}
