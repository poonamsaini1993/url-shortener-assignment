<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('SuperAdmin')) {
            return view('dashboard.superadmin', [
                'companies' => Company::withCount('users')->latest()->take(10)->get(),
                'recentUsers' => User::with('company')->latest()->take(10)->get(),
                'totalUsers' => User::count(),
                'totalUrls' => ShortUrl::count(),
            ]);
        }

        if ($user->hasRole('Admin')) {
            return view('dashboard.admin', [
                'externalUrls' => ShortUrl::with(['user', 'company'])
                    ->where('company_id', '!=', $user->company_id)
                    ->latest()
                    ->take(10)
                    ->get(),
                'teamMembers' => User::role(['Sales', 'Manager'])
                    ->where('company_id', $user->company_id)
                    ->latest()
                    ->take(10)
                    ->get(),
            ]);
        }

        if ($user->hasRole('Member')) {
            return view('dashboard.member', [
                'visibleUrls' => ShortUrl::with(['user', 'company'])
                    ->where('user_id', '!=', $user->id)
                    ->latest()
                    ->take(10)
                    ->get(),
            ]);
        }

        return view('dashboard.user', [
            'myUrls' => ShortUrl::with('company')
                ->withCount('clicks')
                ->where('user_id', $user->id)
                ->latest()
                ->take(10)
                ->get(),
        ]); // Sales / Manager
    }

    public function downloadReport(): StreamedResponse
    {
        $user = auth()->user();

        if (!$user->hasRole('SuperAdmin')) {
            abort(403, 'Only SuperAdmin can download global reports.');
        }

        $filename = 'superadmin-report-' . now()->format('Ymd_His') . '.csv';
        $companies = Company::withCount(['users', 'urls'])->orderBy('name')->get();

        return response()->streamDownload(function () use ($companies) {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Company', 'Total Users', 'Total URLs']);
            foreach ($companies as $company) {
                fputcsv($stream, [
                    $company->name,
                    $company->users_count,
                    $company->urls_count,
                ]);
            }
            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
