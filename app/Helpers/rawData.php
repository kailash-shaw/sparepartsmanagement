<?php
if (! function_exists('clientLeftMenu')) {
    function clientLeftMenu()
    {

        $menu=\DB::table('categories')->select('id','category_name')->get()->pluck('id','category_name')->toArray();
        $data=array_map('encrypt',$menu);
        return $data;
    }
}
