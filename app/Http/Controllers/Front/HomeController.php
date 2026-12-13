<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryAlbum;
use App\Models\Kajian;
use App\Models\News;
use App\Models\Pengumuman;
use App\Models\SettingBanner;
use App\Models\SettingWebsite;
use App\Models\Subscriber;
use App\Models\Visitor;
use App\Models\WelcomeSpeech;
use App\Support\FormSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Agent\Facades\Agent;
use RealRashid\SweetAlert\Facades\Alert;
use Stevebauman\Location\Facades\Location;

class HomeController extends Controller
{
    public function index()
    {
        $setting_web = SettingWebsite::first();
        $data = [
            'title' => "Beranda | " . ($setting_web?->name ?? 'MUI Kota Bukittinggi'),
            'meta_description' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $setting_web?->about))), 160),
            'meta_keywords' => 'MUI Kota Bukittinggi, Majelis Ulama Indonesia, Bukittinggi, Fatwa, Kajian, Berita Islam',
            'favicon' => $setting_web?->favicon,
            'setting_web' => $setting_web,

            'banner_list' => SettingBanner::latest()->get(),
            'events' => Event::where('is_active', 1)->latest()->limit(4)->get(),
            'news' => news::with('category')->where('status', 'published')->whereHas('category', function ($query) {
                $query->where('name', '!=', 'fatwa');
            })->latest()->limit(4)->get(),
            'fatwas' => news::with('category')->where('status', 'published')->whereHas('category', function ($query) {
                $query->where('name', 'fatwa');
            })->latest()->limit(4)->get(),
            'pengumumans' => Pengumuman::latest()->limit(5)->get(),
            'welcome_speech' => WelcomeSpeech::first(),
            'kajians' => Kajian::latest()->where('status', 'published')->limit(4)->get(),
            'list_album' => GalleryAlbum::latest()->limit(6)->get(),

        ];
        // return response()->json($data);
        return view('front.pages.home.index', $data);
    }

    public function message(Request $request)
    {
        $result = FormSecurity::validateAndSanitizeMessage($request);
        if (!$result['ok']) {
            if (isset($result['validator'])) {
                Alert::error('Gagal', 'Pesan gagal dikirim');
                return redirect()->back()->withErrors($result['validator'])->withInput();
            }
            Alert::error('Gagal', $result['error']);
            return redirect()->back()->withInput();
        }

        ContactUs::create([
            'name' => $result['name'],
            'email' => $result['email'],
            'subject' => $result['subject'],
            'message' => $result['message'],
        ]);

        Alert::success('Berhasil', 'Pesan berhasil dikirim');
        return redirect()->back();
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc|max:150',
        ], [
            'required' => 'Kolom :attribute harus diisi',
            'email' => 'Format email tidak valid',
            'max' => 'Email maksimal :max karakter',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', 'Terjadi kesalahan');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $email = trim(strtolower((string) $request->input('email')));
        if (Subscriber::where('email', $email)->exists()) {
            Alert::error('Gagal', 'Email sudah terdaftar');
            return redirect()->back();
        }

        Subscriber::create(['email' => $email]);

        Alert::success('Berhasil', 'Email berhasil disubscribe');
        return redirect()->back();
    }

    public function vistWebsite()
    {
        try {
            $currentUserInfo = Location::get(request()->ip());
            $visitor = new Visitor();
            $visitor->ip = request()->ip();
            if ($currentUserInfo) {
                $visitor->country = $currentUserInfo->countryName;
                $visitor->city = $currentUserInfo->cityName;
                $visitor->region = $currentUserInfo->regionName;
                $visitor->postal_code = $currentUserInfo->postalCode;
                $visitor->latitude = $currentUserInfo->latitude;
                $visitor->longitude = $currentUserInfo->longitude;
                $visitor->timezone = $currentUserInfo->timezone;
            }
            $visitor->user_agent = Agent::getUserAgent();
            $visitor->platform = Agent::platform();
            $visitor->browser = Agent::browser();
            $visitor->device = Agent::device();
            $visitor->save();

            return response()->json(['status' => 'success', 'message' => 'Visitor has been saved'], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    public function welcomeSpeech(Request $request)
    {
        $welcome = WelcomeSpeech::first();

        $data = [
            'title' => "Sambutan Ketua MUI Kab.Agam | " . $welcome?->name??"-",
            'meta_description' => strip_tags($welcome?->content),
            'meta_keywords' => $welcome?->name,
            'favicon' => $welcome?->image,
            'setting_web' => SettingWebsite::first(),
            'welcome' => $welcome
        ];

        return view('front.pages.home.welcome_speech', $data);
    }
}
