<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPlantController extends Controller
{
    public function index()
    {
        $plants = Plant::with(['category','product','assignedUser'])->latest()->paginate(50);
        $categories = Category::orderBy('sort_order')->get();
        $products = Product::orderBy('name')->get();
        return view('admin.plants.index', compact('plants','categories','products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','string','max:30','unique:plants,code'],
            'category_id' => ['nullable','exists:categories,id'],
            'product_id' => ['nullable','exists:products,id'],
            'name' => ['nullable','string','max:120'],
            'variety' => ['nullable','string','max:120'],
            'germination_date' => ['nullable','date'],
            'description' => ['nullable','string'],
            'tracking_url' => ['nullable','string','max:255'],
            'tracking_code' => ['nullable','string','max:120'],
            'status' => ['required','in:available,assigned,sold,reserved,inactive'],
            'photo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);
        $data['qr_token'] = bin2hex(random_bytes(16));
        if ($request->hasFile('photo')) {
            $data['photo_url'] = 'storage/' . $request->file('photo')->store('plants', 'public');
        }
        Plant::create($data);
        return back()->with('success','Planta creada.');
    }

    public function update(Request $request, Plant $plant)
    {
        $data = $request->validate([
            'code' => ['required','string','max:30','unique:plants,code,'.$plant->id],
            'category_id' => ['nullable','exists:categories,id'],
            'product_id' => ['nullable','exists:products,id'],
            'name' => ['nullable','string','max:120'],
            'variety' => ['nullable','string','max:120'],
            'germination_date' => ['nullable','date'],
            'description' => ['nullable','string'],
            'tracking_url' => ['nullable','string','max:255'],
            'tracking_code' => ['nullable','string','max:120'],
            'status' => ['required','in:available,assigned,sold,reserved,inactive'],
            'photo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);
        if ($request->hasFile('photo')) {
            // eliminar foto anterior si existía
            if ($plant->photo_url && str_starts_with($plant->photo_url, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $plant->photo_url));
            }
            $data['photo_url'] = 'storage/' . $request->file('photo')->store('plants', 'public');
        }
        $plant->update($data);
        return back()->with('success','Planta actualizada.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv' => ['required','file','mimes:csv,txt','max:2048'],
        ]);

        $file = $request->file('csv');
        $raw = file_get_contents($file->getRealPath());
        if ($raw === false || trim($raw) === '') {
            return back()->withErrors(['csv' => 'El archivo CSV está vacío.']);
        }

        // Quitar BOM y detectar separador (coma o punto y coma)
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
        $firstLine = strtok($raw, "\r\n");
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $lines = preg_split('/\r\n|\r|\n/', trim($raw));
        $header = str_getcsv(array_shift($lines), $delimiter);
        $header = array_map(fn($h) => $this->normalizeHeader($h), $header);

        $aliases = [
            'codigo' => 'code', 'cod' => 'code',
            'nombre' => 'name', 'variedad' => 'variety',
            'germinacion' => 'germination_date', 'fecha_germinacion' => 'germination_date', 'fecha de germinacion' => 'germination_date',
            'descripcion' => 'description', 'url_seguimiento' => 'tracking_url', 'url de seguimiento' => 'tracking_url',
            'seguimiento' => 'tracking_url', 'codigo_seguimiento' => 'tracking_code', 'estado' => 'status',
        ];

        foreach ($header as &$h) {
            if (isset($aliases[$h])) $h = $aliases[$h];
        }
        unset($h);

        if (!in_array('code', $header)) {
            return back()->withErrors(['csv' => 'Falta la columna obligatoria: code (o codigo).']);
        }

        $count = 0;
        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $row = str_getcsv($line, $delimiter);
            $data = array_combine($header, array_pad($row, count($header), null));
            if (empty(trim((string)$data['code']))) continue;

            $status = strtolower(trim((string)($data['status'] ?? 'available')));
            if (!in_array($status, ['available','assigned','sold','reserved','inactive'])) {
                $status = 'available';
            }

            Plant::updateOrCreate(
                ['code' => trim((string)$data['code'])],
                [
                    'qr_token' => bin2hex(random_bytes(16)),
                    'name' => $data['name'] ?? null,
                    'variety' => $data['variety'] ?? null,
                    'germination_date' => !empty($data['germination_date']) ? $data['germination_date'] : null,
                    'description' => $data['description'] ?? null,
                    'tracking_url' => $data['tracking_url'] ?? null,
                    'tracking_code' => $data['tracking_code'] ?? null,
                    'status' => $status,
                ]
            );
            $count++;
        }

        return back()->with('success', "Plantas importadas/actualizadas: $count");
    }

    private function normalizeHeader(string $value): string
    {
        $value = trim($value);
        if (!mb_check_encoding($value, 'UTF-8')) {
            $converted = @mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
            if ($converted !== false) $value = $converted;
        }
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT', $value);
        if ($converted !== false) $value = $converted;
        $value = strtolower($value);
        return preg_replace('/[^a-z0-9 ]/', '', $value) ?: $value;
    }
}
