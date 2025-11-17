<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    { 
       $currentPage = $request->get('current_page') ?? 1;
       #dd($currentPage = $request->get('current_page'));
        $registerPerPage = 4;

        $skip = ($currentPage - 1) * $registerPerPage;


        $users = User::skip($skip)->take($registerPerPage)->orderByDesc('id')->get();
        return response()->json($users->toResourceCollection(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        try{
            $user = new User();
            $user->fill($data);
            $user->password = Hash::make(123);
            #dd($user);

            $user->save();
            return response()->json($user->toResource(), 201);
        } catch(\Exception $e){
            return response()->json([
                'message' => 'Falha ao inserir Usuário!'
            ], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            $user = User::findOrFail($id);
            #dd($user);
            return response()->json($user->toResource(), 200);
        } catch(\Exception $e){
            return response()->json([
                'message' => 'Falha ao localizar Usuário!'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $data = $request->validated();

        try{
            $user = User::findOrFail($id);
            $user->update($data);
            #dd($data);
            return response()->json($user, 201);
        } catch(\Exception $e){
            return response()->json([
                'message' => 'Falha ao alterar Usuário!'
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       try{
            $removed = User::destroy($id);
            if(!$removed){
                throw new Exception();
            }
            return response()->json(null, 204);
        } catch(\Exception $e){
            return response()->json([
                'message' => 'Falha ao remover Usuário!'
            ], 400);
        }
    }
}
