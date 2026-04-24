<?php

namespace App\Http\Controllers\Api\Management\Admin;

use App\Models\TemplatePage;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $existtemplate = Template::where(array('id'=>$request->template_id))->first();
        if(is_null($existtemplate)){
            return array('state'=>'noproject');
        }else{
            if(!is_null($request->name)){//when not exist name-> add 
                if($request->type == 2){//edit setting(name,title,seo)
                    $existpage = TemplatePage::where(array('template_id'=>$request->template_id,'name'=>$request->name))->where('id','!=',$request->page_id)->first();
                    if(is_null($existpage)){
                        $editedPage = TemplatePage::where(
                            array(
                                'template_id'=>$request->template_id,
                                'id'=>$request->page_id))
                        ->update(
                            array(
                                'name'=>$request->name,
                                'title'=>$request->title,
                                'description'=>$request->description,
                            ));
                            return array('state'=>'success');
                    }else{
                        return array('state'=>'existpage');
                    }
                }else{
                    $existpage = TemplatePage::where(array('template_id'=>$request->template_id,'name'=>$request->name))->first();
                    
                    if(is_null($existpage)){//when nothing page
                        $data = array('template_id'=>$request->template_id,'name'=>$request->name);            
                        if($request->type == 1){
                            $duplicateddata = array('gjs'=>$request->gjs,'content'=>$request->content);
                            $data = array_merge($data,$duplicateddata); 
                        }
                        $addedPage = TemplatePage::create($data);
                        return array('state'=>'success','page'=>$addedPage);
                    }else{//when exist page
                        return array('state'=>'existpage');
                    }
                }
            }else{//when page edit(save) page
                if(!is_null($request->gjs)){
                    $editedPage = TemplatePage::where(
                        array(
                            'template_id'=>$request->template_id,
                            'id'=>$request->page_id))
                    ->update(
                        array(
                            'content'=>$request->content,
                            'gjs'=>$request->gjs,
                        ));
                    return array('state'=>'success');
                }
            }
        }
    }

    public function delete(Request $request,$page_id){
        $deleted = TemplatePage::where('id',$page_id)->delete();
        return array('state'=>'success');
    }
}