<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Service;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

// Correct import

class FreelancerDashboardController extends Controller
{
	public function index()
	{
		$user = Auth::user();
		return view('freelancer.index', compact('user'));
	}

	public function creator()
	{
		// Get all users who are of type 'freelancer' and have services
		$freelancers = User::where('usertype', 'freelancer')
			->whereIn('id', function ($query) {
				$query->select('id')
					->from('users')
					->distinct();
			})
			->get();

		// Calculate average ratings for each freelancer
		foreach ($freelancers as $freelancer) {
			// Get all ratings for this freelancer
			$ratings = Rating::where('freelancer_id', $freelancer->id)->get();


			// Calculate average rating
			$averageRating = $ratings->avg('rating');

			// If there are no ratings, set the average to 0.0
			$freelancer->averageRating = $averageRating ? number_format($averageRating, 1) : '0.0';
		}

		// Pass freelancers data to the view
		return view('creators', compact('freelancers'));
	}


	public function getAnalysis(Request $request)
	{
		try {
			$user = Auth::user();
			$freelancerId = $user->id;

			// 1. Core Request Counters
			$clientRequestsCount = Application::where('freelancer_id', $freelancerId)->count();
			$myRequestsCount = Application::where('applicant_id', $user->id)->count();

			// 2. Completed Status Counters
			$clientCompletedCount = Application::where('freelancer_id', $freelancerId)
				->where('status', 1)
				->where('client_status', 1)
				->count();

			$myCompletedCount = Application::where('applicant_id', $user->id)
				->where('status', 1)
				->where('client_status', 1)
				->count();

			// 3. Structural Revenue Computations (Applying your 10% platform deduction)
			$rawTotalEarnings = DB::table('services')
				->leftJoin('applications', 'services.id', '=', 'applications.service_id')
				->where('services.freelancer_id', $freelancerId)
				->where('applications.status', 1)
				->where('applications.client_status', 1)
				->sum('services.price') ?? 0;

			$allTimeEarnings = round($rawTotalEarnings * 0.90, 2);

			// 4. Fetching Monthly Historical Milestones (Retaining SQLite 'YYYY-MM' structural grouping)
			$rawMonthlyData = Application::where('applications.freelancer_id', $freelancerId)
				->where('applications.status', 1)
				->where('applications.client_status', 1)
				->whereNotNull('applications.updated_at')
				->leftJoin('services', 'applications.service_id', '=', 'services.id')
				->selectRaw("strftime('%Y-%m', applications.updated_at) as period, SUM(services.price) as earnings")
				->groupByRaw("strftime('%Y-%m', applications.updated_at)")
				->pluck('earnings', 'period')
				->toArray();

			// 5. Keep keys in raw 'YYYY-MM' format but apply the 10% platform deduction rule cleanly
			$processedMonthlyEarnings = [];
			foreach ($rawMonthlyData as $period => $earnings) {
				$processedMonthlyEarnings[$period] = round($earnings * 0.90, 2);
			}

			// 6. Calculate Growth Fluctuations
			$currentMonthKey = Carbon::now()->format('Y-m');
			$previousMonthKey = Carbon::now()->subMonth()->format('Y-m');

			$currentMonthEarnings = $processedMonthlyEarnings[$currentMonthKey] ?? 0;
			$previousMonthEarnings = $processedMonthlyEarnings[$previousMonthKey] ?? 0;

			if ($previousMonthEarnings == 0) {
				$percentageChange = $currentMonthEarnings > 0 ? 100 : 0;
			} else {
				$percentageChange = (($currentMonthEarnings - $previousMonthEarnings) / $previousMonthEarnings) * 100;
			}

			// 7. Deliver raw chronological keys back to the client side
			return response()->json([
				'clientRequestsCount'  => $clientRequestsCount,
				'myRequestsCount'      => $myRequestsCount,
				'clientCompletedCount' => $clientCompletedCount,
				'myCompletedCount'     => $myCompletedCount,
				'allTimeEarnings'      => $allTimeEarnings,
				'percentageChange'     => round($percentageChange, 0),
				'monthlyEarnings'      => $processedMonthlyEarnings // e.g., ["2025-11" => 4500, "2026-05" => 12000]
			]);
		} catch (\Exception $e) {
			Log::error('Error in getAnalysis method:', ['error' => $e->getMessage()]);
			return response()->json(['error' => 'Unable to fetch analysis data'], 500);
		}
	}
}