<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    private const WALLETS = ['DANA', 'GoPay', 'OVO', 'ShopeePay', 'LinkAja'];

    private const PROVIDERS = [
        'BCA', 'BNI', 'BRI', 'Mandiri', 'BSI', 'BTN', 'CIMB Niaga', 'Danamon', 'Permata', 'Bank Jago',
        'DANA', 'GoPay', 'OVO', 'ShopeePay', 'LinkAja',
    ];

    public function update(Request $request)
    {
        $user = $request->user();
        $isWallet = in_array($request->input('bank_name'), self::WALLETS, true);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'username' => ['sometimes', 'nullable', 'string', 'max:40'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['sometimes', 'nullable', 'regex:/^[0-9+() -]{9,20}$/'],
            'birth_date' => ['sometimes', 'nullable', 'date', 'before:today'],
            'gender' => ['sometimes', 'nullable', Rule::in(['P', 'L'])],
            'shop_name' => ['sometimes', 'nullable', 'string', 'max:80'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:160'],
            'recipient_name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'recipient_phone' => ['sometimes', 'nullable', 'regex:/^[0-9+() -]{9,20}$/'],
            'province' => ['sometimes', 'nullable', 'string', 'max:100'],
            'city' => ['sometimes', 'nullable', 'string', 'max:100'],
            'district' => ['sometimes', 'nullable', 'string', 'max:100'],
            'postal_code' => ['sometimes', 'nullable', 'digits:5'],
            'address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'bank_name' => ['sometimes', 'required', Rule::in(self::PROVIDERS)],
            'bank_account' => ['sometimes', 'required', $isWallet ? 'regex:/^[0-9]{10,13}$/' : 'digits:16'],
            'bank_holder' => ['sometimes', 'nullable', 'string', 'max:100'],
            'payment_method' => ['sometimes', 'required', Rule::in(['cod,non_tunai', 'cod', 'non_tunai'])],
            'photo' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'bank_account.digits' => 'Nomor rekening bank harus tepat 16 digit.',
            'bank_account.regex' => 'Nomor HP e-wallet harus terdiri dari 10 sampai 13 digit.',
        ]);

        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $data['photo_url'] = '/storage/' . $request->file('photo')->store('profiles', 'public');
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profil berhasil disimpan.',
            'user' => $user->fresh(),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            throw ValidationException::withMessages(['current_password' => 'Kata sandi lama tidak cocok.']);
        }

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return response()->json(['message' => 'Kata sandi berhasil diperbarui.']);
    }
}
