<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FormSecurity
{
    /**
     * Check honeypot and minimum fill-time traps.
     */
    public static function checkBotTraps(Request $request, int $minSeconds = 2): ?string
    {
        if ($request->filled('website_url')) {
            return 'Permintaan ditolak oleh sistem keamanan.';
        }

        try {
            $ts = (int) Crypt::decryptString((string) $request->input('_form_ts'));
            if (now()->timestamp - $ts < $minSeconds) {
                return 'Pengiriman terlalu cepat. Silakan coba beberapa detik lagi.';
            }
        } catch (\Throwable $e) {
            return 'Token keamanan formulir tidak valid. Silakan muat ulang halaman.';
        }

        return null;
    }

    public static function sanitizeText(string $value): string
    {
        return trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', strip_tags($value)));
    }

    private static function hasExcessiveLinks(string $text): bool
    {
        $lower = strtolower($text);

        return (substr_count($lower, 'http://') + substr_count($lower, 'https://')) > 2;
    }

    public static function turnstileEnabled(): bool
    {
        return !empty(config('turnstile.sitekey')) && !empty(config('turnstile.secret'));
    }

    public static function verifyTurnstile(Request $request, ?string $expectedAction = null): ?string
    {
        if (!self::turnstileEnabled()) {
            return app()->isProduction()
                ? 'Konfigurasi Cloudflare Turnstile belum lengkap.'
                : null;
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        if ($token === '') {
            return 'Verifikasi Cloudflare Turnstile wajib diselesaikan.';
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('turnstile.secret'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                    'idempotency_key' => (string) Str::uuid(),
                ]);

            if ($response->successful() && $response->json('success') === true) {
                $configured = config('turnstile.hostname');
                $allowedHosts = $configured
                    ? array_values(array_filter(array_map(fn ($h) => strtolower(trim($h)), explode(',', (string) $configured))))
                    : [strtolower((string) $request->getHost())];

                if (app()->isProduction()) {
                    $allowedHosts = array_values(array_diff($allowedHosts, ['localhost', '127.0.0.1', '::1']));
                }

                $actualHost = strtolower((string) $response->json('hostname', ''));
                if (empty($allowedHosts) || !in_array($actualHost, $allowedHosts, true)) {
                    return 'Hostname verifikasi Cloudflare Turnstile tidak sesuai.';
                }

                if ($expectedAction !== null && $response->json('action') !== $expectedAction) {
                    return 'Aksi verifikasi Cloudflare Turnstile tidak sesuai.';
                }

                return null;
            }
        } catch (\Throwable $e) {
            return 'Gagal menghubungi layanan verifikasi Turnstile. Silakan coba lagi.';
        }

        return 'Verifikasi Cloudflare Turnstile tidak valid. Silakan coba lagi.';
    }

    /**
     * Validate anti-bot traps, captcha, and sanitize comment inputs.
     *
     * @return array{ok: bool, validator?: \Illuminate\Validation\Validator, error?: string, name?: string, email?: string, comment?: string}
     */
    public static function validateAndSanitizeComment(Request $request): array
    {
        if ($trapError = self::checkBotTraps($request)) {
            return ['ok' => false, 'error' => $trapError];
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
        ];

        if (!Auth::check()) {
            $rules['name'] = 'required|string|min:2|max:100';
            $rules['email'] = 'required|email:rfc|max:150';
            if ($turnstileError = self::verifyTurnstile($request, 'comment')) {
                return ['ok' => false, 'error' => $turnstileError];
            }
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return ['ok' => false, 'validator' => $validator];
        }

        $cleanComment = self::sanitizeText((string) $request->input('comment'));
        if (mb_strlen($cleanComment) < 3) {
            return ['ok' => false, 'error' => 'Komentar tidak valid atau terlalu pendek.'];
        }

        if (self::hasExcessiveLinks($cleanComment)) {
            return ['ok' => false, 'error' => 'Komentar terdeteksi mengandung terlalu banyak tautan.'];
        }

        $cleanName = Auth::check()
            ? Auth::user()->name
            : self::sanitizeText((string) $request->input('name'));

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

    /**
     * Validate anti-bot traps, captcha, and sanitize contact/message inputs.
     *
     * @return array{ok: bool, validator?: \Illuminate\Validation\Validator, error?: string, name?: string, email?: string, subject?: string, message?: string}
     */
    public static function validateAndSanitizeMessage(Request $request): array
    {
        if ($trapError = self::checkBotTraps($request)) {
            return ['ok' => false, 'error' => $trapError];
        }

        if ($turnstileError = self::verifyTurnstile($request, 'contact')) {
            return ['ok' => false, 'error' => $turnstileError];
        }

        $rules = [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email:rfc|max:150',
            'subject' => 'required|string|min:3|max:150',
            'message' => 'required|string|min:5|max:3000',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'required' => 'Kolom :attribute harus diisi',
            'email' => 'Format email tidak valid',
            'min' => 'Kolom :attribute minimal :min karakter',
            'max' => 'Kolom :attribute maksimal :max karakter',
        ]);

        if ($validator->fails()) {
            return ['ok' => false, 'validator' => $validator];
        }

        $cleanName = self::sanitizeText((string) $request->input('name'));
        $cleanSubject = self::sanitizeText((string) $request->input('subject'));
        $cleanMessage = self::sanitizeText((string) $request->input('message'));

        if (mb_strlen($cleanName) < 2 || mb_strlen($cleanSubject) < 3 || mb_strlen($cleanMessage) < 5) {
            return ['ok' => false, 'error' => 'Isian pesan tidak valid atau terlalu pendek.'];
        }

        if (self::hasExcessiveLinks($cleanMessage)) {
            return ['ok' => false, 'error' => 'Pesan terdeteksi mengandung terlalu banyak tautan.'];
        }

        return [
            'ok' => true,
            'name' => $cleanName,
            'email' => trim(strtolower((string) $request->input('email'))),
            'subject' => $cleanSubject,
            'message' => $cleanMessage,
        ];
    }
}
