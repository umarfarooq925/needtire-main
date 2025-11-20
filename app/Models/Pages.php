<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Pages extends Model
{
    use HasFactory,SoftDeletes;


    public function getPagesList()
    {
        return Pages::orderby('id','desc')->get();
    }

    public function storeCustomPage($object)
    {
        return DB::transaction(function() use ($object){

            $page                   = new Pages;

            $page->title            = $object['title'];
            $page->slug             = Str::slug($object['title']);
            $page->status           = '1';
            $page->thumbnail           = $object['path'];

            $page->body           = $object['page_body'];

            if(isset($object['meta_description']))
                {
                    $page->meta_description             = $object['meta_description'];

                }
            if($object['meta_tags'] != null)
            {
                $arr = $object['meta_tags'];
                $page->meta_tags = implode(",",$arr);
            }

            $page->save();

            return with($page);
        });
    }


    public function updateCustomPage($object)
    {
        return DB::transaction(function() use ($object){

            $page                   = Pages::find($object['page_id']);

            if(isset($page->id))
            {
                $page->title            = $object['title'];
                $page->slug             = $object['slug'];
                $page->status           = '1';
                $page->body             = $object['page_body'];

                $page->thumbnail           = $object['path'];


                if(isset($object['meta_description']))
                {
                    $page->meta_description             = $object['meta_description'];

                }

                if($object['meta_tags'] != null)
                {
                    $arr = $object['meta_tags'];
                    $page->meta_tags = implode(",",$arr);
                }

                $page->update();

                return with($page);

            }

        });
    }


}
