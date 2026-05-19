<?php

namespace App\Http\Controllers\API;

use App\Models\Roles;
use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    function registerValidator(array $data)
    {
        return Validator::make($data,[
            'name'=> ['string','required',Rule::unique('users','name')],
            'email'=>['email','required',Rule::unique('users','email')],
            'password'=>['string','required','min:6'],
        ]);
    }

    function loginValidator(array $data)
    {
        return Validator::make($data,[
            'name'=> ['string','required'],
            'password'=>['string','required']
        ]);
    }

    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login','register']]);
    }

    public function register(Request $request)
{
    $validator = $this->registerValidator($request->all());

    if($validator->fails()){
        return response()->json([
            'error'=>$validator->errors()
        ], 400);
    }

    // cari role user
    $roleUser = Roles::where('name', 'user')->first();

    if(!$roleUser){
        return response()->json([
            'status' => false,
            'message' => 'Default role user not found'
        ], 500);
    }

    $user = new Users();

    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);

    // otomatis assign role user
    $user->id_role = $roleUser->id;

    $user->save();

    $token = auth()->login($user);

    return response()->json([
        'status' => true,
        'message' => 'Success',
        'data' => [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $roleUser->name
            ],
            'access_token' => $token,
            'token_type' => 'bearer'
        ]
    ]);
}
    public function login(Request $request)
    {
        $validator = $this->loginValidator($request->all());
        if($validator->fails()){
            return response()->json(['error'=>$validator->errors()],400);
        }

        $credentials = $request->only(['name', 'password']);

        if (! $token = auth()->attempt($credentials)) {
            return response()->json([
                'status'=>false,
                'error'=>'Credential Not Match'
            ], 401);
        }

        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json(
            auth()->user()->load('role')
        );
    }
    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'status'=> true,
            'message'=>'Success',
            'data'=>[
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth()->factory()->getTTL() * 60
            ]
        ]);
    }
}