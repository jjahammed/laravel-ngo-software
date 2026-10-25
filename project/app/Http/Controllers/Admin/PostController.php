<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\FormatsPostListForDatatable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostTrafficStat;
use App\Jobs\SendPostApprovedNotification;
use App\Services\PostTrafficService;
use App\Services\SocialMedia\SocialMediaPostingService;
use App\Models\Category;
use App\Models\Language;
use App\Models\View;
use Carbon\Carbon;
use Datatables;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    use FormatsPostListForDatatable;

    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function datatables(Request $request){

        $input = $request->all();
        $user = Auth::guard('admin')->user()->role;
        $default_language = Language::where('is_default',1)->first();
        if($user->name != 'admin' && $user->name != 'moderator'){
            if(isset($input['lang']) || isset($input['category'])){
                if(isset($input['lang'])){
                    $datas = Auth::guard('admin')->user()->filterByLanguage($input['lang']); //filterByLanguage in Admin Model
                }
                if(isset($input['category'])){
                    $datas = Auth::guard('admin')->user()->filterByCategory($input['category']);  //filterByCategory in Admin Model
                }
            }else{
                $datas = Auth::guard('admin')->user()->posts()
                ->where('status','=','true')
                ->where('schedule_post','=',0)
                ->where('schedule_post_date','=',NULL)
                ->orderBy('id','desc')
                ->get();
            }
        }
        else{
            if(isset($input['lang']) || isset($input['category'])){
                if(isset($input['lang'])){
                    $datas = Post::where('status','=','true')
                                    ->where('language_id',$input['lang'])
                                    ->where('schedule_post','=',0)
                                    ->where('schedule_post_date','=',NULL)
                                    ->orderBy('id','desc')
                                    ->get();
                }
                if(isset($input['category'])){
                    $datas = Post::where('status','=','true')
                                    ->where('category_id',$input['category'])
                                    ->where('schedule_post','=',0)
                                    ->where('schedule_post_date','=',NULL)
                                    ->orderBy('id','desc')
                                    ->get();
                }
            }else{
                $datas = Post::where('status','=','true')
                        ->where('schedule_post','=',0)
                        ->where('schedule_post_date','=',NULL)
                        ->orderBy('id','desc')
                        ->get();
            }
        }
        $trafficMap = PostTrafficService::summaryForPosts($datas->pluck('id')->all());

        return Datatables::of($datas)
                            ->addColumn('action', fn (Post $data) => $this->plAction($data))
                            ->addColumn('traffic_sources', function (Post $data) use ($trafficMap) {
                                $stats = collect($trafficMap[$data->id] ?? []);

                                return PostTrafficService::renderListCell((int) $data->id, (string) $data->title, $stats, (int) $data->views_count);
                            })
                            ->addColumn('checkbox', fn (Post $data) => $this->plCheckbox($data))
                            ->editColumn('title', fn (Post $data) => $this->plTitle($data))
                            ->editColumn('category_id', fn (Post $data) => $this->plCategory($data))
                            ->editColumn('language_id', fn (Post $data) => $this->plLanguage($data))
                            ->addColumn('is_approve', fn (Post $data) => $this->plStatus($data))
                            ->editColumn('post_type', fn (Post $data) => $this->plType($data))
                            ->editColumn('image_big', fn (Post $data) => $this->plImage($data))
                            ->editColumn('created_at', fn (Post $data) => $data->createdAt())
                            ->editColumn('admin_id', fn (Post $data) => $this->plAuthor($data))
                            ->editColumn('views_count', fn (Post $data) => $this->plViews($data))
                            ->rawColumns(['checkbox','image_big','title','category_id','language_id','action','is_approve','post_type','created_at','admin_id','traffic_sources','views_count'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function trafficStats($id)
    {
        $post = Post::findOrFail($id);

        return response()->json(
            PostTrafficService::detailPayload(
                (int) $post->id,
                (string) $post->title,
                (int) $post->views_count
            )
        );
    }
    public function index(Request $request){
        return view('admin.post.index');
    }

    public function categoryFilter($id){
        $datas = Language::find($id)->categories()->where('parent_id',NULL)->get();
        $output = '<option data-href="'.route('post.datatables').'?category=&lang='.$id.'">All</option>';
        foreach($datas as $data){
            $output .= '<option data-href="'.route('post.datatables').'?category='.$data->id.'">'.$data->title.'</option>';
        }
        return $output;
    }

    
public function edit($id)
{
    $data = Post::findOrFail($id);

    $languages = Language::orderBy('id', 'desc')->get();

    $categories = Category::where('language_id', $data->language_id)
        ->whereNull('parent_id')
        ->orderBy('title', 'asc')
        ->get();

    $subcategories = $data->category_id
        ? Category::where('parent_id', $data->category_id)->orderBy('title', 'asc')->get()
        : collect();

    if ($data->post_type == 'article' || $data->post_type == 'rss') {
        return redirect()->route('post.index')->with('error', 'এই পোস্টটি সম্পাদনা করা সম্ভব নয়।');
    } elseif ($data->post_type == 'video') {
        return view('admin.video.edit', compact('data', 'languages', 'categories'));
    } elseif ($data->post_type == 'Sorted List') {
        return view('admin.shortlist.edit', compact('data', 'languages', 'categories'));
    } elseif ($data->post_type == 'Trivia Quiz') {
        return view('admin.quiz.edit', compact('data', 'languages', 'categories'));
    } elseif ($data->post_type == 'Personality Quiz') {
        return view('admin.pquiz.edit', compact('data', 'languages', 'categories'));
    } else {
        return view('admin.audio.edit', compact('data', 'languages', 'categories'));
    }
}


    public function view($id){
        $data = Post::find($id);
        if($data->post_type == 'article'){
            return redirect()->route('post.index')->with('error', 'এই পোস্টটি দেখা সম্ভব নয়।');
        }
    }

    public function sliderChange($id){
        $data = Post::find($id);

        if($data->is_slider == 1){
           $data->is_slider = 0;
        }else{
            $data->is_slider = 1;
        }
        $data->update();
        return back()->with('success','Slider Status Updated successfully!');
    }

    public function sliderBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->is_slider == 0){
               $post->update(['is_slider'=> 1]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }

    public function removesliderBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->is_slider == 1){
               $post->update(['is_slider'=> 0]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }

    public function breakingBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->is_trending == 0){
               $post->update(['is_trending'=> 1]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }

    public function removebreakingBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->is_trending == 1){
               $post->update(['is_trending'=> 0]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }
    public function featureBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->is_feature == 0){
               $post->update(['is_feature'=> 1]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }

    public function removefeatureBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->is_feature == 1){
               $post->update(['is_feature'=> 0]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }

    public function rightBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->slider_right == 0){
               $post->update(['slider_right'=> 1]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }

    public function removerightBulk(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $post = Post::findOrFail($data);
            if($post->slider_right == 1){
               $post->update(['slider_right'=> 0]);
            }
        }
        return back()->with('success','Data Updated successfully!');
    }

    public function trendingChange($id){
        $data = Post::find($id);

        if($data->is_trending == 1){
           $data->is_trending = 0;
        }else{
            $data->is_trending = 1;
        }
        $data->update();
        return back()->with('success','Breaking News Status Updated successfully!');
    }

    public function featureChange($id){
        $data = Post::find($id);

        if($data->is_feature == 1){
           $data->is_feature = 0;
        }else{
            $data->is_feature = 1;
        }
        $data->update();
        return back()->with('success','Data Updated successfully!');
    }

    public function sliderright($id){
        $data = Post::find($id);

        if($data->slider_right == 1){
           $data->slider_right = 0;
        }else{
            $data->slider_right = 1;
        }
        $data->update();
        return back()->with('success','Data Updated successfully!');
    }

    public function pendingChange($id){
        $data = Post::find($id);
        $wasPending = (int) $data->is_pending === 1;

        if($data->is_pending == 1){
           $data->is_pending = 0;
        }else{
            $data->is_pending = 1;
        }
        $data->update();
        $data->refresh();

        if ($wasPending && (int) $data->is_pending === 0) {
            SendPostApprovedNotification::dispatch($data->id)->afterResponse();
        }

        SocialMediaPostingService::dispatchForPost($data);

        return back()->with('success','Pending Status Updated successfully!');
    }

    public function delete($id){
        $data = Post::find($id);
        foreach($data->views as $view){
           $view->delete();
        }
        PostTrafficStat::where('post_id', $data->id)->delete();
        if($data->post_type == 'audio'){
            @unlink('assets/audios/'.$data->audio);
        }
        if($data->post_type == 'video'){
            @unlink('assets/videos/'.$data->video);
        }
        if($data->post_type == 'Trivia Quiz'){
            if($data->tquizs->count()>0){
                foreach ($data->tquizs as $quiz) {
                   if($quiz->answers->count()>0){
                       foreach($quiz->answers as $answer){
                        @unlink('assets/images/quizanswer/'.$answer->answer_photo);
                        $answer->delete();
                       }
                   }
                   @unlink('assets/images/quiz/'.$quiz->question_photo);
                   $quiz->delete();
                }
            }
            if($data->tresults->count()>0){
                foreach($data->tresults as $tresult){
                    @unlink('assets/images/quizresult/'.$tresult->result_photo);
                    $tresult->delete();
                }
            }
        }

        if($data->post_type == 'Personality Quiz'){
            if($data->pquizs->count()>0){
                foreach ($data->pquizs as $quiz) {
                   if($quiz->answers->count()>0){
                       foreach($quiz->answers as $answer){
                        @unlink('assets/images/panswer/'.$answer->answer_photo);
                        $answer->delete();
                       }
                   }
                   @unlink('assets/images/pquiz/'.$quiz->question_photo);
                   $quiz->delete();
                }
            }

            if($data->presults->count()>0){
                foreach($data->presults as $presult){
                    @unlink('assets/images/presult/'.$presult->result_photo);
                    $presult->delete();
                }
            }
        }

        if($data->post_type == 'Sorted List'){
            if($data->sorts->count()>0){
                foreach($data->sorts as $sort){
                    @unlink('assets/images/sort/'.$sort->item_photo);
                    $sort->delete();
                }
            }
        }

        $data->delete();
        $msg = 'Data Successfully Deleted';
        return response()->json($msg);
    }

    public function bulkdelete(Request $request){
        $datas =  explode(',',$request->ids);
        foreach($datas as $data){
            $views = Post::find($data)->views;
            foreach($views as $view){
                $view->delete();
             }
            PostTrafficStat::where('post_id', $data)->delete();
            $post = Post::findOrFail($data);
            if($post->post_type == 'audio'){
                @unlink('assets/audios/'.$data->audio);
            }
            if($post->post_type == 'video'){
                @unlink('assets/videos/'.$data->video);
            }
            if($post->post_type == 'Trivia Quiz'){
                if($post->tquizs->count()>0){
                    foreach ($post->tquizs as $quiz) {
                       if($quiz->answers->count()>0){
                           foreach($quiz->answers as $answer){
                            @unlink('assets/images/quizanswer/'.$answer->answer_photo);
                            $answer->delete();
                           }
                       }
                       @unlink('assets/images/quiz/'.$quiz->question_photo);
                       $quiz->delete();
                    }
                }
                if($post->tresults->count()>0){
                    foreach($post->tresults as $tresult){
                        @unlink('assets/images/quizresult/'.$tresult->result_photo);
                        $tresult->delete();
                    }
                }
            }

            if($post->post_type == 'Personality Quiz'){
                if($post->pquizs->count()>0){
                    foreach ($post->pquizs as $quiz) {
                       if($quiz->answers->count()>0){
                           foreach($quiz->answers as $answer){
                            @unlink('assets/images/panswer/'.$answer->answer_photo);
                            $answer->delete();
                           }
                       }
                       @unlink('assets/images/pquiz/'.$quiz->question_photo);
                       $quiz->delete();
                    }
                }

                if($post->presults->count()>0){
                    foreach($post->presults as $presult){
                        @unlink('assets/images/presult/'.$presult->result_photo);
                        $presult->delete();
                    }
                }
            }

            if($post->post_type == 'Sorted List'){
                if($post->sorts->count()>0){
                    foreach($post->sorts as $sort){
                        @unlink('assets/images/sort/'.$sort->item_photo);
                        $sort->delete();
                    }
                }
            }

            $post->delete();
        }
        return back()->with('success','Data Deleted successfully!');
    }
}
