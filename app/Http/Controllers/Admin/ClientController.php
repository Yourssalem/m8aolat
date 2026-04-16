<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('sort_order')->paginate(15);
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:150',
            'logo_file'  => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'name.required'    => 'اسم الشريك مطلوب.',
            'logo_file.image'  => 'يجب أن يكون الملف صورة.',
            'logo_file.max'    => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.',
        ]);

        $data['is_active']  = $request->has('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);
        $data['icon']       = 'fas fa-building'; // default, kept for backward compat

        if ($request->hasFile('logo_file')) {
            $data['logo_path'] = $request->file('logo_file')->store('clients/logos', 'public');
        }

        unset($data['logo_file']);

        Client::create($data);

        return redirect()->route('admin.clients.index')
            ->with('success', 'تم إضافة الشريك بنجاح.');
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:150',
            'logo_file'  => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'name.required'    => 'اسم الشريك مطلوب.',
            'logo_file.image'  => 'يجب أن يكون الملف صورة.',
            'logo_file.max'    => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.',
        ]);

        $data['is_active']  = $request->has('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);

        if ($request->hasFile('logo_file')) {
            // Delete old logo file
            if ($client->logo_path) {
                Storage::disk('public')->delete($client->logo_path);
            }
            $data['logo_path'] = $request->file('logo_file')->store('clients/logos', 'public');
        }

        unset($data['logo_file']);

        $client->update($data);

        return redirect()->route('admin.clients.index')
            ->with('success', 'تم تحديث الشريك بنجاح.');
    }

    public function destroy(Client $client)
    {
        if ($client->logo_path) {
            Storage::disk('public')->delete($client->logo_path);
        }

        $client->delete();
        return redirect()->route('admin.clients.index')
            ->with('success', 'تم حذف الشريك بنجاح.');
    }
}
