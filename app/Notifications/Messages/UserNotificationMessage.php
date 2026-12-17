<?php

namespace App\Notifications\Messages;

/**
 * User notification message class
 *
 * $msg = new UserNotificationMessage();
 * $msg->id(123);
 * $msg->image('avatars/1.webp');
 * $msg->title('Alex ask for permissions.');
 * $msg->content('Allow access to space.webp file.');
 * $msg->link('/access/hash-123', 'Allow', 'notification-allow');
 * $msg->linkAccept('/deny/hash-123', 'Accept');
 * $msg->linkDeny('/deny/hash-123', 'Deny');
 * $user->notifyNow(new UserNotification($msg));
 * $user->notify(new UserNotification($msg));
 */
class UserNotificationMessage
{
	protected int $id = 0;
	protected string $name = 'OfficeBot';
	protected mixed $image = '/default/notifications/officebot.webp';
	protected string $title = '';
	protected string $content = '';
	protected array $links = [];

	function id(int $id)
	{
		return $this->id = $id;
	}

	function image(string $path)
	{
		return $this->image = $path;
	}

	function name(string $str)
	{
		return $this->name = trans($str);
	}

	function title(string $str)
	{
		return $this->title = trans($str);
	}

	function content(string $str)
	{
		return $this->content = trans($str);
	}

	function link(string $url, string $text = 'See More', string $class = 'notify_link')
	{
		if (!empty($url) && !empty($text)) {
			$this->links[] = [
				'url' => $url,
				'text' => trans($text),
				'class' => $class,
			];
		}
	}

	function linkAccept(string $url, string $text = 'Accept')
	{
		$this->link($url, $text, 'notify_link_accept');
	}

	function linkDeny(string $url, string $text = 'Deny')
	{
		$this->link($url, $text, 'notify_link_deny');
	}

	function getId()
	{
		return $this->id;
	}

	function getImage()
	{
		return $this->image;
	}

	function getName()
	{
		return $this->name;
	}

	function getTitle()
	{
		return $this->title;
	}

	function getContent()
	{
		return $this->content;
	}

	function getLinks()
	{
		return $this->links;
	}
}
