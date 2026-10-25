<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Post;

trait FormatsPostListForDatatable
{
    protected function plCheckbox(Post $data): string
    {
        return $data->id
            ? '<input type="checkbox" class="form-check-input m-0 p-0 postCheck" value="'.$data->id.'">'
            : '';
    }

    protected function plImage(Post $data): string
    {
        if ($data->post_type === 'rss') {
            $src = $data->rss_image ?: url('assets/images/nopic.png');
        } else {
            $src = $data->image_big
                ? url('assets/images/post/'.$data->image_big)
                : url('assets/images/nopic.png');
        }

        return '<img src="'.$src.'" alt="">';
    }

    protected function plTitle(Post $data): string
    {
        $text = mb_strlen($data->title) > 70 ? mb_substr($data->title, 0, 70).'…' : $data->title;

        return '<span class="pl-title-cell" title="'.e($data->title).'">'.e($text).'</span>';
    }

    protected function plCategory(Post $data): string
    {
        return $data->category_id
            ? '<span class="pl-badge pl-badge--cat">'.e($data->category->title).'</span>'
            : '—';
    }

    protected function plLanguage(Post $data): string
    {
        return $data->language_id
            ? '<span class="pl-badge pl-badge--lang">'.e($data->language->language).'</span>'
            : '—';
    }

    protected function plType(Post $data): string
    {
        return $data->post_type
            ? '<span class="pl-badge pl-badge--type">'.e($data->post_type).'</span>'
            : '—';
    }

    protected function plStatus(Post $data): string
    {
        if ($data->is_pending != 0) {
            return '<span class="pl-badge pl-badge--pending">পেন্ডিং</span>';
        }

        return '<span class="pl-badge pl-badge--ok">অনুমোদিত</span>';
    }

    protected function plAuthor(Post $data): string
    {
        if ($data->admin_id == 0) {
            $name = $data->user_id != 0 ? ($data->user->name ?? 'ব্যবহারকারী মুছে ফেলা') : '—';
        } else {
            $name = $data->admin->name ?? '—';
        }

        return '<span class="pl-author">'.e($name).'</span>';
    }

    protected function plViews(Post $data): string
    {
        return '<span class="pl-views">'.number_format((int) $data->views_count).'</span>';
    }

    protected function plAction(Post $data): string
    {
        $slider = $data->is_slider == 0
            ? '<a href="'.route('post.sliderChange', $data->id).'"><i class="fa fa-plus"></i> স্লাইডারে যোগ</a>'
            : '<a href="'.route('post.sliderChange', $data->id).'"><i class="fa fa-minus"></i> স্লাইডার থেকে সরান</a>';
        $is_trending = $data->is_trending == 0
            ? '<a href="'.route('post.trendingChange', $data->id).'"><i class="fa fa-plus"></i> ব্রেকিংয়ে যোগ</a>'
            : '<a href="'.route('post.trendingChange', $data->id).'"><i class="fa fa-minus"></i> ব্রেকিং থেকে সরান</a>';
        $is_approve = $data->is_pending == 0
            ? '<a href="'.route('post.pendingChange', $data->id).'"><i class="fa fa-file"></i> পেন্ডিং করুন</a>'
            : '<a href="'.route('post.pendingChange', $data->id).'"><i class="fa fa-file"></i> অনুমোদন করুন</a>';
        $is_slider_lefts = $data->is_feature == 0
            ? '<a href="'.route('post.feature', $data->id).'"><i class="fa fa-plus"></i> ফিচারে যোগ</a>'
            : '<a href="'.route('post.feature', $data->id).'"><i class="fa fa-minus"></i> ফিচার থেকে সরান</a>';
        $is_slider_rights = $data->slider_right == 0
            ? '<a href="'.route('post.sliderright', $data->id).'"><i class="fa fa-plus"></i> স্লাইডার ডানে যোগ</a>'
            : '<a href="'.route('post.sliderright', $data->id).'"><i class="fa fa-minus"></i> স্লাইডার ডান থেকে সরান</a>';
        $details = '<a href="'.post_details_url($data).'" target="_blank"><i class="fa fa-info-circle"></i> সাইটে দেখুন</a>';
        $edit = '<a href="'.route('post.edit', $data->id).'"><i class="fas fa-edit"></i> সম্পাদনা</a>';
        $delete = '<a href="javascript:;" data-href="'.route('post.delete', $data->id).'" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> মুছুন</a>';

        return '<div class="godropdown"><button type="button" class="go-dropdown-toggle">কাজ <i class="fas fa-chevron-down"></i></button><div class="action-list">'.$details.$edit.$slider.$is_trending.$is_slider_lefts.$is_slider_rights.$is_approve.$delete.'</div></div>';
    }
}
