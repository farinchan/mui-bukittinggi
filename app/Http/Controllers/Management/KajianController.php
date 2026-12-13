<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Kajian;
use App\Models\KajianComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;

class KajianController extends Controller
{
    public function index()
    {
        $query = Kajian::with(['user', 'validator']);
        $list_kajian = Auth::user()->hasRole('admin')
            ? $query->get()
            : $query->where('user_id', Auth::id())->get();

        $data = [
            'title' => 'Kajian',
            'menu' => 'kajian',
            'sub_menu' => 'kajian',
            'list_kajian' => $list_kajian,
        ];

        return view('management.pages.kajian.index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kajian',
            'menu' => 'kajian',
            'sub_menu' => 'kajian',
        ];

        return view('management.pages.kajian.create', $data);
    }

    public function store(Request $request)
    {
        $isAdmin = Auth::user()->hasRole('admin');

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'tags' => 'nullable',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => $isAdmin ? 'required|in:draft,published,archived' : 'nullable',
        ], [
            'required' => ':attribute wajib diisi',
            'image' => ':attribute harus berupa gambar',
            'mimes' => ':attribute harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'max' => ':attribute tidak boleh lebih dari 2MB',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->all());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $kajian = new Kajian();
        $kajian->title = $request->title;
        $kajian->content = $request->content;
        $kajian->tags = $request->tags ? implode(", ", array_column(json_decode($request->tags) ?? [], 'value')) : null;
        $kajian->status = $isAdmin ? $request->status : 'draft';
        $kajian->validated_by = ($isAdmin && $kajian->status === 'published') ? Auth::id() : null;
        $kajian->validated_at = ($isAdmin && $kajian->status === 'published') ? now() : null;
        $kajian->slug = Str::slug($request->title).'-'. rand(1000, 9999);
        $kajian->meta_title = $request->title;
        $kajian->meta_description = Str::limit(strip_tags($request->content), 160);
        $kajian->meta_keywords = $request->tags ? implode(", ", array_column(json_decode($request->tags) ?? [], 'value')) : null;
        $kajian->user_id = Auth::user()->id;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailPath = $thumbnail->storeAs('public/kajian', date('YmdHis') . '_' . Str::slug($request->title) . '.' . $thumbnail->getClientOriginalExtension());
            $kajian->thumbnail = str_replace('public/', '', $thumbnailPath);
        }

        $kajian->save();

        Alert::success('Berhasil', $isAdmin ? 'Kajian berhasil ditambahkan' : 'Kajian berhasil diajukan dan menunggu validasi admin');
        return redirect()->route('management.kajian.index');
    }

    public function edit($id)
    {
        $kajian = Kajian::findOrFail($id);
        if (!Auth::user()->hasRole('admin') && (int) $kajian->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kajian ini.');
        }

        $data = [
            'title' => 'Edit Kajian',
            'menu' => 'kajian',
            'sub_menu' => 'kajian',
            'kajian' => $kajian,
        ];

        return view('management.pages.kajian.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $isAdmin = Auth::user()->hasRole('admin');
        $kajian = Kajian::findOrFail($id);
        if (!$isAdmin && (int) $kajian->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah kajian ini.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'tags' => 'nullable',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => $isAdmin ? 'required|in:draft,published,archived' : 'nullable',
        ], [
            'required' => ':attribute wajib diisi',
            'image' => ':attribute harus berupa gambar',
            'mimes' => ':attribute harus berupa gambar dengan format jpeg, png, jpg, gif, atau svg',
            'max' => ':attribute tidak boleh lebih dari 2MB',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->errors()->all());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $kajian->title = $request->title;
        $kajian->content = $request->content;
        $kajian->tags = $request->tags ? implode(", ", array_column(json_decode($request->tags) ?? [], 'value')) : null;
        $kajian->status = $isAdmin ? $request->status : 'draft';
        if ($isAdmin && $kajian->status === 'published') {
            $kajian->validated_by = $kajian->validated_by ?? Auth::id();
            $kajian->validated_at = $kajian->validated_at ?? now();
        } elseif (!$isAdmin) {
            $kajian->validated_by = null;
            $kajian->validated_at = null;
        }
        $kajian->slug = Str::slug($request->title).'-'. rand(1000, 9999);
        $kajian->meta_title = $request->title;
        $kajian->meta_description = Str::limit(strip_tags($request->content), 160);
        $kajian->meta_keywords = $request->tags ? implode(", ", array_column(json_decode($request->tags) ?? [], 'value')) : null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailPath = $thumbnail->storeAs('public/kajian', date('YmdHis') . '_' . Str::slug($request->title) . '.' . $thumbnail->getClientOriginalExtension());
            $kajian->thumbnail = str_replace('public/', '', $thumbnailPath);
        }

        $kajian->save();

        Alert::success('Berhasil', $isAdmin ? 'Kajian berhasil di update' : 'Kajian berhasil diperbarui dan menunggu validasi admin');
        return redirect()->route('management.kajian.index');
    }

    public function validateKajian(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('admin'), 403);

        $kajian = Kajian::findOrFail($id);
        $action = $request->input('action', 'publish');

        if ($action === 'reject') {
            $kajian->status = 'archived';
            $kajian->validated_by = Auth::id();
            $kajian->validated_at = now();
            $kajian->save();
            Alert::success('Berhasil', 'Kajian ditolak dan diarsipkan');
        } else {
            $kajian->status = 'published';
            $kajian->validated_by = Auth::id();
            $kajian->validated_at = now();
            $kajian->save();
            Alert::success('Berhasil', 'Kajian berhasil divalidasi dan dipublikasikan');
        }

        return redirect()->route('management.kajian.index');
    }

    public function destroy($id)
    {
        $kajian = Kajian::findOrFail($id);
        if (!Auth::user()->hasRole('admin') && (int) $kajian->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus kajian ini.');
        }

        if ($kajian->thumbnail) {
            Storage::delete('public/' . $kajian->thumbnail);
        }
        $kajian->delete();

        Alert::success('Berhasil', 'Kajian berhasil dihapus');
        return redirect()->route('management.kajian.index');
    }

    public function comment()
    {
        $comments = Auth::user()->hasRole('admin')
            ? KajianComment::all()
            : KajianComment::whereHas('kajian', fn ($q) => $q->where('user_id', Auth::id()))->get();

        $data = [
            'title' => 'Komentar Kajian',
            'menu' => 'kajian',
            'sub_menu' => 'comment',
            'comments' => $comments,
        ];

        return view('management.pages.kajian.comment', $data);
    }

    public function commentSpam($id)
    {
        $kajian = KajianComment::with('kajian')->findOrFail($id);
        if (!Auth::user()->hasRole('admin') && (int) $kajian->kajian?->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke komentar ini.');
        }

        $kajian->status = 'spam';
        $kajian->save();

        Alert::success('Berhasil', 'Komentar berhasil di tandai sebagai spam');
        return redirect()->route('management.kajian.comment');
    }
}
