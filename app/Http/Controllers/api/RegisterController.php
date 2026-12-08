<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Models\Profile;
use App\Http\Models\User;
use App\services\RegisterService;
use App\Http\Requests\RegisterRequest;


class RegisterController extends Controller{
    
    public function __construct(protected RegisterService $registerService) {}

    public function register(RegisterRequest $request) {

        $validated = $request->validated();

    }
}
