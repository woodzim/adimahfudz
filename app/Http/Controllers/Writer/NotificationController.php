<?php

namespace App\Http\Controllers\Writer;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Category;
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

        // Fetch notification logs (all events for writers)
        $logs = NotificationLog::orderBy('created_at', 'desc')
            ->get()
            ->map(function ($l) use ($userId) {
                $read = NotificationRead::where('user_id', $userId)
                    ->where('notifiable_type', NotificationLog::class)
                    ->where('notifiable_id', $l->id)
                    ->exists();

                // Compute link based on notifiable_type
                $link = $l->link; // Use stored link if available
                if (!$link) {
                    if ($l->notifiable_type === News::class) {
                        $news = News::find($l->notifiable_id);
                        if ($news) {
                            $link = route('news.show', $news->slug);
                        }
                    } elseif ($l->notifiable_type === Gallery::class) {
                        $gallery = Gallery::find($l->notifiable_id);
                        if ($gallery) {
                            $link = route('gallery.index');
                        }
                    } elseif ($l->notifiable_type === Category::class) {
                        $link = route('writer.categories.index');
                    }
                }

                return [
                    'type' => 'notification_log',
                    'id' => $l->id,
                    'title' => $l->title,
                    'subtitle' => $l->subtitle,
                    'action' => $l->action,
                    'meta' => $l->meta,
                    'created_at' => $l->created_at,
                    'updated_at' => $l->created_at,
                    'link' => $link,
                    'read' => $read,
                    'notifiable_type' => NotificationLog::class,
                    'notifiable_id' => $l->id,
                ];
            });

        // Paginate
        $perPage = 15;
        $page = $request->query('page', 1);
        $total = $logs->count();
        $paginated = $logs->slice(($page - 1) * $perPage, $perPage);

        return view('writer.notifications.index', [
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

        // Recent notification logs
        $logs = NotificationLog::where('created_at', '>=', $since)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($l) use ($userId) {
                $read = NotificationRead::where('user_id', $userId)
                    ->where('notifiable_type', NotificationLog::class)
                    ->where('notifiable_id', $l->id)
                    ->exists();

                // Compute link based on notifiable_type
                $link = $l->link; // Use stored link if available
                if (!$link) {
                    if ($l->notifiable_type === News::class) {
                        $news = News::find($l->notifiable_id);
                        if ($news) {
                            $link = route('news.show', $news->slug);
                        }
                    } elseif ($l->notifiable_type === Gallery::class) {
                        $gallery = Gallery::find($l->notifiable_id);
                        if ($gallery) {
                            $link = route('gallery.index');
                        }
                    } elseif ($l->notifiable_type === Category::class) {
                        $link = route('writer.categories.index');
                    }
                }

                return [
                    'type' => 'notification_log',
                    'id' => $l->id,
                    'title' => $l->title,
                    'subtitle' => $l->subtitle,
                    'action' => $l->action,
                    'meta' => $l->meta,
                    'created_at' => $l->created_at,
                    'updated_at' => $l->created_at,
                    'link' => $link,
                    'read' => $read,
                    'notifiable_type' => NotificationLog::class,
                    'notifiable_id' => $l->id,
                ];
            })
            ->take(20);

        return response()->json([
            'success' => true,
            'count' => $logs->where('read', false)->count(),
            'data' => $logs,
        ]);
    }

    public function markRead(Request $request, $type, $id)
    {
        $userId = Auth::id();

        // map type to class for storage
        $map = [
            'news' => News::class,
            'gallery' => Gallery::class,
            'category' => Category::class,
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

        return response()->json(['count' => $unreadLogs]);
    }
}
