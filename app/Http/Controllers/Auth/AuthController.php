<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        return view('auth.index');
    }

    public function validateField(Request $request)
    {
        $field = $request->input('field');
        $value = $request->input('value');
        $isRegister = $request->boolean('isRegister');

        $rules = [];

        if ($field === 'email') {
            $rules['email'] = ['required', 'string', 'email', 'max:255'];
            if ($isRegister) {
                $rules['email'][] = 'unique:users,email';
            }
        } elseif ($field === 'name') {
            $rules['name'] = ['required', 'string', 'max:255'];
        } elseif ($field === 'password') {
            $rules['password'] = ['required', 'string'];
            if ($isRegister) {
                $rules['password'][] = 'min:8';
            }
        }

        if (empty($rules)) {
            return response()->json(['valid' => true]);
        }

        $validator = Validator::make([$field => $value], $rules);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'message' => $validator->errors()->first($field)
            ]);
        }

        return response()->json(['valid' => true]);
    }
}
