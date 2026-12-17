<?php

namespace App\Notifications;

use App\Notifications\Messages\UserNotificationMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserNotification extends Notification
{
	use Queueable;

	public function __construct(
		protected UserNotificationMessage $message
	) {}

	public function via(object $notifiable): array
	{
		return ['database'];
	}

	public function toArray(object $notifiable): array
	{
		return [
			'user_id' => $notifiable->id,
			'sender_id' => $this->message->getId(),
			'sender_name' => $this->message->getName(),
			'sender_image' => $this->message->getImage(),
			'title' => $this->message->getTitle(),
			'message' => $this->message->getContent(),
			'links' => $this->message->getLinks(),
		];
	}

	/**
	 * Get the notification's database type.
	 *
	 * @return string
	 */
	public function databaseType(object $notifiable): string
	{
		return 'user-notification';
	}
}
