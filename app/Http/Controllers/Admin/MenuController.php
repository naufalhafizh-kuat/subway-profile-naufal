<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Menu;
use App\Support\ImageUploader;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    private function rules(bool $imageRequired): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:Sandwich,Wrap,Salad,Minuman,Dessert'],
            'description' => ['required', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'calories' => ['required', 'integer', 'min:0', 'max:5000'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function index(Request $request)
    {
        $menus = Menu::query()
            ->when($request->q, fn ($q, $term) => $q->where(function ($w) use ($term) {
                $w->where('name', 'like', "%{$term}%")->orWhere('category', 'like', "%{$term}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $data['image'] = ImageUploader::store($request->file('image'), 'menu');

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->rules(false));

        if ($request->hasFile('image')) {
            ImageUploader::delete($menu->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'menu');
        } else {
            unset($data['image']);
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        ImageUploader::delete($menu->image);
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    // Report PDF (DomPDF)
    public function report()
    {
        $menus = Menu::orderBy('category')->orderBy('name')->get();

        $pdf = Pdf::loadView('admin.menus.report', [
            'menus' => $menus,
            'profile' => CompanyProfile::current(),
            'printedAt' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-menu-'.now()->format('Ymd').'.pdf');
    }
}
