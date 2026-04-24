<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use App\Models\ShortUrlClick;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShortUrlController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $filter = $request->string('filter')->toString();
        $query = $this->buildVisibilityQuery($user);

        $this->applyClickFilterToUrlsQuery($query, $filter);
        $this->applyClickCountWithFilter($query, $filter);

        return view('urls.index', [
            'urls' => $query->latest('short_urls.id')->paginate(10)->withQueryString(),
            'activeFilter' => $filter,
            'clicksColumnLabel' => $filter === '' ? 'Total clicks' : 'Clicks in range',
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $user = auth()->user();
        $filter = $request->string('filter')->toString();
        $query = $this->buildVisibilityQuery($user);

        $this->applyClickFilterToUrlsQuery($query, $filter);
        $this->applyClickCountWithFilter($query, $filter);

        $rows = $query->with(['user', 'company'])->latest('short_urls.id')->get();
        $filename = 'short-urls-' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows, $filter) {
            $stream = fopen('php://output', 'w');
            $clickHeader = $filter === '' ? 'Total Clicks' : 'Clicks In Range';
            fputcsv($stream, ['Short Code', 'Original URL', 'Created By', 'Company', 'Created At', $clickHeader]);
            foreach ($rows as $url) {
                fputcsv($stream, [
                    $url->short_code,
                    $url->original_url,
                    $url->user?->email,
                    $url->company?->name,
                    $url->created_at?->toDateTimeString(),
                    $url->clicks_count,
                ]);
            }
            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function store(Request $request)
    {
        abort(403, 'Short URL creation is disabled for all roles.');
    }

    public function redirect($code)
    {
        if (!auth()->check()) {
            abort(403);
        }

        $url = ShortUrl::where('short_code', $code)->firstOrFail();

        ShortUrlClick::create(['short_url_id' => $url->id]);

        return redirect($url->original_url);
    }

    private function buildVisibilityQuery($user)
    {
        $query = ShortUrl::query();

        if ($user->hasRole('SuperAdmin')) {
            $query->whereRaw('1 = 0');
        } elseif ($user->hasRole('Admin')) {
            $query->where('company_id', '!=', $user->company_id);
        } elseif ($user->hasRole('Member')) {
            $query->where('user_id', '!=', $user->id);
        } else {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    /**
     * When set, only URLs with at least one click in the period are listed (click-based analytics).
     */
    private function applyClickFilterToUrlsQuery($query, string $filter): void
    {
        if ($filter === '') {
            return;
        }

        $query->whereHas('clicks', function ($q) use ($filter) {
            $this->applyClickDateConstraint($q, $filter);
        });
    }

    private function applyClickCountWithFilter($query, string $filter): void
    {
        if ($filter === '') {
            $query->withCount('clicks');

            return;
        }

        $query->withCount([
            'clicks as clicks_count' => function ($q) use ($filter) {
                $this->applyClickDateConstraint($q, $filter);
            },
        ]);
    }

    private function applyClickDateConstraint($query, string $filter): void
    {
        if ($filter === 'today') {
            $query->whereDate('created_at', today());
        }

        if ($filter === 'last_week') {
            $query->whereBetween('created_at', [now()->subWeek()->startOfDay(), now()->endOfDay()]);
        }

        if ($filter === 'last_month') {
            $query->whereBetween('created_at', [now()->subMonth()->startOfDay(), now()->endOfDay()]);
        }
    }
}
