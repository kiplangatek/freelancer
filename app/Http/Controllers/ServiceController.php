<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Rating;
use App\Models\Service;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Routing\Controller as BaseController;

class ServiceController extends BaseController
{
	use SoftDeletes;

	public function __construct()
	{
		$this->middleware('throttle:60,1')->only('search');
	}

	public function index(Request $request)
	{
		$categoryId = $request->input('category');

		// Add caching for categories
		$categories = Cache::remember('categories', 3600, fn() => Category::all());


		$services = Service::query();

		if ($categoryId) {
			$services->where('category_id', $categoryId)->orderBy('created_at', 'asc');
		}

		// Use paginate() to get the total count
		$services = $services->orderBy('created_at', 'asc')->paginate(4)->appends(['category' => $categoryId]);

		// Get total count of filtered services
		$totalCount = $services->total();

		return view('services.index', compact('services', 'categories', 'totalCount'));
	}

	public function services($id)
	{
		// Fetch the freelancer by ID with their ratings and services
		$freelancer = User::with('ratings', 'services')->findOrFail($id);

		// Calculate the average rating
		$averageRating = $freelancer->averageRating();

		// Fetch services associated with this freelancer, paginated
		$services = $freelancer->services()->latest()->paginate(3);

		// Count all ratings for the freelancer
		$allRatings = $freelancer->ratings()->count();

		// Pass the freelancer, services, average rating, and all ratings to the view
		return view('freelancer.services', compact('freelancer', 'services', 'averageRating', 'allRatings'));
	}

	public function show(Service $service)
	{
		// Retrieve the freelancer ID from the service
		$freelancerId = $service->freelancer_id;
		$serviceRatings = Service::with('ratings')->findOrFail($service->id);

		$allRatings = $serviceRatings->ratings()->count();
		$averageRating = $serviceRatings->averageRating();

		// Pass service and freelancerId to the view
		return view('services.show', compact('service', 'freelancerId', 'averageRating', 'allRatings'));
	}

	public function my(Service $service, Application $application)
	{
		$user = Auth::user();
		$userId = Auth::id();
		$ratings = Rating::where('freelancer_id', $userId)
			->avg('rating');
		$categories = Category::all();
		$averageRating = $ratings ? number_format($ratings, 1) : '0.0';
		$applications = Application::where('applicant_id', $user->id)
			->with('service')
			->orderBy('client_status', 'asc')
			->orderBy('status', 'asc')
			->get();
		$services = Service::where('freelancer_id', $userId)->latest('id')->get();
		$activeApplications = Application::where('freelancer_id', Auth::id())
			->with(['service', 'applicant'])
			->orderBy('client_status', 'asc') // false (0) at the top, true (1) at the bottom
			->orderBy('status', 'asc') // false (0) at the top, true (1) at the bottom
			->get();

		$messages = Message::where('sender_id', $userId)
			->orWhere('receiver_id', $userId)
			->with(['sender', 'receiver'])
			->get();

		// Group messages by the other user's ID
		$chats = $messages->groupBy(fn($message) => $message->sender_id === $userId ? $message->receiver_id : $message->sender_id);

		// Initialize the unread count
		$unreadCount = 0;

		// Iterate through each chat group
		foreach ($chats as $messages) {
			// Check if there are messages in the group
			if ($messages->isNotEmpty()) {
				// Get the last message of the group
				$lastMessage = $messages->last();

				// Increment the count if the last message is unread
				if ($lastMessage->status === 'unread' && $lastMessage->sender_id !== Auth::user()->id) {
					$unreadCount++;
				}
			}
		}


		return view('profile.my', compact('services', 'activeApplications', 'categories', 'averageRating', 'applications', 'unreadCount'));
	}

	public function store(Request $request)
	{
		// Sanitize inputs
		$sanitizedTitle = strip_tags($request->input('title'));
		$sanitizedDetails = strip_tags($request->input('details'));

		$request->merge([
			'title' => $sanitizedTitle,
			'details' => $sanitizedDetails
		]);

		$request->validate([
			'title' => 'required|min:10',
			'price' => 'required|numeric',
			'details' => 'required',
			'category_id' => 'required|exists:categories,id',
			'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
		]);

		$details = $request->all();

		// Handle the photo upload
		if ($image = $request->file('image')) {
			$destinationPath = 'storage/services/';
			// Get the service title and replace spaces with hyphens
			$serviceTitle = str_replace(' ', '-', $details['title']);

			// Create the image filename with the formatted title and the original file extension
			$serviceImage = $serviceTitle . '.' . $image->getClientOriginalExtension();

			// Move the image to the destination path
			$image->move($destinationPath, $serviceImage);

			// Store the image name in the $details array
			$details['image'] = $serviceImage;
		}

		Service::create([
			'title' => $details['title'],
			'price' => $details['price'],
			'details' => $details['details'],
			'category_id' => $details['category_id'],
			'image' => $details['image'] ?? null,
			'freelancer_id' => Auth::id(),
		]);

		return redirect()->route('services.my')->with('success', 'Service created successfully.');
	}

	public function edit(Service $service)
	{
		return view('services.edit', ['service' => $service]);
	}


