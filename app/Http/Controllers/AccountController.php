<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $memberships = $user->memberships()->with(['plant', 'product'])->latest()->get();
        $orders = $user->orders()->with(['product', 'plant', 'latestPayment', 'certificate'])->latest()->get();
        $certificates = $user->certificates()->with(['plant', 'order'])->latest()->get();
        return view('account.index', compact('user', 'memberships', 'orders', 'certificates'));
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        $order->load(['product', 'plant', 'payments', 'shippingRequest', 'certificate', 'items']);
        return view('account.order', compact('order'));
    }

    public function downloadCertificate(Request $request, Certificate $certificate)
    {
        abort_unless($certificate->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        abort_unless($certificate->pdf_path && Storage::disk('local')->exists($certificate->pdf_path), 404, 'El certificado aún no está disponible.');
        return Storage::disk('local')->download($certificate->pdf_path, 'certificado-' . $certificate->certificate_number . '.pdf');
    }

    public function downloadCertificatePublic(Certificate $certificate)
    {
        abort_unless($certificate->pdf_path && Storage::disk('local')->exists($certificate->pdf_path), 404, 'El certificado no está disponible o el enlace expiró.');
        return Storage::disk('local')->download($certificate->pdf_path, 'certificado-' . $certificate->certificate_number . '.pdf');
    }
}
