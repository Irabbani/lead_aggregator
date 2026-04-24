<?php

namespace App\Http\Controllers\Api\Management\Company;

use App\Models\Connect;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ConnectController extends Controller
{
    public function index(Request $request)
    {
        $exist = Connect::where(array('user_id'=>$request->user()->id))->where(function($query) use($request){
            $query->where(array('project_id'=>$request->id))
            ->orWhere(array('domain_id'=>$request->domain));
        })->first();
        // return array('name'=>$exist);
        if(is_null($exist)){//add connect if not exist connect that have same
            $added = Connect::create(
                array(
                    'user_id'=>$request->user()->id,
                    'project_id'=>$request->id,
                    'domain_id'=>$request->domain,
                )
            );
            return array('state'=>'success','connect'=>$added);
        }else{
            return array('state'=>'error');
        }
    }

    public function list(Request $request){
        $connects = Connect::where(array('user_id'=>$request->user()->id))->get();
        return $connects;
    }
}