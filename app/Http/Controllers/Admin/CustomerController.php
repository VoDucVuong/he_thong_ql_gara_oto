<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCustomerRequest;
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

        $search    = $request->input('search');
        $tab       = $request->input('tab', 'active');
        $customers = $this->customerService->getList(15, $search, $tab);
        $counts    = $this->customerService->getCounts($search);

        return view('admin.customers.index', compact('customers', 'search', 'tab', 'counts'));
    }

    public function create(): View
    {
        $this->authorize('create', Customer::class);

        return view('admin.customers.create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $this->authorize('create', Customer::class);

        $customer = $this->customerService->create($request->validated());

        return redirect()->route('admin.customers.index')
            ->with('success', "Đã thêm khách hàng {$customer->name} (Mã: {$customer->code}) thành công!");
    }

    public function show(Customer $customer): View
    {
        $this->authorize('view', $customer);

        $customer->load(['user', 'vehicles' => fn($q) => $q->withTrashed()]);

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

        return redirect()->route('admin.customers.index')
            ->with('success', "Đã cập nhật thông tin khách hàng {$customer->name}!");
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $this->authorize('delete', $customer);

        try {
            $this->customerService->hide($customer);
            return redirect()->route('admin.customers.index')
                ->with('success', "Đã xóa khách hàng {$customer->name}!");
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function restore(int $id): RedirectResponse
    {
        $customer = Customer::withTrashed()->findOrFail($id);
        $this->authorize('restore', $customer);

        $this->customerService->restore($customer);

        return redirect()->route('admin.customers.index', ['tab' => 'trashed'])
            ->with('success', "Đã khôi phục khách hàng {$customer->name}!");
    }
}
