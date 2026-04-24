<?php

namespace App\Http\Controllers\Api\Management\Company;

use App\Models\Project;
use App\Models\ProjectPage;
use App\Models\Connect;
use App\Models\Template;
use App\Models\TemplatePage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        //here changable is project
        if($request->isNew == true){//when create project
            if($request->id == 0){//If blank project
                $exist = Project::where(array('name'=>$request->changeable))->first();
                // return array('name'=>$exist);
                if(is_null($exist)){//add project if not exist project that have same name.
                    $added = Project::create(
                        array(
                            'user_id'=>$request->user()->id,
                            'name'=>$request->changeable,
                            'company_id'=>$request->company,
                        )
                    );

                    $project_id = $added->id;
                    $page_id = 0;

                    if($request->template_id == 0){
                        $indexpageadded = ProjectPage::create(
                            array(
                                'project_id'=>$project_id,
                                'name'=>'index',
                            )
                        );
                        $page_id = $indexpageadded->id;
                    }else{//if project use template
                        $template = Template::with(['pages'])->where(array('id'=>$request->template_id))->first();
                        $pages = $template->pages;
                        $newpages = array();
                        foreach($pages as $i => $page){
                           $page  = array_except($page,['id','template_id','created_at','updated_at','deleted_at']);
                           $page  = array_add($page,'project_id',$project_id);
                           $newpages[$i] = ['project_id'=>$project_id,'name'=>$page->name,'gjs'=>$page->gjs,'content'=>$page->content];
                        }
                        ProjectPage::insert($newpages);
                        $addedproject = Project::with(['pages'])->where(array('id'=>$project_id))->first();
                        $page_id = $addedproject->pages[0]->id;
                    }
                    return array('state'=>'success','project_id'=>$project_id,'page_id'=>$page_id);
                }else{
                    return array('state'=>'exist');
                }
            }else{
            }   
        }else{//when modify project
            $exist = Project::where(array('name'=>$request->changeable))->first();
            if(is_null($exist)){
                $editedPage = Project::where(
                    array(
                        'id'=>$request->id,
                        'user_id'=>$request->user()->id,
                    ))->update(
                    array(
                        'name'=>$request->changeable,
                        'company_id'=>$request->company,
                    ));
                return array('state'=>'updated');
            }else{
                return array('state'=>'exist');
            }
        }
    }

    public function pagelist(Request $request,$project_id){
        $pages =  Project::with(['pages'])->where(array('user_id' => $request->user()->id,'id' => $project_id))->first();
        return $pages;
    }

    public function list(Request $request){
        $projects = Project::with(['pages'])->where(array('user_id' => $request->user()->id))->get();
        return $projects;
    }
    
    public function delete(Request $request,$id){
        // $project = Project::with(['pages'])->where(array('user_id'=>$request->user()->id,'id'=>$id));
        ProjectPage::where(array('project_id'=>$id))->delete();
        Connect::where(array('project_id'=>$id))->delete();
        Project::where(array('user_id'=>$request->user()->id,'id'=>$id))->delete();
        return array('success');
    }
}
