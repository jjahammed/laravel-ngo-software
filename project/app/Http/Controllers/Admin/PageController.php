<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Page;
use Datatables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Brian2694\Toastr\Facades\Toastr;

class PageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
    public function datatables(){
        $datas = Page::orderBy('id','desc')->get();
        return Datatables::of($datas)
                            ->editColumn('title', function (Page $data) {
                                return '<span class="pg-name">'.e($data->title).'</span>';
                            })
                            ->editColumn('placement', function (Page $data) {
                                $label = $data->placement === 'footer' ? 'ফুটার' : e($data->placement);
                                return '<span class="pg-badge pg-badge--place">'.$label.'</span>';
                            })
                            ->addColumn('action', function(Page $data) {
                                return '<div class="pg-actions">'
                                    .'<a data-href="'.route('admin.page.edit',$data->id).'" class="pg-action pg-action--edit edit" data-toggle="modal" data-target="#modal1"><i class="fas fa-edit"></i> সম্পাদনা</a>'
                                    .'<a href="javascript:;" data-href="'.route('admin.page.delete',$data->id).'" data-toggle="modal" data-target="#confirm-delete" class="pg-action pg-action--delete delete"><i class="fas fa-trash-alt"></i> মুছুন</a>'
                                    .'</div>';
                            })
                            ->editColumn('language_id',function(Page $data){
                                $name = $data->language_id ? e($data->language->language) : 'N/A';
                                return '<span class="pg-badge pg-badge--lang">'.$name.'</span>';
                            })
                            ->editColumn('status',function(Page $data){
                                return $data->status == 1
                                    ? '<span class="pg-badge pg-badge--yes">চালু</span>'
                                    : '<span class="pg-badge pg-badge--no">বন্ধ</span>';
                            })
                            ->rawColumns(['title','placement','action','language_id','status'])
                            ->toJson();
    }
    public function index(){
        return view('admin.page.index');
    }
    public function create(){
        $languages = Language::orderBy('id','desc')->get();
        return view('admin.page.create',compact('languages'));
    }
    //slug create 
    public function slugCreate(Request $request){
        $data = 1;
        $val =  $request->title;
        $output = slug_create($val); //slug_create() from helper.php
        return $output;
    }

    public function store(Request $request){
        $rules = [
            'language_id' => 'required',
            'title' => 'required',
            'slug' => 'required|unique:pages',
            'description' => 'required',
        ];
        $validator = Validator::make($request->all(),$rules);
        if($validator->fails()){
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }

        $data = new Page();
        $input = $request->all();
        $data->fill($input)->save();

        $msg = 'পেজ সফলভাবে যোগ হয়েছে';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return redirect()->route('admin.page.index')->with('success', $msg);
    }
    public function edit($id){
        $data = Page::find($id);
        $languages = Language::orderBy('id','desc')->get();
        return view('admin.page.edit',compact('data','languages'));
    }
    public function update(Request $request,$id){
        $rules = [
            'language_id' => 'required',
            'title' => 'required',
            'slug' => 'required|unique:pages,slug,'.$id,
            'description' => 'required',
        ];
        $validator = Validator::make($request->all(),$rules);
        if($validator->fails()){
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        
        $data = Page::find($id);
        $input = $request->all();
        $data->update($input);

        $msg = 'পেজ সফলভাবে আপডেট হয়েছে';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($msg);
        }

        return redirect()->route('admin.page.index')->with('success', $msg);
    }
    public function delete($id){
        $data = Page::find($id)->delete();
        $msg = 'Data Deleted Successfully';
        return response()->json($msg);
    }
}
