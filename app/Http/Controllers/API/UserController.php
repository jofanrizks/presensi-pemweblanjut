<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    function updateValidator(array $data)
    {
        return Validator::make($data,[
            'id'=>['uuid','required','exists:users,id'],
            'name'=>[
                'string',
                'required',
                Rule::unique('users','name')->ignore($data['id'] ?? null)
            ],
            'email'=>[
                'email',
                'required',
                Rule::unique('users','email')->ignore($data['id'] ?? null)
            ],
            'id_role'=>['required','exists:roles,id']
        ]);
    }

    function deleteValidator(array $data)
    {
        return Validator::make($data,[
            'id'=>['uuid','required','exists:users,id'],
        ]);
    }


    public function index(Request $request)
    {
        $per_page = $request->filled('per_page')
            ? $request->input('per_page')
            : 10;

        $data = Users::select(
                    'users.id',
                    'users.name',
                    'users.email',
                    'roles.name as roles_name'
                )
                ->leftJoin('roles','users.id_role','=','roles.id')
                ->orderBy('users.name','asc')
                ->paginate($per_page);

        return new JsonResponse([
            "status" => true,
            "message" => 'Success',
            "data" => $data
        ]);
    }

 
    public function show(Request $request)
    {
        $id = $request->query('id');

        $data = Users::select(
                    'users.*',
                    'roles.name as roles_name'
                )
                ->leftJoin('roles','users.id_role','=','roles.id')
                ->where('users.id',$id)
                ->first();

        if($data){
            return new JsonResponse([
                'status'=>true,
                'message'=>'Success',
                'data'=>[
                    "id"=>$data->id,
                    "name"=>$data->name,
                    "email"=>$data->email,
                    'role'=>[
                        "id_role"=>$data->id_role,
                        "roles_name"=>$data->roles_name
                    ]
                ]
            ]);
        }

        return new JsonResponse([
            'status'=>false,
            'message'=>'Data Not Exist',
            'data'=>null
        ]);
    }


    public function update(Request $request)
    {
        $validator = $this->updateValidator($request->all());

        if($validator->fails()){
            return new JsonResponse([
                'error' => $validator->errors()
            ],422);
        }

        $user = Users::find($request->input('id'));

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->id_role = $request->input('id_role');

        $user->save();

        return new JsonResponse([
            'status'=>true,
            'message'=>'Success',
            'data'=>[
                'id'=>$user->id,
                'name'=>$user->name,
                'email'=>$user->email,
                'role'=>[
                    'id_role'=>$user->role->id ?? null,
                    'name_role'=>$user->role->name ?? null
                ]
            ]
        ]);
    }

    /**
     * Delete user
     */
    public function destroy(Request $request)
    {
        $validator = $this->deleteValidator($request->query());

        if($validator->fails()){
            return new JsonResponse([
                'error' => $validator->errors()
            ],422);
        }

        $user = Users::find($request->query('id'));

        $user->delete();

        return new JsonResponse([
            'status'=>true,
            'message'=>'Success',
            'data'=>null
        ]);
    }
}