<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{

    public function index()
    {
        $modules= Module::all();

       return response()->json([$modules], 200);

    }

  
    public function activate(){
        $user = Auth::user();

        $userModule = $user->userModule()->where('module_id', $module->id)->first();

        if ($userModule) {
        $userModule->active = !$userModule->active;
        $userModule->save();
    } else {
        
        $user->userModule()->attach($module->id, ['active' => true]);
    }

     return response()->json(['message' => 'Module activated']);

    }


    public function desactivate(){

}
}


   

