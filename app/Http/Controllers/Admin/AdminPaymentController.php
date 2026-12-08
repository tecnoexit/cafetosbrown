<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Models\Plant;
use App\Models\PlantStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order.user', 'order.product', 'confirmer'])->latest()->paginate(30);
        return view('admin.payments.index', compact('payments'));
    }

    public function confirm(Request $request, Payment $payment)
    {
        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:1000']]);

        if ($payment->status === 'approved') {
            return back()->with('success', 'El pago ya estaba confirmado.');
        }

        $payment->update([
            'status' => 'approved',
            'paid_at' => now(),
            'confirmed_by' => $request->user()->id,
            'admin_note' => $data['admin_note'] ?? $payment->admin_note,
        ]);
        PaymentEvent::create([
            'payment_id' => $payment->id,
            'event_type' => 'approved',
            'payload' => ['admin_note' => $data['admin_note'] ?? null],
            'changed_by' => $request->user()->id,
        ]);

        $order = $payment->order;
        $order->update(['status' => 'paid']);

        if ($order->type === 'membership' && $order->membership_id) {
            $membership = $order->membership;
            if ($membership) {
                $nextDue = $membership->next_due_at && $membership->next_due_at->isFuture()
                    ? $membership->next_due_at->copy()->addMonth()
                    : now()->addMonth();
                $membership->update([
                    'status' => 'active',
                    'starts_at' => $membership->starts_at ?? now(),
                    'next_due_at' => $nextDue,
                    'ends_at' => null,
                    'cancelled_at' => null,
                ]);

                // Asignar planta disponible si no tiene una
                if (!$membership->plant_id) {
                    $plant = Plant::where('status', 'available')
                        ->where(function ($q) use ($order) {
                            $q->whereNull('product_id')
                              ->orWhere('product_id', $order->product_id)
                              ->orWhere('category_id', $order->product?->category_id);
                        })
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->first();
                    if ($plant) {
                        $plant->update([
                            'status' => 'assigned',
                            'assigned_user_id' => $order->user_id,
                            'product_id' => $plant->product_id ?: $order->product_id,
                        ]);
                        $membership->update(['plant_id' => $plant->id]);
                        PlantStatusHistory::create([
                            'plant_id' => $plant->id,
                            'from_status' => 'available',
                            'to_status' => 'assigned',
                            'reason' => 'membership_payment_confirmed',
                            'order_id' => $order->id,
                            'changed_by' => $request->user()->id,
                        ]);
                    }
                }
            }
        }

        if ($order->type === 'purchase') {
            if ($order->membership_id) {
                $m = $order->membership;
                if ($m && !$order->plant_id && $m->plant_id) {
                    $order->update(['plant_id' => $m->plant_id]);
                }
                if ($m) {
                    $m->update(['status' => 'ended_by_purchase', 'ends_at' => now()]);
                }
            }
            if ($order->plant_id) {
                $plant = $order->plant;
                if ($plant && in_array($plant->status, ['available', 'assigned', 'reserved'])) {
                    $plant->update([
                        'status' => 'sold',
                        'sold_user_id' => $order->user_id,
                        'assigned_user_id' => $plant->assigned_user_id ?: $order->user_id,
                    ]);
                }
            }
        }

        // Llevar al admin directo al pedido para emitir el certificado
        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pago confirmado. Ya podés generar el certificado PDF y enviarlo al comprador.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:1000']]);
        $payment->update([
            'status' => 'rejected',
            'admin_note' => $data['admin_note'] ?? $payment->admin_note,
            'confirmed_by' => $request->user()->id,
        ]);
        PaymentEvent::create([
            'payment_id' => $payment->id,
            'event_type' => 'rejected',
            'payload' => ['admin_note' => $data['admin_note'] ?? null],
            'changed_by' => $request->user()->id,
        ]);
        $payment->order()->update(['status' => 'failed']);
        return back()->with('success', 'Pago rechazado.');
    }

    public function receipt(Payment $payment)
    {
        abort_unless($payment->receipt_path && Storage::disk('local')->exists($payment->receipt_path), 404, 'Comprobante no disponible.');
        return Storage::disk('local')->download($payment->receipt_path);
    }
}
