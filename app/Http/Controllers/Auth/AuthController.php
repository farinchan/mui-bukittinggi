<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SettingWebsite;
use App\Models\User;
use App\Support\FormSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login()
    {
        $setting_web = SettingWebsite::first();
        $data = [
            'setting_web' => $setting_web,
        ];
        return view('front.pages.auth.login', $data);
    }

    public function loginProcess(Request $request)
    {
        if ($trapError = FormSecurity::checkBotTraps($request, 1)) {
            Alert::error('Error', $trapError);
            return redirect()->back()->withInput($request->only('email'));
        }

        $rules = [
            'email' => 'required|email:rfc|max:150',
            'password' => 'required|string|max:100',
        ];
        if (config('captcha.secret') && config('captcha.sitekey')) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }

        $validator = Validator::make($request->all(), $rules, [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Kata sandi harus diisi',
            'g-recaptcha-response.required' => 'Captcha harus diisi',
            'g-recaptcha-response.captcha' => 'Captcha tidak valid',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', $validator->errors()->all());
            return redirect()->back()->withInput($request->only('email'))->withErrors($validator);
        }

        $email = trim(strtolower((string) $request->input('email')));
        $throttleKey = 'login-attempts:' . $email . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            Alert::error('Error', "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.");
            return redirect()->back()->withInput($request->only('email'));
        }

        if (Auth::attempt(['email' => $email, 'password' => (string) $request->input('password')])) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            if (Auth::user()->status == 0) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                Alert::error('Error', 'Akun anda belum aktif, silahkan cek email anda untuk aktivasi akun');
                return redirect()->back();
            }

            return redirect()->route('management.welcome');
        }

        RateLimiter::hit($throttleKey, 60);
        Alert::error('Error', 'Email atau password salah');
        return redirect()->back()->withInput($request->only('email'));
    }

    public function register()
    {
        $setting_web = SettingWebsite::first();
        $data = [
            'setting_web' => $setting_web,
        ];
        return view('front.pages.auth.register', $data);
    }

    public function registerProcess(Request $request)
    {
        if ($trapError = FormSecurity::checkBotTraps($request)) {
            Alert::error('Error', $trapError);
            return redirect()->back()->withInput();
        }

        $rules = [
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'name' => 'required|string|min:2|max:120',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'place_of_birth' => 'required|string|max:100',
            'birth_date' => 'required|date|before:today',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'village' => 'required|string|max:100',
            'latitude' => 'nullable|string|max:40',
            'longitude' => 'nullable|string|max:40',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:30',
            'keanggotaan' => 'required|in:anggota,pengurus',
            'job' => 'required|array|min:1',
            'job.*' => 'string|max:60',
            'kepakaran' => 'nullable|array',
            'kepakaran.*' => 'string|max:60',
            'email' => 'required|email:rfc|max:150|unique:users,email',
            'password' => 'required|string|min:8|max:100',
        ];
        if (config('captcha.secret') && config('captcha.sitekey')) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }

        $validator = Validator::make($request->all(), $rules, [
            'max' => 'Ukuran atau panjang :attribute melebihi batas',
            'min' => 'Kolom :attribute minimal :min karakter',
            'required' => 'Kolom :attribute harus diisi',
            'email' => 'Format email tidak valid',
            'unique' => 'Email sudah terdaftar',
            'in' => 'Pilih salah satu :attribute yang valid',
            'image' => 'File harus berupa gambar',
            'mimes' => 'Format file harus :values',
            'date' => 'Format tanggal tidak valid',
            'before' => 'Tanggal lahir tidak valid',
            'g-recaptcha-response.required' => 'Captcha harus diisi',
            'g-recaptcha-response.captcha' => 'Captcha tidak valid',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', $validator->errors()->all());
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $user = new User();

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoPath = $photo->storeAs('public/anggota', date('YmdHis') . '_' . Str::slug($request->name) . '.' . $photo->getClientOriginalExtension());
            $user->photo = str_replace('public/', '', $photoPath);
        }

        $cleanJobs = array_values(array_filter(array_map(fn ($v) => FormSecurity::sanitizeText((string) $v), (array) $request->job)));
        $cleanKepakaran = array_values(array_filter(array_map(fn ($v) => FormSecurity::sanitizeText((string) $v), (array) ($request->kepakaran ?? []))));

        $user->name = FormSecurity::sanitizeText((string) $request->name);
        $user->gender = $request->gender;
        $user->place_of_birth = FormSecurity::sanitizeText((string) $request->place_of_birth);
        $user->birth_date = $request->birth_date;
        $user->province = FormSecurity::sanitizeText((string) $request->province);
        $user->city = FormSecurity::sanitizeText((string) $request->city);
        $user->district = FormSecurity::sanitizeText((string) $request->district);
        $user->village = FormSecurity::sanitizeText((string) $request->village);
        $user->latitude = $request->latitude ? FormSecurity::sanitizeText((string) $request->latitude) : null;
        $user->longitude = $request->longitude ? FormSecurity::sanitizeText((string) $request->longitude) : null;
        $user->address = FormSecurity::sanitizeText((string) $request->address);
        $user->phone = FormSecurity::sanitizeText((string) $request->phone);
        $user->keanggotaan = $request->keanggotaan;
        $user->job = json_encode($cleanJobs);
        $user->kepakaran = !empty($cleanKepakaran) ? json_encode($cleanKepakaran) : null;
        $user->email = trim(strtolower((string) $request->email));
        $user->password = bcrypt($request->password);
        $user->status = 0;
        $user->save();

        $user->assignRole('user');

        try {
            Mail::send('email.register_mail', ['user' => $user], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Permintaan Pendaftaran Keanggotaan MUI Kota Bukittinggi');
            });
        } catch (\Throwable $e) {
            // Abaikan error pengiriman email agar pendaftaran tetap tersimpan
        }

        Alert::success('Success', 'Pendaftaran berhasil, Permintaan pendaftaran anda sedang diproses oleh admin kami, silahkan cek email anda untuk informasi lebih lanjut');
        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

}
