<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Plant;
use App\Models\PlantStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMembershipController extends Controller
{
    public function index()
    {
        $memberships = Membership::with(['user', 'plant', 'product'])
            ->orderByRaw("CASE status WHEN 'active' THEN 0 WHEN 'past_due' THEN 1 WHEN 'pending_payment' THEN 2 ELSE 3 END")
            ->orderBy('id')
            ->paginate(30);

        $availablePlants = Plant::where('status', 'available')->orderBy('code')->get();

        return view('admin.memberships.index', compact('memberships', 'availablePlants'));
    }

    public function assignPlant(Request $request, Membership $membership)
    {
        $data = $request->validate([
            'plant_id' => ['required', 'exists:plants,id'],
        ]);

        $result = DB::transaction(function () use ($data, $membership, $request) {
            $membership = Membership::where('id', $membership->id)->lockForUpdate()->firstOrFail();
            $plant = Plant::where('id', $data['plant_id'])->lockForUpdate()->firstOrFail();

            if (!in_array($membership->status, ['active', 'past_due'])) {
                return ['error' => 'Solo se puede asignar planta a membresías activas o vencidas.'];
            }
            if ($membership->plant_id) {
                return ['error' => 'La membresía ya tiene una planta asignada (' . $membership->plant->code . ').'];
            }
            if ($plant->status !== 'available') {
                return ['error' => 'La planta ' . $plant->code . ' no está disponible (estado: ' . $plant->status . ').'];
            }

            $from = $plant->status;
            $plant->update([
                'status' => 'assigned',
                'assigned_user_id' => $membership->user_id,
                'product_id' => $plant->product_id ?: $membership->product_id,
            ]);
            $membership->update(['plant_id' => $plant->id]);

            PlantStatusHistory::create([
                'plant_id' => $plant->id,
                'from_status' => $from,
                'to_status' => 'assigned',
                'reason' => 'admin_manual_assignment',
                'order_id' => null,
                'changed_by' => $request->user()->id,
            ]);

            return ['ok' => 'Planta ' . $plant->code . ' asignada a ' . $membership->user->name . '.'];
        });

        if (isset($result['error'])) {
            return back()->withErrors(['assign' => $result['error']]);
        }
        return back()->with('success', $result['ok']);
    }
}
