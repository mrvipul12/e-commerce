<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $gateways = PaymentGateway::orderBy('sort_order')->latest()->get();
        return view('admin.payment_gateways.index', compact('gateways'));
    }

    public function create()
    {
        return view('admin.payment_gateways.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:payment_gateways,code',
            'is_active' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
            'mode' => 'required|in:sandbox,live',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['is_default'] = $request->has('is_default');
        $data['credentials'] = $request->input('credentials', []);
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('payment-gateways', 'public');
        }

        if ($data['is_default']) {
            PaymentGateway::query()->update(['is_default' => false]);
        }

        PaymentGateway::create($data);

        return redirect()->route('admin.payment-gateways.index')
            ->with('success', 'Payment gateway created successfully.');
    }

    public function edit(PaymentGateway $payment_gateway)
    {
        return view('admin.payment_gateways.edit', ['gateway' => $payment_gateway]);
    }

    public function update(Request $request, PaymentGateway $payment_gateway)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:payment_gateways,code,' . $payment_gateway->id,
            'is_active' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
            'mode' => 'required|in:sandbox,live',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['is_default'] = $request->has('is_default');
        $data['credentials'] = $request->input('credentials', []);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($payment_gateway->image) {
                Storage::disk('public')->delete($payment_gateway->image);
            }
            $data['image'] = $request->file('image')
                ->store('payment-gateways', 'public');
        }

        if ($data['is_default']) {
            PaymentGateway::where('id', '!=', $payment_gateway->id)->update(['is_default' => false]);
        }

        $payment_gateway->update($data);

        return redirect()->route('admin.payment-gateways.index')
            ->with('success', 'Payment gateway updated successfully.');
    }

    public function destroy(PaymentGateway $payment_gateway)
    {
        $payment_gateway->delete();

        return redirect()->route('admin.payment-gateways.index')
            ->with('success', 'Payment gateway deleted successfully.');
    }

    public function toggleActive(PaymentGateway $payment_gateway)
    {
        $payment_gateway->update([
            'is_active' => ! $payment_gateway->is_active,
        ]);

        return back()->with('success', 'Payment gateway status updated.');
    }
}