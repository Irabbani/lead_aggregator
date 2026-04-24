<?php

namespace App\Http\Controllers\Api\Management\Company;

use App\Models\ProjectPage;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $existproject = Project::where(array('id'=>$request->project_id,'user_id'=>$request->user()->id))->first();
        if(is_null($existproject)){
            return array('state'=>'noproject');
        }else{
            if(!is_null($request->name)){//when not exist name
                if($request->type == 2){//edit setting(name,title,seo)
                    $existpage = ProjectPage::where(array('project_id'=>$request->project_id,'name'=>$request->name))->where('id','!=',$request->page_id)->first();
                    if(is_null($existpage)){
                        $editedPage = ProjectPage::where(
                            array(
                                'project_id'=>$request->project_id,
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
                    $existpage = ProjectPage::where(array('project_id'=>$request->project_id,'name'=>$request->name))->first();
                    if(is_null($existpage)){//when nothing page
                        $data = array('project_id'=>$request->project_id,'name'=>$request->name);                    
                        if($request->type == 1){
                            $duplicateddata = array('gjs'=>$request->gjs,'content'=>$request->content);
                            $data = array_merge($data,$duplicateddata); 
                        }
                        $addedPage = ProjectPage::create($data);
                        return array('state'=>'success','page'=>$addedPage);
                    }else{//when exist page
                        return array('state'=>'existpage');
                    }
                }
            }else{//when page edit(save) page
                if(!is_null($request->gjs)){
                    if($request->preview_image){
                        $editedProject = Project::where(array('id'=>$request->project_id))->update(array('preview_image'=>$request->preview_image));
                    }
                    $editedPage = ProjectPage::where(
                        array(
                            'project_id'=>$request->project_id,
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
        $deleted = ProjectPage::where('id',$page_id)->delete();
        return array('state'=>'success');
    }
}