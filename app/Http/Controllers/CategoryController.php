<?php

namespace App\Http\Controllers;

use App\Category;
use Illuminate\Http\Request;
use File;
class CategoryController extends Controller
{


    public function index()
    {
        $data=[];
        return view('admin.category.list', compact('data'));
    }

    public function category(Request $request)
    {
        if ($request->isMethod('get')) {
            $url='admin/category/create';
            return view('admin.category.category', compact('url'));
        } else {
            $request->validate([
                'category_name' => ['required'],
            ]);

            /***:- File upload -:***/
            $imgPath          = public_path().'/spare-parts-management/bg-images/';
            $fileName         = null;

            if($request->hasFile('bg_image'))
            {
                $image        = $request->file('bg_image');
                $fileName     = rand().'-'.date('Y-m-d-H-i-s').'-'.$image->getClientOriginalName();
                $image->move($imgPath, $fileName);
            }
            $data=[
                'category_name' => $request->input('category_name'),
                'cat_desc' => htmlentities($request->input('cat_desc')),
                'bg_image' => $fileName,
                'status' => $request->has('status') ? '1' : '0'
            ];
            Category::create($data);
            $request->session()->flash('alert-type', 'alert-info');
            $request->session()->flash('msg', 'Data saved success.');
            return redirect('admin/category/list');
        }

    }

    public function categoryList(Request $request)
    {

        if ($request->isMethod('get')) {
            $data=Category::where('status','!=', '2')->orderBy('id','desc')->get()->toArray();

            $data = array_map(function ($id) {
                $id['id'] = encrypt($id['id']);
                return $id;

            }, $data);
            return view('admin.category.list', compact('data'));
        } else {
            //dd($request->all());
            $id=$request->input('id');
            Category::where('id',decrypt($id))->update([
                'status' => '2',
            ]);
            return response()->json([
                'status'=>1,
                'msg'=> 'Data deleted success.'
            ]);
       }

    }

    public function categoryEdit(Request $request,$id)
    {
        $edit_id=decrypt($id);
        if ($request->isMethod('get')) {
            $data=Category::where('id',$edit_id)->first();

            $data->cat_desc=html_entity_decode($data->cat_desc);
            $url='admin/category/edit/'.$id;
            return view('admin.category.category',compact('data','url'));
        }else{

            $request->validate([
                'category_name' => ['required'],
            ]);



            $update_data=Category::find($edit_id);
            $image       =   $request->file('bg_image');
            $imgPath          = public_path().'/spare-parts-management/bg-images/';
            $fileName         = $update_data->bg_image;

            if($request->hasFile('bg_image'))
            {
                if(!$update_data->bg_image==null){

                    if(File::exists($imgPath.$update_data->bg_image))
                    {
                        unlink($imgPath.$update_data->bg_image);
                    }
                }
                $fileName     =   rand().'-'.date('d-M-Y-H-i-s').'-'.$image->getClientOriginalName();
                $image->move($imgPath, $fileName);

            }

            $data=[
                'category_name' => $request->input('category_name'),
                'cat_desc' => htmlentities($request->input('cat_desc')),
                'bg_image' => $fileName,
                'status' => $request->has('status') ? '1' : '0'
            ];
            //dd($data);
            $update_data->update($data);
            $request->session()->flash('alert-type', 'alert-info');
            $request->session()->flash('msg', 'Data update success.');
            return redirect('admin/category/list');
        }

    }
}
