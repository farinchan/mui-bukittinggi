<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{
    private const MODEL_LABELS = [
        \App\Models\Asset::class => 'Aset (Asset)',
        \App\Models\AssetType::class => 'Tipe Aset (AssetType)',
        \App\Models\ContactUs::class => 'Pesan Masuk (ContactUs)',
        \App\Models\Event::class => 'Agenda (Event)',
        \App\Models\Gallery::class => 'Galeri (Gallery)',
        \App\Models\GalleryAlbum::class => 'Album Galeri (GalleryAlbum)',
        \App\Models\Kajian::class => 'Kajian (Kajian)',
        \App\Models\KajianComment::class => 'Komentar Kajian (KajianComment)',
        \App\Models\KajianViewer::class => 'Pembaca Kajian (KajianViewer)',
        \App\Models\Letter::class => 'Surat Menyurat (Letter)',
        \App\Models\MuiKecamatan::class => 'MUI Kecamatan (MuiKecamatan)',
        \App\Models\News::class => 'Berita (News)',
        \App\Models\NewsCategory::class => 'Kategori Berita (NewsCategory)',
        \App\Models\NewsComment::class => 'Komentar Berita (NewsComment)',
        \App\Models\OrganisasiOtonom::class => 'Komisi MUI (OrganisasiOtonom)',
        \App\Models\Pengumuman::class => 'Pengumuman (Pengumuman)',
        \App\Models\Profile::class => 'Profil Lembaga (Profile)',
        \App\Models\SettingBanner::class => 'Banner (SettingBanner)',
        \App\Models\SettingWebsite::class => 'Pengaturan Website (SettingWebsite)',
        \App\Models\Subscriber::class => 'Pelanggan (Subscriber)',
        \App\Models\User::class => 'Pengguna (User)',
        \App\Models\WelcomeSpeech::class => 'Sambutan Ketua (WelcomeSpeech)',
    ];

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Activity::query()->with(['causer', 'subject']);

            return DataTables::eloquent($query)
                ->filter(function ($q) use ($request) {
                    $search = trim((string) $request->input('search.value', ''));
                    if ($search !== '') {
                        $q->where(function ($sub) use ($search) {
                            $sub->where('description', 'like', "%{$search}%")
                                ->orWhere('log_name', 'like', "%{$search}%")
                                ->orWhere('event', 'like', "%{$search}%")
                                ->orWhere('subject_type', 'like', "%{$search}%")
                                ->orWhere('subject_id', 'like', "%{$search}%")
                                ->orWhereHasMorph('causer', [User::class], function ($uq) use ($search) {
                                    $uq->where('name', 'like', "%{$search}%")
                                        ->orWhere('email', 'like', "%{$search}%");
                                });
                        });
                    }

                    if ($request->filled('event')) {
                        $q->where('event', $request->input('event'));
                    }

                    if ($request->filled('subject_type')) {
                        $q->where('subject_type', $request->input('subject_type'));
                    }

                    if ($request->filled('causer_id')) {
                        $causerId = $request->input('causer_id');
                        if ($causerId === 'system') {
                            $q->whereNull('causer_id');
                        } else {
                            $q->where('causer_type', User::class)
                                ->where('causer_id', $causerId);
                        }
                    }

                    if ($request->filled('log_name')) {
                        $q->where('log_name', $request->input('log_name'));
                    }

                    if ($request->filled('date_from')) {
                        $q->whereDate('created_at', '>=', $request->input('date_from'));
                    }

                    if ($request->filled('date_to')) {
                        $q->whereDate('created_at', '<=', $request->input('date_to'));
                    }
                })
                ->editColumn('created_at', function (Activity $activity) {
                    if (!$activity->created_at) {
                        return '-';
                    }

                    $formatted = $activity->created_at->locale('id')->translatedFormat('j M Y, H:i');
                    $human = $activity->created_at->locale('id')->diffForHumans();

                    return '<div class="text-gray-900 fw-bold">' . e($formatted) . '</div>'
                        . '<span class="text-muted fs-8">' . e($human) . '</span>';
                })
                ->addColumn('causer', function (Activity $activity) {
                    $causer = $activity->causer;
                    if (!$causer) {
                        return '<span class="badge badge-light">Sistem / Tamu</span>';
                    }

                    $avatar = '';
                    if (method_exists($causer, 'getPhoto')) {
                        $avatar = '<div class="symbol symbol-35px symbol-circle">'
                            . '<img src="' . e($causer->getPhoto()) . '" alt="' . e($causer->name) . '" loading="lazy" />'
                            . '</div>';
                    }

                    return '<div class="d-flex align-items-center gap-3">'
                        . $avatar
                        . '<div>'
                        . '<div class="text-gray-900 fw-bold">' . e($causer->name) . '</div>'
                        . '<span class="text-muted fs-8">' . e($causer->email ?? '') . '</span>'
                        . '</div>'
                        . '</div>';
                })
                ->editColumn('event', function (Activity $activity) {
                    $badge = $this->resolveEventBadge($activity->event);

                    return '<span class="badge ' . $badge['class'] . ' fw-bold">' . e($badge['label']) . '</span>';
                })
                ->editColumn('log_name', function (Activity $activity) {
                    $module = $activity->log_name ?: class_basename((string) $activity->subject_type);

                    return '<span class="badge badge-light-dark">' . e($module) . '</span>';
                })
                ->editColumn('subject_type', function (Activity $activity) {
                    if (!$activity->subject_type) {
                        return '<span class="text-muted fs-8">-</span>';
                    }

                    $modelName = class_basename($activity->subject_type);
                    $html = '<span class="badge badge-light-info fw-bold">' . e($modelName) . '</span>';

                    if ($activity->subject_id) {
                        $html .= '<span class="text-muted fs-8 d-block mt-1">ID #' . e((string) $activity->subject_id) . '</span>';
                    }

                    return $html;
                })
                ->editColumn('description', function (Activity $activity) {
                    return e((string) $activity->description);
                })
                ->addColumn('detail', function (Activity $activity) {
                    $props = $activity->properties?->toArray() ?? [];
                    $hasDetails = !empty($props);

                    if (!$hasDetails) {
                        return '<span class="text-muted fs-8">-</span>';
                    }

                    return '<button type="button" class="btn btn-sm btn-light-primary btn-activity-detail" data-id="' . e((string) $activity->id) . '">'
                        . 'Lihat'
                        . '</button>';
                })
                ->rawColumns(['created_at', 'causer', 'event', 'log_name', 'subject_type', 'detail'])
                ->make(true);
        }

        $logNames = Activity::query()
            ->select('log_name')
            ->whereNotNull('log_name')
            ->distinct()
            ->orderBy('log_name')
            ->pluck('log_name');

        $modelOptions = self::MODEL_LABELS;
        asort($modelOptions);
        $users = User::query()
            ->select(['id', 'name', 'email'])
            ->orderBy('name')
            ->get();

        return view('management.pages.activity_log.index', [
            'title' => 'Activity Log',
            'menu' => 'activity-log',
            'sub_menu' => '',
            'logNames' => $logNames,
            'modelOptions' => $modelOptions,
            'users' => $users,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $activity = Activity::with(['causer', 'subject'])->findOrFail($id);
        $props = $activity->properties?->toArray() ?? [];
        $newAttrs = $props['attributes'] ?? [];
        $oldAttrs = $props['old'] ?? [];
        $allKeys = array_unique(array_merge(array_keys($oldAttrs), array_keys($newAttrs)));

        $changes = [];
        foreach ($allKeys as $key) {
            $changes[] = [
                'key' => (string) $key,
                'old' => $this->formatPropertyValue($oldAttrs[$key] ?? null),
                'new' => $this->formatPropertyValue($newAttrs[$key] ?? null),
            ];
        }

        $extraProperties = [];
        if (empty($changes) && !empty($props)) {
            foreach ($props as $key => $value) {
                $extraProperties[] = [
                    'key' => (string) $key,
                    'value' => $this->formatPropertyValue($value),
                ];
            }
        }

        $badge = $this->resolveEventBadge($activity->event);

        return response()->json([
            'id' => $activity->id,
            'description' => $activity->description,
            'event_label' => $badge['label'],
            'event_class' => $badge['class'],
            'log_name' => $activity->log_name ?: class_basename((string) $activity->subject_type),
            'subject_type' => $activity->subject_type ? class_basename($activity->subject_type) : '-',
            'subject_id' => $activity->subject_id,
            'created_at' => $activity->created_at?->locale('id')->translatedFormat('j F Y, H:i:s') . ' WIB',
            'causer_name' => $activity->causer?->name ?? 'Sistem / Tamu',
            'causer_email' => $activity->causer?->email ?? '-',
            'changes' => $changes,
            'extra_properties' => $extraProperties,
        ]);
    }

    private function resolveEventBadge(?string $event): array
    {
        return match ($event) {
            'created' => ['class' => 'badge-light-success', 'label' => 'Dibuat'],
            'updated' => ['class' => 'badge-light-warning', 'label' => 'Diperbarui'],
            'deleted' => ['class' => 'badge-light-danger', 'label' => 'Dihapus'],
            default => ['class' => 'badge-light-primary', 'label' => ucfirst((string) ($event ?: 'Aksi'))],
        };
    }

    private function formatPropertyValue(mixed $val): string
    {
        if (is_null($val)) {
            return '-';
        }
        if (is_bool($val)) {
            return $val ? 'true' : 'false';
        }
        if (is_array($val)) {
            return (string) json_encode($val, JSON_UNESCAPED_UNICODE);
        }

        return Str::limit(strip_tags((string) $val), 300);
    }
}
