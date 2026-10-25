<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use Datatables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;

class AdministerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function datatables(){
        $datas = Admin::orderBy('id','desc')->get();
        return Datatables::of($datas)
                            ->addColumn('action', function(Admin $data) {
                                $loginAs = '';
                                if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->IsSuper() && (int) $data->id !== 1) {
                                    $loginAs = '<a href="'.route('admin.impersonate.admin', $data->id).'" class="login-as" title="এই এডমিন হিসেবে লগইন"><i class="fas fa-sign-in-alt"></i> লগইন</a> ';
                                }

                                if ($data->id != 1) {
                                    $delete = '<a href="javascript:;" data-href="'.route('admin.administator.delete', $data->id).'" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> মুছুন</a>';
                                } else {
                                    $delete = '';
                                }

                                return '<div class="action-list">'.$loginAs.'<a data-href="'.route('admin.administator.edit', $data->id).'" class="edit" data-toggle="modal" data-target="#modal1"><i class="fas fa-edit"></i> সম্পাদনা</a>'.$delete.'</div>';
                            })
                            ->editColumn('role_id',function(Admin $data){
                                return $role = $data->role_id ? $data->role->name:'';
                            })
                            ->rawColumns(['action','role_id'])
                            ->toJson();
    }
    public function index(){
        return view('admin.administrator.index');
    }

    public function create(){
        $roles = Role::orderBy('id','desc')->get();
        return view('admin.administrator.create',compact('roles'));
    }

    public function store(Request $request){
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'required|string|max:50',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:6',
        ];
        $validator = Validator::make($request->all(),$rules);
        if($validator->fails()){
            return response()->json(['errors'=>$validator->getMessageBag()->toArray()]);
        }
        $data  = new Admin();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->role_id = $request->role_id;
        $data->password = bcrypt($request->password);
        $data->verify = 1;
        $data->token = null;
        $data->save();
        $msg = 'Admin created successfully.';
        return response()->json($msg);
    }

    public function edit($id){
        $data = Admin::find($id);
        $roles = Role::orderBy('id','desc')->get();
        return view('admin.administrator.edit',compact('data','roles'));
    }
    public function update(Request $request,$id){
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,'.$id,
            'phone' => 'required|string|max:50',
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ];
        $validator = Validator::make($request->all(),$rules);
        if($validator->fails()){
            return response()->json(['errors'=>$validator->getMessageBag()->toArray()]);
        }
        $data  = Admin::findOrFail($id);
        $input = $request->only(['name', 'email', 'phone', 'role_id']);
        if($request->filled('password')){
            $input['password'] = bcrypt($request->password);
        }
        if($request->hasFile('photo')){
            $file = $request->file('photo');
            $name = time().$file->getClientOriginalName();
            $file->move('assets/images/admin/',$name);
            @unlink('assets/images/admin/'.$data->photo);
            $input['photo'] = $name;
        }
        if ($request->email !== $data->email) {
            $input['verify'] = 1;
            $input['token'] = null;
        }
        $data->update($input);
        $msg = 'Admin updated successfully.';
        return response()->json($msg);
    }
    public function delete($id){
        if ((int) $id === 1) {
            return response()->json(['errors' => ['Super admin cannot be deleted.']], 422);
        }
        $data  = Admin::findOrFail($id);
        if($data->photo != null){
            @unlink('assets/images/admin/'.$data->photo);
        }
        $data->delete();
        $msg = 'Admin deleted successfully.';
        return response()->json($msg);
    }
}
