<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\DonationLog;
use App\Models\Donor;
use App\Models\Phlebotomist;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $startOfRange = now()->startOfMonth()->subMonths(5);
        $endOfRange = now()->endOfMonth();

        $donationsByMonth = DonationLog::query()
            ->whereBetween('created_at', [$startOfRange, $endOfRange])
            ->get(['created_at'])
            ->groupBy(fn (DonationLog $donation) => $donation->created_at->format('Y-m'))
            ->map(fn ($donations) => $donations->count());

        $monthlyDonations = collect(range(0, 5))
            ->map(function (int $offset) use ($startOfRange, $donationsByMonth) {
                $month = $startOfRange->copy()->addMonths($offset);

                return [
                    'month' => $month->format('M'),
                    'count' => $donationsByMonth->get($month->format('Y-m'), 0),
                ];
            });

        $recentDonations = DonationLog::query()
            ->latest()
            ->limit(6)
            ->get(['id', 'created_at'])
            ->map(fn (DonationLog $donation) => [
                'id' => $donation->id,
                'date' => $donation->created_at->format('M j, Y'),
                'time' => $donation->created_at->format('g:i A'),
            ]);

        return Inertia::render('dashboard', [
            'stats' => [
                'donors' => Donor::query()->count(),
                'campaigns' => Campaign::query()->count(),
                'phlebotomists' => Phlebotomist::query()->count(),
                'donations' => DonationLog::query()->count(),
            ],
            'monthlyDonations' => $monthlyDonations,
            'recentDonations' => $recentDonations,
        ]);
    }
}
