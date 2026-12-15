<?php

namespace App\Http\Controllers\Admin\Analytics;

use App\Http\Controllers\Controller;
use App\Models\UtmLog;
use Carbon\Carbon;
use Inertia\Inertia;

class UtmReportController extends Controller
{
	public function index()
	{
		// Najskuteczniejsze Źródła (Sources)
		$topSources = UtmLog::select('utm_source', 'utm_medium')
			->selectRaw('count(*) as total_clicks')
			->selectRaw('count(user_id) as total_registrations')
			->selectRaw('count(order_id) as total_orders')
			->groupBy('utm_source', 'utm_medium')
			->orderByDesc('total_orders')
			->limit(10)
			->get();

		// Najskuteczniejsze Kampanie (Campaigns)
		$topCampaigns = UtmLog::select('utm_campaign', 'utm_source')
			->selectRaw('count(*) as total_clicks')
			->selectRaw('count(user_id) as total_registrations')
			->selectRaw('count(order_id) as total_orders')
			->groupBy('utm_campaign', 'utm_source')
			->orderByDesc('total_orders')
			->limit(10)
			->get();

		// Wykres
		$chartData = UtmLog::selectRaw('DATE(created_at) as date')
			->selectRaw('count(*) as views')
			->where('created_at', '>=', now()->subDays(7))
			->groupBy('date')
			->orderBy('date', 'asc')
			->get();

		return Inertia::render('admin/analytics/UtmReport', [
			'topCampaigns' => $topCampaigns,
			'topSources' => $topSources,
			'chartData' => $chartData,
			'trendsData' => $this->trendsData(),
		]);
	}

	public function trendsData($days = 6)
	{
		$startDate = Carbon::now()->subDays($days)->startOfDay();
		$endDate = Carbon::now()->endOfDay();

		// Pobieramy zagregowane dane dzień po dniu
		$rawTrends = UtmLog::selectRaw('DATE(created_at) as date')
			->selectRaw('COUNT(CASE WHEN user_id IS NULL AND order_id IS NULL THEN 1 END) as clicks')
			->selectRaw('COUNT(user_id) as registrations')
			->selectRaw('COUNT(order_id) as orders')
			->whereBetween('created_at', [$startDate, $endDate])
			->groupBy('date')
			->orderBy('date', 'asc')
			->get()
			->keyBy('date');

		// Uzupełniamy ewentualne brakujące dni zerami
		$trendsData = [];

		for ($i = $days; $i >= 0; $i--) {
			$dateString = Carbon::now()->subDays($i)->format('Y-m-d');

			if ($rawTrends->has($dateString)) {
				$trendsData[] = [
					'date' => $dateString,
					'clicks' => (int) $rawTrends[$dateString]->clicks,
					'registrations' => (int) $rawTrends[$dateString]->registrations,
					'orders' => (int) $rawTrends[$dateString]->orders,
				];
			} else {
				$trendsData[] = [
					'date' => $dateString,
					'clicks' => 0,
					'registrations' => 0,
					'orders' => 0,
				];
			}
		}

		return $trendsData;
	}
}
