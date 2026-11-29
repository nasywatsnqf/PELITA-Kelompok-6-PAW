<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
            public function index(Request $request)
        {
            $user = $request->user();
            $contacts = $user->emergencyContacts()->get();

            return view('profile.index', compact('user', 'contacts'));
        }

    public function edit(Request $request)
    {
        $user = $request->user();
        $contacts = $user->emergencyContacts()->get();

        return view('profile.edit', compact('user', 'contacts'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'emergency_contacts' => 'nullable|array|max:3',
            'emergency_contacts.*.name' => 'nullable|string|max:255',
            'emergency_contacts.*.relation' => 'nullable|string|max:100',
            'emergency_contacts.*.phone' => 'nullable|string|max:30',
        ]);

        // Nama dan nomor telepon wajib diisi jika sebuah kontak digunakan.
        $validator->after(function ($validator) use ($request) {
            $rows = $request->input('emergency_contacts', []);

            if (!is_array($rows)) {
                return;
            }

            foreach ($rows as $index => $contact) {
                if (!is_array($contact)) {
                    continue;
                }

                $hasInput = collect($contact)->contains(
                    fn ($value) => filled($value)
                );

                if (!$hasInput) {
                    continue;
                }

                if (blank($contact['name'] ?? null)) {
                    $validator->errors()->add(
                        "emergency_contacts.$index.name",
                        'Nama kontak darurat wajib diisi.'
                    );
                }

                if (blank($contact['phone'] ?? null)) {
                    $validator->errors()->add(
                        "emergency_contacts.$index.phone",
                        'Nomor telepon wajib diisi.'
                    );
                }
            }
        });

        $validated = $validator->validate();

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Upload foto baru jika ada.
        if ($request->hasFile('profile_photo')) {
            $newPhotoPath = $request->file('profile_photo')
                ->store('profile-photos', 'public');

            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $user->profile_photo = $newPhotoPath;
        }

        $user->save();

        // Simpan ulang maksimal 3 kontak darurat.
        $user->emergencyContacts()->delete();

        foreach ($validated['emergency_contacts'] ?? [] as $contact) {
            $hasInput = filled($contact['name'] ?? null)
                || filled($contact['relation'] ?? null)
                || filled($contact['phone'] ?? null);

            if (!$hasInput) {
                continue;
            }

            $user->emergencyContacts()->create([
                'name' => $contact['name'],
                'relation' => $contact['relation'] ?? null,
                'phone' => $contact['phone'],
            ]);
        }

        return redirect()->route('profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function deletePhoto(Request $request)
    {
        $user = $request->user();

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);

            $user->profile_photo = null;
            $user->save();
        }

        return redirect()->route('profil.edit')
            ->with('success', 'Foto profil berhasil dihapus!');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dihapus.');
    }
}