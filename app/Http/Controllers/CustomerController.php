<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $type = $request->string('type')->trim()->toString();

        $customers = Customer::query()
            ->withCount('invoices')
            ->withSum('invoices', 'grand_total')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(phone) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(address) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(sales_person) LIKE ?', [$term]);
                });
            })
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $types = ['Bengkel', 'Toko Cat', 'Dealer', 'Lainnya'];

        return view('customers.index', compact('customers', 'search', 'type', 'types'));
    }

    public function create(): View
    {
        $types = ['Bengkel', 'Toko Cat', 'Dealer', 'Lainnya'];

        return view('customers.create', compact('types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|string|in:Bengkel,Toko Cat,Dealer,Lainnya',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'sales_person' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Customer $customer): View
    {
        $types = ['Bengkel', 'Toko Cat', 'Dealer', 'Lainnya'];

        return view('customers.edit', compact('customer', 'types'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|string|in:Bengkel,Toko Cat,Dealer,Lainnya',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'sales_person' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
