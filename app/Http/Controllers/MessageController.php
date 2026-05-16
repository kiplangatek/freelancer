<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Events\MessageEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
	public function index()
	{
		// Fetch all unique chat users for the authenticated user
		$userId = Auth::user()->id;

		$chats = Message::where('sender_id', $userId)
			->orWhere('receiver_id', $userId)
			->with(['sender', 'receiver'])
			->get()
			->groupBy(function ($message) use ($userId) {
				// Group messages by the user ID of the other person
				return $message->sender_id === $userId ? $message->receiver_id : $message->sender_id;
			});

		// Sort the chats by the latest message's created_at in descending order
		$chats = $chats->sortByDesc(function ($messages) {
			return $messages->last()->created_at;
		});

		// Count unread messages for each chat
		$unreadCounts = $chats->mapWithKeys(function ($messages, $chatWithUserId) use ($userId) {
			$unreadCount = $messages->where('receiver_id', $userId)->where('status', 'unread')->count();
			return [$chatWithUserId => $unreadCount];
		});

		return view('messages.index', compact('chats', 'unreadCounts'));
	}

	public function fetchMessages(User $user)
	{
		$userId = Auth::id();

		$messages = Message::where(function ($q) use ($userId, $user) {
			$q->where('sender_id', $userId)->where('receiver_id', $user->id);
		})
			->orWhere(function ($q) use ($userId, $user) {
				$q->where('sender_id', $user->id)->where('receiver_id', $userId);
			})
			->orderBy('created_at', 'asc')
			->get();

		return response()->json($messages);
	}


	public function show(User $user)
	{
		$userId = Auth::id();

		// Mark unread messages as read
		Message::where('sender_id', $user->id)
			->where('receiver_id', $userId)
			->where('status', 'unread')
			->update(['status' => 'read']);

		// Fetch all messages between the two users
		$messages = Message::where(function ($query) use ($userId, $user) {
			$query->where('sender_id', $userId)
				->where('receiver_id', $user->id);
		})
			->orWhere(function ($query) use ($userId, $user) {
				$query->where('sender_id', $user->id)
					->where('receiver_id', $userId);
			})
			->orderBy('created_at', 'asc')
			->get();

		return view('messages.chat', compact('messages', 'user'));
	}



	public function store(Request $request)
	{
		$request->validate([
			'message' => 'required_without:file|nullable|string',
			'receiver_id' => 'required|exists:users,id',
			'file' => 'nullable|file|mimes:jpeg,jpg,png,gif,pdf,docx,rar|max:5120',
		]);

		$message = new Message();
		$message->sender_id = Auth::id();
		$message->receiver_id = $request->receiver_id;
		$message->message = $request->message;
		$message->status = 'unread';

		if ($request->hasFile('file')) {
			$file = $request->file('file');
			// Save precisely to storage/app/public/messages
			$filename = time() . '_' . $file->getClientOriginalName();
			$file->storeAs('public/messages', $filename);
			$message->file = $filename;
		}

		$message->save();
		return response()->json($message);
	}
}