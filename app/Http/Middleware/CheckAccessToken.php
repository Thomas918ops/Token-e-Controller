<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckAccessToken
{
   public function handle(Request $request, Closure $next, $ability = null){
        $tokenPlain = $request->bearerToken();
        if (!$tokenPlain) return response()->json(['message'=>'Não autenticado'], 401);

        $token = DB::table('personal_access_tokens')->where('token', hash('sha256', $tokenPlain))->first();
        if (!$token) return response()->json(['message'=>'Não autenticado'], 401);

        if ($token->expires_at && Carbon::parse($token->expires_at)->isPast()) {
           DB::table('personal_access_tokens')->where('id', $token->id)->delete();
           return response()->json(['message'=>'Não autenticado'], 401);

        }

        $abilities = json_decode($token->abilities ?: '[]', true);
        if ($ability && !in_array($ability, $abilities) && !in_array('*', $abilities)) {
            return null;
        }
        $request->attributes->set('access_token', $token);  
        return $next($request);
    }
}