	public function update(Service $service, Request $request)
	{
		try {
			DB::beginTransaction();

			$validatedData = $request->validate([
				'title' => 'sometimes|min:10',
				'price' => 'sometimes|numeric',
				'details' => 'sometimes',
				'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
			]);

			// Sanitize inputs
			if (!empty($validatedData['title'])) {
				$validatedData['title'] = strip_tags($validatedData['title']);
			}
			if (!empty($validatedData['details'])) {
				$validatedData['details'] = strip_tags($validatedData['details']);
			}

			// Handle the photo upload if an image is provided
			if ($image = $request->file('image')) {
				$destinationPath = 'storage/services/';
				$newImage = date('YmdHis') . "." . $image->getClientOriginalExtension();

				// Check if there is an existing image and delete it
				if ($service->image && file_exists(public_path("{$destinationPath}{$service->image}"))) {
					unlink(public_path("{$destinationPath}{$service->image}"));
				}

				// Move the new image to the storage
				$image->move($destinationPath, $newImage);
				$validatedData['image'] = $newImage;
			}

			// Always update the freelancer_id to the currently authenticated user
			$validatedData['freelancer_id'] = Auth::id();

			// Perform the update on the service model
			$service->update($validatedData);

			DB::commit();
			return redirect('/services/' . $service->id)->with('success', 'Service updated successfully.');
		} catch (\Exception $e) {
			DB::rollBack();
			Log::error('Service update failed: ' . $e->getMessage());
			return redirect()->back()->with('error', 'Failed to update service. Please try again.');
		}
	}

	public function destroy(Service $service)
	{
		try {
			if ($service->freelancer_id !== Auth::id()) {
				abort(403);
			}

			DB::beginTransaction();

			if ($service->applications()->exists()) {
				return redirect()->back()->with('error', 'Cannot delete service with active applications.');
			}

			if ($service->image && \Storage::exists('services/' . $service->image)) {
				\Storage::delete('services/' . $service->image);
			}

			$service->delete(); // This will now soft delete

			DB::commit();
			return redirect()->back()->with('success', 'Service archived successfully.');
		} catch (\Exception $e) {
			DB::rollBack();
			Log::error('Service deletion failed: ' . $e->getMessage());
		}
	}
	public function search(Request $request)
	{
		$search = strip_tags($request->search); {
			// Add rate limiting
			$this->middleware('throttle:60,1');

			$search = strip_tags($request->search);

			try {
				$services = Service::where(function ($query) use ($search) {
					$query->where('title', 'like', "%$search%")
						->orWhere('details', 'like', "%$search%");
				})->orWhereHas('freelancer', function ($query) use ($search) {
					$query->where('name', 'like', "%$search%");
				})->paginate(6);

				$categories = Cache::remember('categories', 3600, function () {
					return Category::all();
				});

				$totalCount = $services->total();

				return view('services.index', compact('search', 'categories', 'totalCount', 'services'));
			} catch (\Exception $e) {
				Log::error('Search failed: ' . $e->getMessage());
				return redirect()->back()->with('error', 'Search failed. Please try again.');
			}
		}
	}

	public function analysis()
	{
		try {
			$user = Auth::user();
			$clientId = $user->id;

			// 1. Core Request Counters (Total submitted by this client)
			$applicationsCount = Application::where('applicant_id', $clientId)->count();

			// 2. Completed Status Counter (Both sides approved)
			$completedCount = Application::where('applicant_id', $clientId)
				->where('status', 1)
				->where('client_status', 1)
				->count();

			// 3. Structural Spending Computations
			// Changed logic: Sum up spending for ALL active/completed jobs so it's not 0
			$totalSpending = DB::table('services')
				->join('applications', 'services.id', '=', 'applications.service_id')
				->where('applications.applicant_id', $clientId)
				->whereIn('applications.status', [0, 1]) // Calculates both pending (0) and accepted (1)
				->sum('services.price') ?? 0;

			// 4. Calculate Average Order Value (AOV) based on total applications to prevent 0
			$averageSpend = $applicationsCount > 0 ? round($totalSpending / $applicationsCount, 2) : 0;

			// 5. Historical Spending Milestones grouped by YYYY-MM
			$rawMonthlySpending = Application::where('applications.applicant_id', $clientId)
				->whereIn('applications.status', [0, 1])
				->whereNotNull('applications.updated_at')
				->leftJoin('services', 'applications.service_id', '=', 'services.id')
				->selectRaw("strftime('%Y-%m', applications.updated_at) as period, SUM(services.price) as spent")
				->groupByRaw("strftime('%Y-%m', applications.updated_at)")
				->pluck('spent', 'period')
				->toArray();

			// Ensure current month card metric displays properly
			$currentMonthKey = \Carbon\Carbon::now()->format('Y-m');
			$currentMonthSpending = $rawMonthlySpending[$currentMonthKey] ?? 0;

			// 6. Deliver clean parameters back to AlpineJS
			return response()->json([
				'applications'          => $applicationsCount,
				'completed'             => $completedCount,
				'spending'              => round($totalSpending, 2),
				'averageSpend'          => $averageSpend,
				'currentMonthEarnings'  => round($currentMonthSpending, 2),
				'percentageChange'      => 0,
				'monthlyEarnings'       => $rawMonthlySpending
			]);
		} catch (\Exception $e) {
			\Log::error('Error in Client Analysis method:', ['error' => $e->getMessage()]);
			return response()->json(['error' => 'Unable to fetch client analysis data'], 500);
		}
	}
}