<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SocialMedia;
use App\Models\Profile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class SocialMediaController extends Controller
{
    public function index()
    {
        $socialMedias = SocialMedia::with('profile')->get();
        $profiles = Profile::all();
        return view('social-media.index', compact('socialMedias', 'profiles'));
    }

    public function show($id)
    {
        $socialMedia = SocialMedia::findOrFail($id);
        return response()->json($socialMedia);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_id' => 'required|exists:profiles,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'link' => 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors'=>$validator->errors()], 422);
        }

        $data = $request->only(['profile_id','name','description','link']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('social-media', 'public');
        }

        $socialMedia = SocialMedia::create($data);

        return response()->json(['success'=>true,'socialMedia'=>$socialMedia]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $socialMedia = SocialMedia::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'profile_id' => 'required|exists:profiles,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'link' => 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors'=>$validator->errors()], 422);
        }

        $data = $request->only(['profile_id','name','description','link']);

        if ($request->hasFile('image')) {
            if ($socialMedia->image && Storage::disk('public')->exists($socialMedia->image)) {
                Storage::disk('public')->delete($socialMedia->image);
            }
            $data['image'] = $request->file('image')->store('social-media', 'public');
        }

        $socialMedia->update($data);

        return response()->json(['success'=>true,'socialMedia'=>$socialMedia]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $socialMedia = SocialMedia::findOrFail($id);
        if ($socialMedia->image && Storage::disk('public')->exists($socialMedia->image)) {
            Storage::disk('public')->delete($socialMedia->image);
        }
        $socialMedia->delete();

        return response()->json(['success'=>true]);
    }
}
