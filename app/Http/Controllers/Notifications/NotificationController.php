<?php

namespace App\Http\Controllers\Notifications;

use Throwable;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class NotificationController extends Controller
{
	protected string $databaseType = 'user-notification';

	function index(string $page)
	{
		try {
			$perpage = config('notifications.perpage', 6);
			$page < 1 ? $page = 1 : $page = (int) $page;
			$offset = ($page - 1) * $perpage;
			if ($offset < 0) $offset = 0;

			$list = Auth::user()->notifications()
				->reorder()
				->orderByRaw('read_at IS NOT NULL ASC')
				->orderBy('created_at', 'desc')
				->where('type', $this->databaseType)
				->offset($offset)
				->limit($perpage)
				->orderBy('read_at')
				->get()->each(function ($n) {
					$n->formatted_created_at = $n->created_at->format('Y-m-d H:i:s');
				});

			$unread = Auth::user()->unreadNotifications()
				->where('type', $this->databaseType)
				->count();

			$count = Auth::user()->notifications()
				->where('type', $this->databaseType)
				->count();

			Inertia::flash('data', [
				'error' => null,
				'notifications' => $list ?? [],
				'unread' => $unread,
				'all' => $count,
			]);
		} catch (Throwable $e) {
			Inertia::flash('data', [
				'error' => __('Notifications error.'),
				'notifications' => [],
				'unread' => 0,
				'all' => 0,
			]);
		}
		return back();
	}

	function toggle(string $id)
	{
		try {
			$item = Auth::user()->notifications()
				->where('type', $this->databaseType)
				->find($id);

			if ($item != null) {
				$item->read_at != null ? $item->markAsUnread() : $item->markAsRead();
			}

			Inertia::flash('data', [
				'error' => null,
			]);
		} catch (Throwable $e) {
			Inertia::flash('data', [
				'error' => __('Notifications error.'),
			]);
		}

		return back();
	}

	function readall()
	{
		try {
			Auth::user()->unreadNotifications()
				->where('type', $this->databaseType)
				->update(['read_at' => now()]);

			Inertia::flash('data', [
				'error' => null,
			]);
		} catch (Throwable $e) {
			Inertia::flash('data', [
				'error' => __('Notifications error.'),
			]);
		}
		return back();
	}

	function remove(string $id)
	{
		try {
			$item = Auth::user()->notifications()
				->where('type', $this->databaseType)->find($id);

			if ($item != null) {
				$item->delete();
			}

			Inertia::flash('data', [
				'error' => null,
			]);
		} catch (Throwable $e) {
			Inertia::flash('data', [
				'error' => __('Notifications error.'),
			]);
		}
		return back();
	}

	function unread()
	{
		try {
			$unread = Auth::user()->unreadNotifications()
				->where('type', $this->databaseType)
				->count();

			Inertia::flash('data', [
				'error' => null,
				'unread' => $unread,
			]);
		} catch (Throwable $e) {
			Inertia::flash('data', [
				'error' => __('Notifications error.'),
				'unread' => 0,
			]);
		}
		return back();
	}
}
