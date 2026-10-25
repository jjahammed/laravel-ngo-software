<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Language;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Brian2694\Toastr\Facades\Toastr;
use Datatables;

class SubCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function datatables(){
        
        $datas = Category::where('parent_id','!=',NULL)->orderBy('id','desc')->get();
        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
                            ->editColumn('parent_id', function(Category $data){
                                $name = $data->parent_id ? e($data->parent->title) : '';
                                return $name ? '<span class="cat-name">'.$name.'</span>' : '';
                            })
                            ->editColumn('title', function (Category $data) {
                                return '<span class="cat-name">'.e($data->title).'</span>';
                            })
                            ->addColumn('action', function(Category $data) {
                                return '<div class="cat-actions">'
                                    .'<a data-href="'.route('subcategories.edit',$data->id).'" class="cat-action cat-action--edit edit" data-toggle="modal" data-target="#modal1"><i class="fas fa-edit"></i> সম্পাদনা</a>'
                                    .'<a href="javascript:;" data-href="'.route('subcategories.delete',$data->id).'" data-toggle="modal" data-target="#confirm-delete" class="cat-action cat-action--delete delete"><i class="fas fa-trash-alt"></i> মুছুন</a>'
                                    .'</div>';
                            })
                            ->editColumn('show_on_menu',function(Category $data){
                                return $data->show_on_menu == 1
                                    ? '<span class="cat-badge cat-badge--yes">চালু</span>'
                                    : '<span class="cat-badge cat-badge--no">বন্ধ</span>';
                            })
                            ->rawColumns(['parent_id','title','action','show_on_menu'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function index(){
        return view('admin.subcategory.index');
    }

    public function create(){
        $default_language = Language::where('is_default',1)->first();
        $categories = Category::where('parent_id','=',NULL)->where('language_id',$default_language->id)->get();
        $datas = Language::orderBy('id','desc')->get();
        return view('admin.subcategory.create',compact('categories','datas'));
    }

    public function store(Request $request){

         //validation area
        $rules =[
            'language_id'=>'required',
            'title' => 'required|unique:categories',
            'parent_id' => 'required',
        ];
        $validator = Validator::make($request->all(),$rules);

        if($validator->fails()){
            return response()->json(['errors'=> $validator->getMessageBag()->toArray()]);
        }
         //validation area end

        $data  = new Category(); 
        $input = $request->all();
        $input['slug'] = slug_create($request->title);
        $data->fill($input)->save();
        $msg = 'Data Added Successfully';
        return response()->json($msg);
    }

    public function edit($id){
        $data = Category::find($id);
        $default_language = Language::where('is_default',1)->first();
        $categories = Category::where('parent_id','=',NULL)->where('language_id',$default_language->id)->get();
        $languages = Language::orderBy('id','desc')->get();
        return view('admin.subcategory.edit',compact('data','categories','languages'));
    }

    public function languageOnUpdate( $x, $y){
        $datas = Language::find($x)->categories()->where('parent_id','=',NULL)->get();
        $subCategory = Category::find($y)->parent->id;
        $output = '<option value="">Please Select a Category *</option>';
        foreach($datas as $data){
            if($data->id == $subCategory){
                $msg = 'selected';
            }else{
                $msg = '';
            }
            $output .= '<option value="'.$data->id.'" '.$msg.'>'.$data->title.'</option>';
        }
        return $output;
    }

    public function update(Request $request,$id){
         //validation area
         $rules =[
            'title' => 'required|unique:categories,title,'.$id,
            'slug' => 'required|unique:categories,slug,'.$id,
            'parent_id' => 'required',
        ];
        $validator = Validator::make($request->all(),$rules);

        if($validator->fails()){
            return response()->json(['errors'=> $validator->getMessageBag()->toArray()]);
        }
         //validation area end
        
         $data = Category::find($id); 
         $input = $request->all(); 
         if($slg = $request->title){
             $input['slug'] = slug_create($slg);
         }
         $input['slug'] = slug_create($request->slug);

         $data->update($input);     
         $msg = 'Data Updated Successfully';
         return response()->json($msg);

    }

    public function delete($id){
        $data  = Category::findOrFail($id); // delete a record by id
        foreach($data->subcategoryPosts as $post){
            $post->delete();
        }
        $data->delete();
        $msg = 'Data Successfully Deleted';
        return response()->json($msg);
    }
}
