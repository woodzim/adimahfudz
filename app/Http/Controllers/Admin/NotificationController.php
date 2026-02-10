<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Gallery;
use App\Models\PasswordResetRequest;
use App\Models\NotificationRead;
use App\Models\NotificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Show all notifications with pagination
     */
    public function index(Request $request)
    {
        $sinceHours = (int) $request->query('hours', 720);
        $since = Carbon::now()->subHours($sinceHours);
        $userId = Auth::id();

        // Pending password reset requests
        $pendingResets = PasswordResetRequest::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'type' => 'password_reset',
                    'id' => $r->id,
                    'title' => 'Permintaan reset password',
                    'subtitle' => $r->email,
                    'meta' => ['phone' => $r->phone_whatsapp ?? null],
                    'created_at' => $r->created_at,
                    'updated_at' => $r->created_at,
                    'link' => route('admin.users.index'),
                    'notifiable_type' => PasswordResetRequest::class,
                    'notifiable_id' => $r->id,
                ];
            });

        // All news
        $news = News::with('author', 'category')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($n) use ($userId) {
                $action = 'updated';
                if ($n->created_at->diffInHours(now()) < 1) {
                    $action = 'created';
                }

                $status = $n->publish_status ?? null;
                if ($status === 'published' && $action === 'created') {
                    $verb = 'published';
                } elseif ($status === 'published') {
                    $verb = 'updated (published)';
                } elseif ($status === 'draft' && $action === 'created') {
                    $verb = 'saved as draft';
                } elseif ($status === 'draft') {
                    $verb = 'updated (draft)';
                } else {
                    $verb = $action;
                }

                $read = NotificationRead::where('user_id', $userId)
                    ->where('notifiable_type', News::class)
                    ->where('notifiable_id', $n->id)
                    ->exists();

                return [
                    'type' => 'news',
                    'id' => $n->id,
                    'title' => $n->title,
                    'subtitle' => ($n->author ? $n->author->name : null) . ' • ' . ($n->category ? $n->category->name : ''),
                    'meta' => ['publish_status' => $status],
                    'action' => $verb,
                    'created_at' => $n->created_at,
                    'updated_at' => $n->updated_at,
                    'link' => route('news.show', $n->slug),
                    'read' => $read,
                    'notifiable_type' => News::class,
                    'notifiable_id' => $n->id,
                ];
            });

        // All galleries
        $galleries = Gallery::with('category')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($g) use ($userId) {
                $action = $g->created_at->diffInHours(now()) < 1 ? 'created' : 'updated';
                $read = NotificationRead::where('user_id', $userId)
                    ->where('notifiable_type', Gallery::class)
                    ->where('notifiable_id', $g->id)
                    ->exists();

                return [
                    'type' => 'gallery',
                    'id' => $g->id,
                    'title' => $g->title,
                    'subtitle' => $g->category ? $g->category->name : null,
                    'action' => $action,
                    'created_at' => $g->created_at,
                    'updated_at' => $g->updated_at,
                    'link' => route('admin.gallery.edit', $g->id),
                    'read' => $read,
                    'notifiable_type' => Gallery::class,
                    'notifiable_id' => $g->id,
                ];
            });

        // Fetch notification logs (publish/taken_down/deleted events)
        $logs = NotificationLog::orderBy('created_at', 'desc')
            ->get()
            ->map(function ($l) {
                return [
                    'type' => 'notification_log',
                    'id' => $l->id,
                    'title' => $l->title,
                    'subtitle' => $l->subtitle,
                    'action' => $l->action,
                    'meta' => $l->meta,
                    'created_at' => $l->created_at,
                    'updated_at' => $l->created_at,
                    'link' => null,
                    'read' => false,
                    'notifiable_type' => NotificationLog::class,
                    'notifiable_id' => $l->id,
                ];
            });

        // Merge and sort by recent timestamp
        $allItems = $pendingResets->concat($news)->concat($galleries)->concat($logs)
            ->sortByDesc(function ($i) {
                return $i['updated_at'] ?? $i['created_at'] ?? now();
            })
            ->values();

        // Paginate
        $perPage = 15;
        $page = $request->query('page', 1);
        $total = $allItems->count();
        $paginated = $allItems->slice(($page - 1) * $perPage, $perPage);

        return view('admin.notifications.index', [
            'notifications' => $paginated,
            'page' => $page,
            'perPage' => $perPage,
            'total' => $total,
            'lastPage' => ceil($total / $perPage),
        ]);
    }

    /**
     * Return aggregated notification summary (list + count)
     */
    public function summary(Request $request)
    {
        $sinceHours = (int) $request->query('hours', 24);
        $since = Carbon::now()->subHours($sinceHours);

        $userId = Auth::id();

        // Pending password reset requests
        $pendingResets = PasswordResetRequest::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'type' => 'password_reset',
                    'id' => $r->id,
                    'title' => 'Permintaan reset password',
                    'subtitle' => $r->email,
                    'meta' => ['phone' => $r->phone_whatsapp ?? null],
                    'created_at' => $r->created_at,
                    'link' => route('admin.users.index')
                ];
            });

        // Recent news (created or updated within timeframe)
        $news = News::with('author')
            ->where(function ($q) use ($since) {
                $q->where('created_at', '>=', $since)
                  ->orWhere('updated_at', '>=', $since);
            })
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($n) use ($since, $userId) {
                $action = 'updated';
                if ($n->created_at >= $since) {
                    $action = 'created';
                }

                // Interpret publish status
                $status = $n->publish_status ?? null;
                if ($status === 'published' && $action === 'created') {
                    $verb = 'published';
                } elseif ($status === 'published') {
                    $verb = 'updated (published)';
                } elseif ($status === 'draft' && $action === 'created') {
                    $verb = 'saved as draft';
                } elseif ($status === 'draft') {
                    $verb = 'updated (draft)';
                } else {
                    $verb = $action;
                }

                $read = NotificationRead::where('user_id', $userId)
                    ->where('notifiable_type', News::class)
                    ->where('notifiable_id', $n->id)
                    ->exists();

                return [
                    'type' => 'news',
                    'id' => $n->id,
                    'title' => $n->title,
                    'subtitle' => ($n->author ? $n->author->name : null) . ' • ' . ($n->category ? $n->category->name : ''),
                    'meta' => ['publish_status' => $status],
                    'action' => $verb,
                    'created_at' => $n->created_at,
                    'updated_at' => $n->updated_at,
                    'link' => route('news.show', $n->slug),
                    'read' => $read,
                    'notifiable_type' => News::class,
                    'notifiable_id' => $n->id,
                ];
            });

        // Recent galleries
        $galleries = Gallery::where(function ($q) use ($since) {
                $q->where('created_at', '>=', $since)
                  ->orWhere('updated_at', '>=', $since);
            })
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($g) use ($since, $userId) {
                $action = $g->created_at >= $since ? 'created' : 'updated';
                $read = NotificationRead::where('user_id', $userId)
                    ->where('notifiable_type', Gallery::class)
                    ->where('notifiable_id', $g->id)
                    ->exists();

                return [
                    'type' => 'gallery',
                    'id' => $g->id,
                    'title' => $g->title,
                    'subtitle' => $g->category ? $g->category->name : null,
                    'action' => $action,
                    'created_at' => $g->created_at,
                    'updated_at' => $g->updated_at,
                    'link' => route('admin.gallery.edit', $g->id),
                    'read' => $read,
                    'notifiable_type' => Gallery::class,
                    'notifiable_id' => $g->id,
                ];
            });

        // Merge and sort by recent timestamp
        $items = $pendingResets->concat($news)->concat($galleries)
            ->sortByDesc(function ($i) {
                return $i['updated_at'] ?? $i['created_at'] ?? now();
            })
            ->values()
            ->take(20);

        // Include recent notification logs
        $logs = NotificationLog::where('created_at', '>=', $since)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($l) {
                return [
                    'type' => 'notification_log',
                    'id' => $l->id,
                    'title' => $l->title,
                    'subtitle' => $l->subtitle,
                    'action' => $l->action,
                    'meta' => $l->meta,
                    'created_at' => $l->created_at,
                    'updated_at' => $l->created_at,
                    'link' => null,
                    'read' => false,
                    'notifiable_type' => NotificationLog::class,
                    'notifiable_id' => $l->id,
                ];
            });

        $items = $items->concat($logs)
            ->sortByDesc(function ($i) {
                return $i['updated_at'] ?? $i['created_at'] ?? now();
            })
            ->values()
            ->take(20);

        // mark read status for password reset items
        $items = $items->map(function ($i) use ($userId) {
            if (!isset($i['read'])) {
                $i['read'] = NotificationRead::where('user_id', $userId)
                    ->where('notifiable_type', $i['type'] === 'password_reset' ? PasswordResetRequest::class : ($i['notifiable_type'] ?? null))
                    ->where('notifiable_id', $i['id'])
                    ->exists();
            }
            return $i;
        });

        return response()->json([
            'success' => true,
            'count' => $items->where('read', false)->count(),
            'data' => $items,
        ]);
    }

    public function markRead(Request $request, $type, $id)
    {
        $userId = Auth::id();

        // map type to class for storage
        $map = [
            'news' => News::class,
            'gallery' => Gallery::class,
            'password_reset' => PasswordResetRequest::class,
            'notification_log' => NotificationLog::class,
        ];

        if (!isset($map[$type])) {
            return response()->json(['success' => false, 'message' => 'Unknown type'], 400);
        }

        $notifiableType = $map[$type];

        NotificationRead::updateOrCreate(
            ['user_id' => $userId, 'notifiable_type' => $notifiableType, 'notifiable_id' => $id],
            ['read_at' => now()]
        );

        return response()->json(['success' => true]);
    }

    public function count(Request $request)
    {
        $sinceHours = (int) $request->query('hours', 24);
        $since = Carbon::now()->subHours($sinceHours);

        $userId = Auth::id();

        // IDs for each type within timeframe (for news and galleries)
        $pendingIds = PasswordResetRequest::where('status', 'pending')->pluck('id')->toArray();

        $newsIds = News::where(function ($q) use ($since) {
            $q->where('created_at', '>=', $since)->orWhere('updated_at', '>=', $since);
        })->pluck('id')->toArray();

        $galleryIds = Gallery::where(function ($q) use ($since) {
            $q->where('created_at', '>=', $since)->orWhere('updated_at', '>=', $since);
        })->pluck('id')->toArray();

        // Count read records for each type
        $readPending = 0;
        if (!empty($pendingIds)) {
            $readPending = NotificationRead::where('user_id', $userId)
                ->where('notifiable_type', PasswordResetRequest::class)
                ->whereIn('notifiable_id', $pendingIds)
                ->count();
        }

        $readNews = 0;
        if (!empty($newsIds)) {
            $readNews = NotificationRead::where('user_id', $userId)
                ->where('notifiable_type', News::class)
                ->whereIn('notifiable_id', $newsIds)
                ->count();
        }

        $readGallery = 0;
        if (!empty($galleryIds)) {
            $readGallery = NotificationRead::where('user_id', $userId)
                ->where('notifiable_type', Gallery::class)
                ->whereIn('notifiable_id', $galleryIds)
                ->count();
        }

        // NotificationLog IDs within timeframe
        $logIds = NotificationLog::where('created_at', '>=', $since)->pluck('id')->toArray();

        $readLogs = 0;
        if (!empty($logIds)) {
            $readLogs = NotificationRead::where('user_id', $userId)
                ->where('notifiable_type', NotificationLog::class)
                ->whereIn('notifiable_id', $logIds)
                ->count();
        }

        $logCount = count($logIds);

        $unreadLogs = max(0, $logCount - $readLogs);

        $pending = count($pendingIds);
        $newsCount = count($newsIds);
        $galleryCount = count($galleryIds);

        $unreadPending = max(0, $pending - $readPending);
        $unreadNews = max(0, $newsCount - $readNews);
        $unreadGallery = max(0, $galleryCount - $readGallery);

        $totalUnread = $unreadPending + $unreadNews + $unreadGallery + $unreadLogs;

        return response()->json(['count' => $totalUnread]);
    }
}
