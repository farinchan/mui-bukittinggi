<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\NewsComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function category()
    {
        $data = [
            'title' => 'Kategori Berita',
            'menu' => 'Berita',
            'sub_menu' => 'Kategori',
            'categories' => NewsCategory::all()
        ];

        return view('management.pages.news.category', $data);
    }

    public function categoryStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:news_category,name',
            'description' => 'nullable',
        ], [
            'name.required' => 'Nama kategori harus diisi',
            'name.unique' => 'Nama kategori sudah ada'
        ]);

        if ($validator->fails()) {
            Alert::error('Error', $validator->errors()->all());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        NewsCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'meta_title' => $request->name,
            'meta_description' => $request->description,
            'meta_keywords' => implode(", ", explode(" ", $request->name)),
        ]);

        Alert::success('Sukses', 'Kategori Berita berhasil ditambahkan');
        return redirect()->route('management.news.category');
    }

    public function categoryUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:news_category,name,' . $id,
            'description' => 'nullable',
        ], [
            'name.required' => 'Nama kategori harus diisi',
            'name.unique' => 'Nama kategori sudah ada'
        ]);

        if ($validator->fails()) {
            Alert::error('Error', $validator->errors()->all());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $category = NewsCategory::find($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'meta_title' => $request->name,
            'meta_description' => $request->description,
            'meta_keywords' => implode(", ", explode(" ", $request->name)),
        ]);

        Alert::success('Sukses', 'Kategori Berita berhasil diubah');
        return redirect()->route('management.news.category');
    }

    public function categoryDestroy($id)
    {
        $category = NewsCategory::find($id);
        $category->delete();

        Alert::success('Sukses', 'Kategori Berita berhasil dihapus');
        return redirect()->route('management.news.category');
    }

    public function index()
    {
        $query = News::with(['user', 'category', 'validator']);
        $list_news = Auth::user()->hasRole('admin')
            ? $query->get()
            : $query->where('user_id', Auth::id())->get();

        $data = [
            'title' => 'Berita',
            'menu' => 'Berita',
            'sub_menu' => 'Berita',
            'list_news' => $list_news,
        ];

        return view('management.pages.news.index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Berita',
            'menu' => 'Berita',
            'sub_menu' => 'Berita',
            'categories' => NewsCategory::all(),
        ];

        return view('management.pages.news.create', $data);
    }

    public function store(Request $request)
    {
        $isAdmin = Auth::user()->hasRole('admin');

        $validator = Validator::make($request->all(), [
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required',
            'content' => 'required',
            'category_id' => 'required',
            'status' => $isAdmin ? 'required|in:draft,published,archived' : 'nullable',
            'meta_keywords' => 'nullable',
        ],[
            'image' => 'File harus berupa gambar',
            'mimes' => 'Format file harus :values',
            'max' => 'Ukuran file maksimal :max KB',
            'required' => 'Kolom :attribute harus diisi'            
        ]
    );

        if ($validator->fails()) {
            Alert::error('Error', $validator->errors()->all());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $news = new News();
        $news->title = $request->title;
        $news->slug = Str::slug($request->title) . '-' . rand(1000, 9999);
        $news->content = $request->content;
        $news->category_id = $request->category_id;
        $news->user_id = Auth::user()->id;
        $news->status = $isAdmin ? $request->status : 'draft';
        $news->validated_by = ($isAdmin && $news->status === 'published') ? Auth::id() : null;
        $news->validated_at = ($isAdmin && $news->status === 'published') ? now() : null;
        $news->meta_title = $request->title;
        $news->meta_description = Str::limit(strip_tags($request->content), 150);
        $news->meta_keywords = $request->meta_keywords
            ? implode(", ", array_column(json_decode($request->meta_keywords) ?? [], 'value'))
            : null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailPath = $thumbnail->storeAs('public/news', date('YmdHis') . '_' . Str::slug($request->title) . '.' . $thumbnail->getClientOriginalExtension());
            $news->thumbnail = str_replace('public/', '', $thumbnailPath);
        }

        $news->save();

        Alert::success('Sukses', $isAdmin ? 'Berita berhasil ditambahkan' : 'Berita berhasil diajukan dan menunggu validasi admin');
        return redirect()->route('management.news.index');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        if (!Auth::user()->hasRole('admin') && (int) $news->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke berita ini.');
        }

        $data = [
            'title' => 'Edit Berita',
            'menu' => 'Berita',
            'sub_menu' => 'Berita',
            'categories' => NewsCategory::all(),
            'news' => $news,
        ];

        return view('management.pages.news.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $isAdmin = Auth::user()->hasRole('admin');
        $news = News::findOrFail($id);
        if (!$isAdmin && (int) $news->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah berita ini.');
        }

        $validator = Validator::make($request->all(), [
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required',
            'content' => 'required',
            'category_id' => 'required',
            'status' => $isAdmin ? 'required|in:draft,published,archived' : 'nullable',
            'meta_keywords' => 'nullable',
        ],[
            'image' => 'File harus berupa gambar',
            'mimes' => 'Format file harus :values',
            'max' => 'Ukuran file maksimal :max KB',
            'required' => 'Kolom :attribute harus diisi'            
        ]
    );

        if ($validator->fails()) {
            Alert::error('Error', $validator->errors()->all());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $news->title = $request->title;
        $news->slug = Str::slug($request->title) . '-' . rand(1000, 9999);
        $news->content = $request->content;
        $news->category_id = $request->category_id;
        $news->status = $isAdmin ? $request->status : 'draft';
        if ($isAdmin && $news->status === 'published') {
            $news->validated_by = $news->validated_by ?? Auth::id();
            $news->validated_at = $news->validated_at ?? now();
        } elseif (!$isAdmin) {
            $news->validated_by = null;
            $news->validated_at = null;
        }
        $news->meta_title = $request->title;
        $news->meta_description = Str::limit(strip_tags($request->content), 150);
        $news->meta_keywords = $request->meta_keywords
            ? implode(", ", array_column(json_decode($request->meta_keywords) ?? [], 'value'))
            : null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailPath = $thumbnail->storeAs('public/news', date('YmdHis') . '_' . Str::slug($request->title) . '.' . $thumbnail->getClientOriginalExtension());
            $news->thumbnail = str_replace('public/', '', $thumbnailPath);
        }

        $news->save();

        Alert::success('Sukses', $isAdmin ? 'Berita berhasil diubah' : 'Berita berhasil diperbarui dan menunggu validasi admin');
        return redirect()->route('management.news.index');
    }

    public function validateNews(Request $request, $id)
    {
        abort_unless(Auth::user()->hasRole('admin'), 403);

        $news = News::findOrFail($id);
        $action = $request->input('action', 'publish');

        if ($action === 'reject') {
            $news->status = 'archived';
            $news->validated_by = Auth::id();
            $news->validated_at = now();
            $news->save();
            Alert::success('Sukses', 'Berita ditolak dan diarsipkan');
        } else {
            $news->status = 'published';
            $news->validated_by = Auth::id();
            $news->validated_at = now();
            $news->save();
            Alert::success('Sukses', 'Berita berhasil divalidasi dan dipublikasikan');
        }

        return redirect()->route('management.news.index');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        if (!Auth::user()->hasRole('admin') && (int) $news->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus berita ini.');
        }

        $news->delete();

        Alert::success('Sukses', 'Berita berhasil dihapus');
        return redirect()->route('management.news.index');
    }

    public function comment()
    {
        $comments = Auth::user()->hasRole('admin')
            ? NewsComment::with('news')->get()
            : NewsComment::with('news')
                ->whereHas('news', fn ($q) => $q->where('user_id', Auth::id()))
                ->get();

        $data = [
            'title' => 'Komentar Berita',
            'menu' => 'Berita',
            'sub_menu' => 'Komentar',
            'comments' => $comments,
        ];

        return view('management.pages.news.comment', $data);
    }

    public function commentSpam($id)
    {
        $comment = NewsComment::with('news')->findOrFail($id);
        if (!Auth::user()->hasRole('admin') && (int) $comment->news?->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke komentar ini.');
        }

        $comment->status = 'spam';
        $comment->save();

        Alert::success('Sukses', 'Komentar berhasil diubah menjadi spam');
        return redirect()->route('management.news.comment');
    }
}
