<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Font;
use Datatables;

class FontController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
    public function datatables(){
        $datas = Font::orderBy('id','desc')->get();
        return Datatables::of($datas)
                            ->editColumn('font_family', function (Font $data) {
                                $family = e($data->font_value ?: $data->font_family);
                                $name = e($data->font_family);

                                return '<div class="font-preview">'
                                    .'<span class="font-preview__sample" style="font-family:\''.$family.'\', sans-serif;">'.$name.'</span>'
                                    .'</div>';
                            })
                            ->addColumn('status', function (Font $data) {
                                if ((int) $data->is_default === 1) {
                                    return '<span class="font-status-badge font-status-badge--active"><i class="fas fa-check-circle"></i> ডিফল্ট</span>';
                                }

                                return '<span class="font-status-badge font-status-badge--inactive">সাধারণ</span>';
                            })
                            ->addColumn('action', function (Font $data) {
                                if ((int) $data->is_default === 1) {
                                    return '<div class="action-list"><span class="font-default-label"><i class="fas fa-star"></i> বর্তমানে সক্রিয়</span></div>';
                                }

                                return '<div class="action-list"><a class="font-set-default" href="'.route('admin.fonts.status', $data->id).'"><i class="fas fa-check"></i> ডিফল্ট করুন</a></div>';
                            })
                            ->rawColumns(['font_family', 'status', 'action'])
                            ->toJson();
    }

    public function index(){
        return view('admin.fonts.index');
    }

    public function status($id){
        $font_update =  Font::find($id);
        $font_update->is_default = 1;
        $font_update->update();

        $previous_fonts = Font::where('id','!=',$id)->get();

        foreach ($previous_fonts as $previous_font) {
            $previous_font->is_default = 0;
            $previous_font->update();
        }

        return redirect()->back()->with('success', 'ডিফল্ট ফন্ট সফলভাবে সেট করা হয়েছে।');
   }
}
