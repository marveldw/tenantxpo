<?php
// ...
class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        // Auth::user()->update($request->validated());
        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
    
    // ... (updatePicture, updateCover, updateSocial, updatePassword, destroy)

    public function showPublic($username)
    {
        // $user = User::where('username', $username)->firstOrFail();
        return view('profile.public', ['user_id' => $username]);
    }
    
    // ... (publicEvents, publicReviews, follow, unfollow, followers, following)
}