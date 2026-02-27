<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Validator;

class AuthController extends Controller
{
    function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:225',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;


        return response()->json([
            'msg' => 'User registered successfully',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'details' => $user,
        ]);

    }

    function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(
                ['msg' => 'Invalid email or password'],
                401
            );
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'msg' => 'User logged in successfully',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'details' => $user,
        ]);
    } 

    function getUser()
    {

        $user = User::get();

        return response()->json([
            'msg' => 'User details retrieved successfully',
            'details' => $user,
        ]);
    }

    function addUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:225',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'msg' => 'User added successfully',
            'details' => $user,
        ]);
    }

    function updateUser(Request $request, $id)
    {

        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)

        ]);
        $user->save();

        return response()->json(['data' => $user, 'msg' => 'User updated successfully']);
    }

    function deleteUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->delete();

        return response()->json(['msg' => 'User deleted successfully']);

    }

    function searchUser($name)
    {
        $user = User::where('name', 'like', "%$name%")->get();

        if ($user->isNotEmpty()) {
            return response()->json(['msg' => 'User search results retrieved successfully', 'data' => $user]);
        } else {
            return response()->json(['msg' => 'No users found with the given name'], 404);
        }

    }
}

