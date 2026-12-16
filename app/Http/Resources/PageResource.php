<?php

namespace App\Http\Resources;

use App\Validate\Html;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'link_name' => $this->link_name,
            'content' => Html::format($page->content ?? ''),
            'show_menu' => (bool) $this->show_menu,
            'show_footer' => (bool) $this->show_footer,
            'show_form' => (bool) $this->show_form,
            'header' => (bool) $this->header,
            'footer' => (bool) $this->footer,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i'),
            // 'image' => $page->image ? '/image/' . $page->image : null,
        ];
    }
}
