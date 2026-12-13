<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class CommentGuard
{
    /**
     * Validate anti-bot traps, captcha, and sanitize comment inputs.
     *
     * @return array{ok: bool, validator?: \Illuminate\Validation\Validator, error?: string, name?: string, email?: string, comment?: string}
     */
    public static function validateAndSanitize(Request $request): array
    {
        // 1. Honeypot check: bots often fill hidden fields
        if ($request->filled('website_url')) {
            return ['ok' => false, 'error' => 'Permintaan ditolak oleh sistem keamanan.'];
        }

        // 2. Minimum form fill time check (>= 2 seconds) using encrypted timestamp
        try {
            $ts = (int) Crypt::decryptString((string) $request->input('_form_ts'));
            if (now()->timestamp - $ts < 2) {
                return ['ok' => false, 'error' => 'Pengiriman terlalu cepat. Silakan coba beberapa detik lagi.'];
            }
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Token keamanan formulir tidak valid. Silakan muat ulang halaman.'];
        }

        $rules = [
            'comment' => 'required|string|min:3|max:2000',
        ];
        $messages = [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama minimal 2 karakter',
            'name.max' => 'Nama maksimal 100 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.max' => 'Email maksimal 150 karakter',
            'comment.required' => 'Komentar harus diisi',
            'comment.min' => 'Komentar minimal 3 karakter',
            'comment.max' => 'Komentar maksimal 2000 karakter',
            'g-recaptcha-response.required' => 'Captcha harus diisi',
            'g-recaptcha-response.captcha' => 'Captcha tidak valid',
        ];

        if (!Auth::check()) {
            $rules['name'] = 'required|string|min:2|max:100';
            $rules['email'] = 'required|email:rfc|max:150';
            if (config('captcha.secret') && config('captcha.sitekey')) {
                $rules['g-recaptcha-response'] = 'required|captcha';
            }
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return ['ok' => false, 'validator' => $validator];
        }

        $cleanComment = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', strip_tags((string) $request->input('comment'))));
        if (mb_strlen($cleanComment) < 3) {
            return ['ok' => false, 'error' => 'Komentar tidak valid atau terlalu pendek.'];
        }

        // Reject spam comments with excessive URLs
        if (substr_count(strtolower($cleanComment), 'http://') + substr_count(strtolower($cleanComment), 'https://') > 2) {
            return ['ok' => false, 'error' => 'Komentar terdeteksi mengandung terlalu banyak tautan.'];
        }

        $cleanName = Auth::check()
            ? Auth::user()->name
            : trim(preg_replace('/[\x00-\x1F\x7F]/u', '', strip_tags((string) $request->input('name'))));

        if (mb_strlen($cleanName) < 2) {
            return ['ok' => false, 'error' => 'Nama tidak valid.'];
        }

        $cleanEmail = Auth::check()
            ? Auth::user()->email
            : trim(strtolower((string) $request->input('email')));

        return [
            'ok' => true,
            'name' => $cleanName,
            'email' => $cleanEmail,
            'comment' => $cleanComment,
        ];
    }
}
