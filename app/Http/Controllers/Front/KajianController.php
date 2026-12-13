<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Kajian;
use App\Models\KajianComment;
use App\Models\KajianViewer;
use App\Models\SettingWebsite;
use App\Support\FormSecurity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Agent\Facades\Agent;
use RealRashid\SweetAlert\Facades\Alert;
use Stevebauman\Location\Facades\Location;

class KajianController extends Controller
{
    public function kajian()
    {
        $search = request()->input('q');
        $kajian = Kajian::latest()->where('status', 'published');
        $setting_web = SettingWebsite::first();
        $data = [
            'title' => 'Kajian',
            'metaTitle' => 'Kajian',
            'metaDescription' => 'Kajian',
            'metaKeywords' => 'Kajian',
            'url' => 'kajian',
            'setting_web' => $setting_web,

            'latest_kajian' => $kajian->limit(4)->get(),
            'list_kajian' => $kajian->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%');
            })
                ->paginate(6),
        ];

        return view('front.pages.kajian.index', $data);
    }

    public function detail($slug)
    {
        $kajian = Kajian::where('slug', $slug)->firstOrFail();
        $setting_web = SettingWebsite::first();

        $data = [
            'title' => $kajian->title,
            'meta_description' => $kajian->meta_description,
            'meta_keywords' => 'Kajian, Muhammadiyah, Bukittinggi, ' . $kajian->meta_keywords,
            'favicon' => $setting_web->favicon,
            'image' => $kajian->thumbnail,
            'setting_web' => $setting_web,

            'kajian' => $kajian,
            'comments' => KajianComment::where('kajian_id', $kajian->id)->get(),
            'latest_kajian' => Kajian::latest()->limit(4)->get(),
            'next_kajian' => Kajian::where('id', '>', $kajian->id)->first(),
            'prev_kajian' => Kajian::where('id', '<', $kajian->id)->first(),
        ];

        $currentUserInfo = Location::get(request()->ip());
        $kajian_viewer = new KajianViewer();
        $kajian_viewer->kajian_id = $kajian->id;
        $kajian_viewer->ip = request()->ip();
        if ($currentUserInfo) {
            $kajian_viewer->country = $currentUserInfo->countryName;
            $kajian_viewer->city = $currentUserInfo->cityName;
            $kajian_viewer->region = $currentUserInfo->regionName;
            $kajian_viewer->postal_code = $currentUserInfo->postalCode;
            $kajian_viewer->latitude = $currentUserInfo->latitude;
            $kajian_viewer->longitude = $currentUserInfo->longitude;
            $kajian_viewer->timezone = $currentUserInfo->timezone;
        }
        $kajian_viewer->user_agent = Agent::getUserAgent();
        $kajian_viewer->platform = Agent::platform();
        $kajian_viewer->browser = Agent::browser();
        $kajian_viewer->device = Agent::device();
        $kajian_viewer->save();

        return view('front.pages.kajian.detail', $data);
    }

    public function comment(Request $request, $slug)
    {
        $result = FormSecurity::validateAndSanitizeComment($request);
        if (!$result['ok']) {
            if (isset($result['validator'])) {
                Alert::error('Error', $result['validator']->errors()->all());
                return redirect()->back()->withErrors($result['validator'])->withInput();
            }
            Alert::error('Error', $result['error']);
            return redirect()->back()->withInput();
        }

        $kajian = Kajian::where('slug', $slug)->where('status', 'published')->firstOrFail();

        $comment = new KajianComment();
        $comment->kajian_id = $kajian->id;
        if (Auth::check()) {
            $comment->user_id = Auth::id();
        }
        $comment->name = $result['name'];
        $comment->email = $result['email'];
        $comment->comment = $result['comment'];
        $comment->save();

        Alert::success('Success', 'Komentar berhasil di posting');
        return redirect()->back();
    }
}
