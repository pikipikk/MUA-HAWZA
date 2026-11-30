<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransportFeeRequest;
use App\Models\TransportFee;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransportFeeController extends Controller
{
    public function index(): View
    {
        return view('admin.transport-fees.index', ['fees' => TransportFee::orderBy('fee')->get()]);
    }

    public function create(): View
    {
        return view('admin.transport-fees.create');
    }

    public function store(StoreTransportFeeRequest $request): RedirectResponse
    {
        TransportFee::create($request->validated());

        return redirect()->route('admin.transport-fees.index')->with('success', 'Biaya transport berhasil ditambahkan.');
    }

    public function edit(TransportFee $transportFee): View
    {
        return view('admin.transport-fees.edit', ['fee' => $transportFee]);
    }

    public function update(StoreTransportFeeRequest $request, TransportFee $transportFee): RedirectResponse
    {
        $transportFee->update($request->validated());

        return redirect()->route('admin.transport-fees.index')->with('success', 'Biaya transport berhasil diperbarui.');
    }

    public function destroy(TransportFee $transportFee): RedirectResponse
    {
        $transportFee->delete();

        return redirect()->route('admin.transport-fees.index')->with('success', 'Biaya transport berhasil dihapus.');
    }
}
