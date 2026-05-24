<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class SettingsController extends Controller {
    public function index() { 
        return view('settings.index', [
            'user' => auth()->user()
        ]); 
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
            'role' => 'nullable|string|max:255',
            'timezone' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        auth()->user()->update($validated);

        return back()->with(['success' => 'Profile updated successfully!', 'tab' => 'profile']);
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        auth()->user()->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        return back()->with(['success' => 'Password updated successfully!', 'tab' => 'security']);
    }

    public function updatePreferences(Request $request)
    {
        // Simple logic to collect toggle states
        $preferences = $request->except(['_token', '_method']);
        
        auth()->user()->update([
            'preferences' => $preferences
        ]);

        return back()->with(['success' => 'Preferences updated successfully!', 'tab' => 'notifications']);
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate(['photo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048']);

        $user = auth()->user();

        // Delete old photo if exists
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->update(['profile_photo' => $path]);

        return back()->with(['success' => 'Profile photo updated!', 'tab' => 'profile']);
    }

    public function removePhoto()
    {
        $user = auth()->user();

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
            $user->update(['profile_photo' => null]);
        }

        return back()->with(['success' => 'Profile photo removed.', 'tab' => 'profile']);
    }
    public function updateLanguage(Request $request)
    {
        $request->validate(['language' => 'required|in:en,hi,de,fr,es,ja,zh']);

        $user = auth()->user();
        $prefs = $user->preferences ?? [];
        $prefs['language'] = $request->language;
        $user->update(['preferences' => $prefs]);
        session(['locale' => $request->language]);

        $names = ['en'=>'English','hi'=>'Hindi','de'=>'German','fr'=>'French','es'=>'Spanish','ja'=>'Japanese','zh'=>'Chinese'];
        return back()->with(['success' => ($names[$request->language] ?? 'Language') . ' applied!', 'tab' => 'appearance']);
    }
}
