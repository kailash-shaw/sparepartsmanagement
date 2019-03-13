<?php

namespace App\Http\Controllers;

use App\Category;
use App\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{

    public function subCategory(Request $request)
    {
        if ($request->isMethod('get')) {
            $category=$this->categoryList();

            $url='admin/sub-category/create';
            return view('admin.sub-category.sub-category', compact('url','category'));
        } else {
            $request->validate([
                'category_id' => ['required'],
                'sub_category_name' => ['required'],
            ]);

            $data=[
                'category_id' => decrypt($request->input('category_id')),
                'sub_category_name' => $request->input('sub_category_name'),
                'description' => htmlentities($request->input('description')),
                'status' => $request->has('status') ? '1' : '0'
            ];
            SubCategory::create($data);
            $request->session()->flash('alert-type', 'alert-info');
            $request->session()->flash('msg', 'Data saved success.');
            return redirect('admin/sub-category/list');
        }

    }

    public function subCategoryList(Request $request)
    {
        if ($request->isMethod('get')) {
            $sub_cat=SubCategory::with('available_category')->where('status','!=','2')->orderBy('id','desc')->get()->toArray();
//            $category=SubCategory::with(['category'=> function ($query) {
//                $query->where('status', '!=', '2');
//            }])->get();



            $sub_cat = array_map(function ($htmldecode) {
                $htmldecode['description'] = html_entity_decode($htmldecode['description']);
                $htmldecode['id']=encrypt($htmldecode['id']);
                return $htmldecode;
            }, $sub_cat);
            return view('admin.sub-category.list', compact('sub_cat'));
        } else {
            $id=$request->input('id');
            SubCategory::where('id',decrypt($id))->update([
                'status' => '2',
            ]);
            return response()->json([
                'status'=>1,
                'msg'=> 'Data deleted success.'
            ]);
       }

    }

    public function subCategoryEdit(Request $request,$id)
    {


        $edit_id=decrypt($id);
        if ($request->isMethod('get')) {
            $data=SubCategory::where('id',$edit_id)->first();
            $category=$this->categoryList();
            $data->category_id=encrypt($data->category_id);

            $data->description=html_entity_decode($data->description);
            $url='admin/sub-category/edit/'.$id;
            return view('admin.sub-category.sub-category',compact('data','url','category'));
        }else{
            $data=[
                'category_id' => decrypt($request->input('category_id')),
                'sub_category_name' =>  $request->input('sub_category_name'),
                'description' => htmlentities($request->input('description')),
                'status' => $request->has('status') ? '1' : '0'
            ];
            SubCategory::where('id',$edit_id)->update($data);
            $request->session()->flash('alert-type', 'alert-info');
            $request->session()->flash('msg', 'Data update success.');
            return redirect('admin/sub-category/list');
        }

    }

    public function categoryList(){
        $category=Category::where('status', '1')->orderBy('category_name','asc')->get()->toArray();

        $category = array_map(function ($id) {
            $id['id'] = encrypt($id['id']);
            return $id;

        }, $category);

        return $category;
    }
}
