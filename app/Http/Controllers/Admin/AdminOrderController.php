<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Order;
use App\Models\Plant;
use App\Models\PlantStatusHistory;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user','product','latestPayment','shippingRequest','certificate'])->latest()->paginate(30);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user','product','plant','membership','items','payments.confirmer','shippingRequest','certificate']);
        return view('admin.orders.show', compact('order'));
    }

    public function issueCertificate(Request $request, Order $order)
    {
        abort_unless($order->status === 'paid', 400, 'La orden debe estar pagada para emitir certificado.');
        $order->load(['user','product','plant','certificate','membership.plant']);

        $regenerate = (bool) $order->certificate;

        DB::transaction(function () use ($order, $request) {
            $plant = $order->plant ?: $order->membership?->plant;

            if ($order->type === 'purchase' && $plant && $plant->status !== 'sold') {
                $from = $plant->status;
                $plant->update([
                    'status' => 'sold',
                    'sold_user_id' => $order->user_id,
                    'assigned_user_id' => $plant->assigned_user_id ?: $order->user_id,
                ]);
                PlantStatusHistory::create([
                    'plant_id' => $plant->id,
                    'from_status' => $from,
                    'to_status' => 'sold',
                    'reason' => 'purchase_payment_confirmed',
                    'order_id' => $order->id,
                    'changed_by' => $request->user()->id,
                ]);
            }

            if ($order->type === 'purchase' && $order->membership_id) {
                $m = $order->membership;
                if ($m) $m->update(['status' => 'ended_by_purchase', 'ends_at' => now()]);
            }

            if ($order->type === 'membership' && $order->membership_id && $plant && $plant->status === 'available') {
                $from = $plant->status;
                $plant->update(['status' => 'assigned', 'assigned_user_id' => $order->user_id]);
                PlantStatusHistory::create([
                    'plant_id' => $plant->id,
                    'from_status' => $from,
                    'to_status' => 'assigned',
                    'reason' => 'membership_payment_confirmed',
                    'order_id' => $order->id,
                    'changed_by' => $request->user()->id,
                ]);
            }
        });

        $order->refresh()->load(['plant','membership.plant']);
        $plant = $order->plant ?: $order->membership?->plant;

        $type = $order->type === 'membership' ? 'adoption' : 'purchase';
        $number = 'CT-' . now()->format('Ymd') . '-' . str_pad((string)$order->id, 5, '0', STR_PAD_LEFT);

        $trackingUrl = $plant?->tracking_url;
        $qrValue = $trackingUrl ?: ($plant ? route('plants.show', $plant) : route('catalog.index'));

        $qrDataUri = '';
        try {
            $qr = new QrCode($qrValue);
            $writer = new PngWriter();
            $qrDataUri = $writer->write($qr)->getDataUri();
        } catch (\Throwable $e) {
            $qrDataUri = '';
        }

        $payload = [
            'site' => Setting::get('site_name', 'CafetosBrown'),
            'buyer_name' => $order->user->name,
            'buyer_email' => $order->user->email,
            'order_id' => $order->id,
            'type' => $type,
            'product' => $order->product?->name,
            'plant_code' => $plant?->code,
            'plant_name' => $plant?->name,
            'tracking_url' => $trackingUrl,
            'issued_at' => now()->format('d/m/Y H:i'),
            'price_ars' => $order->total_ars,
        ];

        $pdf = Pdf::loadView('certificates.pdf', [
            'certificateNumber' => $number,
            'order' => $order,
            'plant' => $plant,
            'payload' => $payload,
            'qrDataUri' => $qrDataUri,
            'qrValue' => $qrValue,
        ])->setPaper('a4', 'landscape');

        $path = 'certificates/certificate-' . $number . '.pdf';
        Storage::disk('local')->put($path, $pdf->output());

        if ($regenerate && $order->certificate) {
            $oldPath = $order->certificate->pdf_path;
            if ($oldPath && $oldPath !== $path && Storage::disk('local')->exists($oldPath)) {
                Storage::disk('local')->delete($oldPath);
            }
            $order->certificate->update([
                'pdf_path' => $path,
                'qr_value' => $qrValue,
                'issued_at' => now(),
                'payload_snapshot' => $payload,
                'issued_by' => $request->user()->id,
            ]);
            return back()->with('success', 'Certificado PDF regenerado con los datos actuales de la planta.');
        }

        Certificate::create([
            'user_id' => $order->user_id,
            'plant_id' => $plant?->id,
            'order_id' => $order->id,
            'type' => $type,
            'certificate_number' => $number,
            'pdf_path' => $path,
            'qr_value' => $qrValue,
            'issued_at' => now(),
            'payload_snapshot' => $payload,
            'issued_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Certificado PDF emitido correctamente.');
    }

    public function updateShipping(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,ready_for_pickup,shipped,delivered,cancelled'],
            'tracking_code' => ['nullable','string','max:120'],
            'notes' => ['nullable','string','max:1000'],
        ]);
        $shipping = $order->shippingRequest;
        if (!$shipping) return back()->withErrors(['shipping' => 'La orden no tiene solicitud de envío/retiro.']);
        $shipping->update($data);
        return back()->with('success', 'Estado de envío/retiro actualizado.');
    }
}
