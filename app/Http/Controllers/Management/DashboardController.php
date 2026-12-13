<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\Kajian;
use App\Models\News;
use App\Models\NewsComment;
use App\Models\NewsViewer;
use App\Models\Pengumuman;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use RealRashid\SweetAlert\Facades\Alert;

class DashboardController extends Controller
{
    public function welcome()
    {
        $currentSessionId = session()->getId();
        $sessions = collect();

        if (config('session.driver') === 'database') {
            $sessions = DB::table(config('session.table', 'sessions'))
                ->where('user_id', Auth::id())
                ->orderByDesc('last_activity')
                ->get()
                ->map(function ($row) use ($currentSessionId) {
                    $agent = new Agent();
                    $agent->setUserAgent($row->user_agent ?? '');

                    return (object) [
                        'id' => $row->id,
                        'ip_address' => $row->ip_address ?: '-',
                        'browser' => $agent->browser() ?: 'Browser',
                        'platform' => $agent->platform() ?: 'Perangkat',
                        'is_mobile' => $agent->isMobile(),
                        'is_current' => $row->id === $currentSessionId,
                        'last_active' => Carbon::createFromTimestamp($row->last_activity)->locale('id')->diffForHumans(),
                    ];
                });
        }

        $data = [
            'title' => 'Welcome',
            'menu' => 'welcome',
            'sub_menu' => '',
            'sessions' => $sessions,
        ];

        return view('management.pages.welcome', $data);
    }

    public function destroySession(string $sessionId)
    {
        if ($sessionId === session()->getId()) {
            Alert::error('Error', 'Sesi yang sedang aktif tidak dapat dikeluarkan dari sini.');
            return redirect()->route('management.welcome');
        }

        DB::table(config('session.table', 'sessions'))
            ->where('id', $sessionId)
            ->where('user_id', Auth::id())
            ->delete();

        Alert::success('Sukses', 'Sesi perangkat berhasil dikeluarkan.');
        return redirect()->route('management.welcome');
    }

    public function destroyOtherSessions()
    {
        DB::table(config('session.table', 'sessions'))
            ->where('user_id', Auth::id())
            ->where('id', '!=', session()->getId())
            ->delete();

        Alert::success('Sukses', 'Semua sesi perangkat lain berhasil dikeluarkan.');
        return redirect()->route('management.welcome');
    }

    public function myProfile()
    {
        $data = [
            'title' => 'Edit Profil Saya',
            'menu' => 'my-profile',
            'sub_menu' => '',
            'user' => Auth::user(),
        ];

        return view('management.pages.my_profile', $data);
    }

    public function myProfileUpdate(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'place_of_birth' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'phone' => 'required|string|max:30',
            'job' => 'nullable|array',
            'kepakaran' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ], [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute sudah terdaftar',
            'email' => ':attribute tidak valid',
            'image' => ':attribute harus berupa gambar',
            'mimes' => 'Format file harus :values',
            'max' => 'Ukuran file maksimal :max KB',
            'min' => 'Password minimal :min karakter',
            'confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', $validator->errors()->all());
            return redirect()->back()->withInput()->withErrors($validator);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo && !str_starts_with($user->photo, 'http')) {
                Storage::delete('public/' . $user->photo);
            }
            $photo = $request->file('photo');
            $photoPath = $photo->storeAs(
                'public/anggota',
                date('YmdHis') . '_' . Str::slug($request->name) . '.' . $photo->getClientOriginalExtension()
            );
            $user->photo = str_replace('public/', '', $photoPath);
        }

        $user->name = $request->name;
        $user->gender = $request->gender;
        $user->place_of_birth = $request->place_of_birth;
        $user->birth_date = $request->birth_date;
        $user->address = $request->address;
        $user->phone = $request->phone;
        $user->job = $request->filled('job') ? json_encode($request->job) : $user->job;
        $user->kepakaran = $request->kepakaran;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        Alert::success('Sukses', 'Profil Anda berhasil diperbarui');
        return redirect()->route('management.my-profile');
    }

    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'menu' => 'dashboard',
            'sub_menu' => '',
            'pengumuman_count' => Pengumuman::count(),
            'berita_count' => News::count(),
            'kajian_count' => Kajian::count(),
            'albulm_count' => GalleryAlbum::count(),


        ];
        return view('management.pages.dashboard.index', $data);
    }

    public function visistorStat()
    {


        $data = [
            'visitor_monthly' => Visitor::select(DB::raw('Date(created_at) as date'), DB::raw('count(*) as total'))
                ->orderBy('date', 'desc')
                ->limit(30)
                ->groupBy('date')
                ->get(),
            'visitor_platfrom' => Visitor::select('platform', DB::raw('count(*) as total'))
                ->groupBy('platform')
                ->get(),
            'visitor_browser' => Visitor::select('browser', DB::raw('count(*) as total'))
                ->groupBy('browser')
                ->get(),
        ];
        return response()->json($data);
    }

    public function news()
    {
        $data = [
            'title' => 'Dashboard Berita',
            'menu' => 'dashboard',
            'sub_menu' => '',
            'berita_count' => News::count(),
            'news_popular' => News::with('comments')->withCount('viewers')->orderBy('viewers_count', 'desc')->limit(5)->get(),
            'news_new' => News::with(['comments', 'viewers'])->latest()->limit(5)->get(),
            'comment_new' => NewsComment::orderBy('created_at', 'desc')->limit(5)->get(),
        ];
        return view('management.pages.dashboard.news', $data);
    }

    public function stat()
    {


        $data = [
            'news_viewer_monthly' => NewsViewer::select(DB::raw('Date(created_at) as date'), DB::raw('count(*) as total'))
                ->limit(30)
                ->groupBy('date')
                ->get(),
            'news_viewer_platfrom' => NewsViewer::select('platform', DB::raw('count(*) as total'))
                ->groupBy('platform')
                ->get(),
            'news_viewer_browser' => NewsViewer::select('browser', DB::raw('count(*) as total'))
                ->groupBy('browser')
                ->get(),
        ];
        return response()->json($data);
    }
}
