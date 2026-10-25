<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Datatables;
use App\Models\GeneralSettings;
use App\Services\SocialMedia\SocialMediaPostingService;
use Carbon\Carbon;
use Auth;

class ScheduleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
    public function datatables(){
        $datas = Auth::guard('admin')->user()->posts()
                            ->where('status','=','true')
                            ->where('schedule_post','=',1)
                            ->where('is_pending','=',0)
                            ->orderBy('id','desc')
                            ->get();

        return Datatables::of($datas)
                            ->addColumn('action', function(Post $data) {
                                $slider = $data->is_slider == 0
                                    ? '<a href="'.route('post.sliderChange',$data->id).'"><i class="fa fa-plus"></i> স্লাইডারে যোগ</a>'
                                    : '<a href="'.route('post.sliderChange',$data->id).'"><i class="fa fa-minus"></i> স্লাইডার থেকে সরান</a>';
                                $is_trending = $data->is_trending == 0
                                    ? '<a href="'.route('post.trendingChange',$data->id).'"><i class="fa fa-plus"></i> ব্রেকিংয়ে যোগ</a>'
                                    : '<a href="'.route('post.trendingChange',$data->id).'"><i class="fa fa-minus"></i> ব্রেকিং থেকে সরান</a>';
                                $is_slider_lefts = $data->is_feature == 0
                                    ? '<a href="'.route('post.feature',$data->id).'"><i class="fa fa-plus"></i> ফিচারে যোগ</a>'
                                    : '<a href="'.route('post.feature',$data->id).'"><i class="fa fa-minus"></i> ফিচার থেকে সরান</a>';
                                $is_slider_rights = $data->slider_right == 0
                                    ? '<a href="'.route('post.sliderright',$data->id).'"><i class="fa fa-plus"></i> স্লাইডার ডানে যোগ</a>'
                                    : '<a href="'.route('post.sliderright',$data->id).'"><i class="fa fa-minus"></i> স্লাইডার ডান থেকে সরান</a>';
                                $details = '<a href="'.post_details_url($data).'"><i class="fa fa-info-circle"></i> সাইটে দেখুন</a>';
                                return '<div class="godropdown"><button class="go-dropdown-toggle"> কাজ <i class="fas fa-chevron-down"></i></button><div class="action-list">'.$details.'<a href="'.route('post.edit',$data->id).'"><i class="fas fa-edit"></i> সম্পাদনা</a>'.$slider.$is_trending.$is_slider_lefts.$is_slider_rights.'<a href="javascript:;" data-href="'.route('post.delete',$data->id).'" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> মুছুন</a></div></div>';
                            })
                            ->editColumn('title', function (Post $data) {
                                $text = strlen($data->title) > 70 ? mb_substr($data->title, 0, 70).'…' : $data->title;
                                return '<span class="pl-title-cell" title="'.e($data->title).'">'.e($text).'</span>';
                            })
                            ->editColumn('category_id',function(Post $data){
                                return $data->category_id ? e($data->category->title) : '—';
                            })
                            ->addColumn('checkbox',function(Post $data){
                                return $data->id ? '<input type="checkbox" class="form-check-input m-0 p-0 postCheck" value="'.$data->id.'">' : '';
                            })
                            ->editColumn('image_big',function(Post $data){
                                $image_big = $data->image_big ? url('assets/images/post/'.$data->image_big):url('assets/images/noimage.png');
                                return '<img src="'.$image_big.'" alt="Image">';
                            })
                            ->editColumn('language_id',function(Post $data){
                                return $data->language_id ? '<span class="pl-badge pl-badge--lang">'.e($data->language->language).'</span>' : '—';
                            })
                            ->editColumn('post_type',function(Post $data){
                                return $data->post_type ? '<span class="pl-badge pl-badge--type">'.e($data->post_type).'</span>' : '—';
                            })
                            ->addColumn('schedule_date', function (Post $data) {
                                if (!$data->schedule_post_date) {
                                    return '<span style="color:#94a3b8;">—</span>';
                                }
                                try {
                                    $dt = Carbon::parse($data->schedule_post_date);
                                    return '<span class="pl-badge pl-badge--schedule"><i class="far fa-clock"></i> '.$dt->format('d M Y, h:i A').'</span>';
                                } catch (\Exception $e) {
                                    return e($data->schedule_post_date);
                                }
                            })
                            ->editColumn('admin_id',function(Post $data){
                                return $data->admin_id ? e($data->admin->name) : '—';
                            })
                            ->rawColumns(['image_big','category_id','language_id','post_type','admin_id','checkbox','title','schedule_date','action'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }
    public function index(){
        return view('admin.schedule.index');
    }

    public function postApprove(){
    $posts = Post::where('schedule_post','=',1)
                        ->where('schedule_post_date','!=',NULL)
                        ->where('is_pending','=',0)
                        ->where('status','=','true')
                        ->get();
    $gs = GeneralSettings::find(1);
        if(count($posts)>0){
            foreach($posts as $post){
                $current_time = Carbon::now($gs->time_zone)->format('Y-m-d H:i:s');
                $today = Carbon::parse($current_time);
                $post_time = $post->schedule_post_date;
                if($today->gt($post_time)){
                    $post->schedule_post_date = NULL;
                    $post->schedule_post = 0;
                    $post->update();

                    SocialMediaPostingService::dispatchForPost($post->fresh());
                }
            }
            return redirect()->route('post.index');
        }else{
            return redirect()->route('post.index');
        }

    }
}
