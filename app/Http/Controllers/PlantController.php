<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function show(Request $request, Plant $plant)
    {
        return $this->render($request, $plant);
    }

    public function showByCode(Request $request, Plant $plant)
    {
        return $this->render($request, $plant);
    }

    private function render(Request $request, Plant $plant)
    {
        $isOwner = $request->user() && (
            $request->user()->id === $plant->assigned_user_id ||
            $request->user()->id === $plant->sold_user_id ||
            $request->user()->isAdmin()
        );

        return view('plants.show', compact('plant', 'isOwner'));
    }
}
