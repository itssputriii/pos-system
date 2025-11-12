<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::first(); 
        return view('company-profile.index', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'profile_name' => 'required|string|max:255',
            'alias' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:50',
            'whatsapp_number' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'logo_dark' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:512',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'login_background' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'theme' => 'nullable|string|max:50',
            'theme_color' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'profile_name', 'alias', 'identity_number', 'address', 'phone_number', 'whatsapp_number',
            'email', 'website', 'description_1', 'description_2', 'description_3',
            'theme', 'theme_color', 'boxed_layout', 'sidebar_type', 'card_border',
            'direction', 'embed_youtube', 'embed_map', 'keyword', 'keyword_description'
        ]);

        foreach (['logo', 'logo_dark', 'favicon', 'banner', 'login_background'] as $fileField) {
            if ($request->hasFile($fileField)) {
                if ($profile->$fileField && Storage::disk('public')->exists($profile->$fileField)) {
                    Storage::disk('public')->delete($profile->$fileField);
                }
                $data[$fileField] = $request->file($fileField)->store('profiles', 'public');
            }
        }

        $profile->update($data);

        return redirect()->back()->with('success', 'Profile berhasil diupdate');
    }
}
