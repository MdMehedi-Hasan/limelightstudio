<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class PackageController extends Controller
{
    public function index()
    {
        return view('admin.packages.index', ['packages' => Package::orderBy('sort')->withCount('orders')->get()]);
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', ['package' => $package, 'files' => $package->presetFiles()]);
    }

    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'name_bn' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'subtitle_bn' => 'nullable|string|max:200',
            'price' => 'required|integer|min:1|max:100000',
            'old_price' => 'nullable|integer|min:1|max:100000',
            'features' => 'nullable|string|max:2000',
            'group_label' => 'required|string|max:60',
            'sort' => 'nullable|integer|min:0|max:999',
        ]);
        $data['features'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $data['features'] ?? ''))));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $package->update($data);

        return back()->with('ok', 'Package saved. The website shows the change right away.');
    }

    /** Replace this package's preset files with the contents of an uploaded ZIP. */
    public function files(Request $request, Package $package)
    {
        $request->validate(['zip' => 'required|file|mimes:zip|max:51200']);

        $zip = new ZipArchive;
        if ($zip->open($request->file('zip')->getRealPath()) !== true) {
            return back()->with('error', 'Could not open the ZIP file.');
        }

        $entries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', $zip->getNameIndex($i));
            if (str_ends_with($name, '/') || str_contains($name, '..') || str_starts_with($name, '__MACOSX') || str_starts_with(basename($name), '.')) {
                continue;
            }
            $entries[$name] = $i;
        }
        if (! $entries) {
            $zip->close();

            return back()->with('error', 'The ZIP file is empty.');
        }

        // A single wrapper folder that only holds other folders (e.g. "Lightroom lut pack/Other/...") is dropped,
        // so the inner folders become the Lightroom groups.
        $tops = array_unique(array_map(fn ($n) => str_contains($n, '/') ? strstr($n, '/', true) : '', array_keys($entries)));
        $strip = '';
        if (count($tops) === 1 && $tops[0] !== '') {
            $inner = array_map(fn ($n) => substr($n, strlen($tops[0]) + 1), array_keys($entries));
            if (! array_filter($inner, fn ($n) => ! str_contains($n, '/'))) {
                $strip = $tops[0].'/';
            }
        }

        $disk = Storage::disk('local');
        $disk->deleteDirectory($package->filesDir());
        foreach ($entries as $name => $i) {
            $rel = $strip ? substr($name, strlen($strip)) : $name;
            if ($rel === '') {
                continue;
            }
            $disk->put($package->filesDir().'/'.$rel, $zip->getFromIndex($i));
        }
        $zip->close();

        return back()->with('ok', count($entries).' files uploaded.');
    }
}
