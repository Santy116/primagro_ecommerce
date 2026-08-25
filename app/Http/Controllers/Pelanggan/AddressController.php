<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = CustomerAddress::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('pelanggan.addresses.index', compact('addresses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $hasAddress = CustomerAddress::query()
                ->where('user_id', $request->user()->id)
                ->exists();

            $isDefault = ! $hasAddress
                || (bool) ($validated['is_default'] ?? false);

            if ($isDefault) {
                CustomerAddress::query()
                    ->where('user_id', $request->user()->id)
                    ->update([
                        'is_default' => false,
                    ]);
            }

            CustomerAddress::create([
                'user_id' => $request->user()->id,
                'label' => trim($validated['label']),
                'recipient_name' => trim($validated['recipient_name']),
                'phone' => trim($validated['phone']),
                'address' => trim($validated['address']),
                'is_default' => $isDefault,
            ]);
        });

        return redirect()
            ->route('pelanggan.addresses.index')
            ->with('status', 'address-created');
    }

    public function update(
        Request $request,
        CustomerAddress $address
    ): RedirectResponse {
        $this->ensureOwnership($request, $address);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use (
            $request,
            $address,
            $validated
        ) {
            $makeDefault = (bool) (
                $validated['is_default'] ?? false
            );

            if ($makeDefault) {
                CustomerAddress::query()
                    ->where('user_id', $request->user()->id)
                    ->where('id', '!=', $address->id)
                    ->update([
                        'is_default' => false,
                    ]);
            }

            $address->update([
                'label' => trim($validated['label']),
                'recipient_name' => trim(
                    $validated['recipient_name']
                ),
                'phone' => trim($validated['phone']),
                'address' => trim($validated['address']),
                'is_default' => $address->is_default
                    || $makeDefault,
            ]);
        });

        return redirect()
            ->route('pelanggan.addresses.index')
            ->with('status', 'address-updated');
    }

    public function setDefault(
        Request $request,
        CustomerAddress $address
    ): RedirectResponse {
        $this->ensureOwnership($request, $address);

        DB::transaction(function () use ($request, $address) {
            CustomerAddress::query()
                ->where('user_id', $request->user()->id)
                ->update([
                    'is_default' => false,
                ]);

            $address->update([
                'is_default' => true,
            ]);
        });

        return redirect()
            ->route('pelanggan.addresses.index')
            ->with('status', 'address-default');
    }

    public function destroy(
        Request $request,
        CustomerAddress $address
    ): RedirectResponse {
        $this->ensureOwnership($request, $address);

        DB::transaction(function () use ($request, $address) {
            $wasDefault = $address->is_default;

            $address->delete();

            if ($wasDefault) {
                $replacement = CustomerAddress::query()
                    ->where('user_id', $request->user()->id)
                    ->latest()
                    ->first();

                if ($replacement) {
                    $replacement->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return redirect()
            ->route('pelanggan.addresses.index')
            ->with('status', 'address-deleted');
    }

    private function ensureOwnership(
        Request $request,
        CustomerAddress $address
    ): void {
        abort_unless(
            (int) $address->user_id
                === (int) $request->user()->id,
            404
        );
    }
}