<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\FormatsPostListForDatatable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Post;
use Datatables;
use Auth;

class SliderController extends Controller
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
                    $datas = Auth::guard('admin')->user()->posts()
                                ->where('is_slider','=',1)
                                ->where('is_pending','=',0)
                                ->where('status','=','true')
                                ->where('language_id',$input['lang'])
                                ->orderBy('id','desc')
                                ->get();
                }
                if(isset($input['category'])){
                    $datas = Auth::guard('admin')->user()->posts()
                                ->where('is_slider','=',1)
                                ->where('is_pending','=',0)
                                ->where('status','=','true')
                                ->where('category_id',$input['category'])
                                ->orderBy('id','desc')
                                ->get();
                }
            }else{
                $datas = Auth::guard('admin')->user()->posts()
                            ->where('is_slider','=',1)
                            ->where('is_pending','=',0)
                            ->where('status','=','true')
                            ->where('language_id',$default_language->id)
                            ->orderBy('id','desc')
                            ->get();
            }
        }else{
            if(isset($input['lang']) || isset($input['category'])){
                if(isset($input['lang'])){
                    $datas = Post::where('is_slider','=',1)
                                ->where('is_pending','=',0)
                                ->where('status','=','true')
                                ->where('language_id',$input['lang'])
                                ->orderBy('id','desc')
                                ->get();
                }
                if(isset($input['category'])){
                    $datas = Post::where('is_slider','=',1)
                                ->where('is_pending','=',0)
                                ->where('status','=','true')
                                ->where('category_id',$input['category'])
                                ->orderBy('id','desc')
                                ->get();
                }
            }else{
                $datas = Post::where('is_slider','=',1)
                ->where('is_pending','=',0)
                ->where('status','=','true')
                ->where('language_id',$default_language->id)
                ->orderBy('id','desc')
                ->get();
            }
        }
        return Datatables::of($datas)
                            ->addColumn('action', fn (Post $data) => $this->plAction($data))
                            ->editColumn('title', fn (Post $data) => $this->plTitle($data))
                            ->editColumn('category_id', fn (Post $data) => $this->plCategory($data))
                            ->addColumn('checkbox', fn (Post $data) => $this->plCheckbox($data))
                            ->editColumn('image_big', fn (Post $data) => $this->plImage($data))
                            ->editColumn('language_id', fn (Post $data) => $this->plLanguage($data))
                            ->editColumn('post_type', fn (Post $data) => $this->plType($data))
                            ->editColumn('admin_id', fn (Post $data) => $this->plAuthor($data))
                            ->editColumn('created_at', fn (Post $data) => $data->createdAt())
                            ->rawColumns(['image_big','title','category_id','language_id','post_type','admin_id','action','checkbox','created_at'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }
    public function index(){
        return view('admin.slider.index');
    }

    public function categoryFilter($id){
        $datas = Language::find($id)->categories()->where('parent_id',NULL)->get();
        $output = '<option data-href="'.route('slider.datatables').'?category=&lang='.$id.'">All</option>';
        foreach($datas as $data){
            $output .= '<option data-href="'.route('slider.datatables').'?category='.$data->id.'">'.$data->title.'</option>';
        }
        return $output;
    }
}
