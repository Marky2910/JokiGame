<?php

namespace App\Http\Controllers;

use App\Models\PaymentProof;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentProofController extends Controller
{
    public function verify(PaymentProof $paymentProof)
    {
        $paymentProof->update(['verified' => true]);
        return back()->with('success', 'Payment verified!');
    }

    public function store(Request $request, Order $order)
    {
        $request->validate([
            'image' => 'required|image',
        ]);

        $path = $request->file('image')->store('payment-proofs', 'public');

        PaymentProof::create([
            'order_id' => $order->id,
            'image' => $path
        ]);

        return back()->with('success', 'Payment proof uploaded!');
    }
}
