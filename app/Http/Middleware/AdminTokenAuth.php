<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pure Laravel native Bearer token authentication (zero third-party auth packages).
 */
class AdminTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $header = $request->header('Authorization', '');
        if (! str_starts_with($header, 'Bearer ')) {
            return response()->json(['message' => 'Unauthorized. Missing Bearer token.'], 401);
        }

        $plainToken = trim(substr($header, 7));
        if ($plainToken === '') {
            return response()->json(['message' => 'Unauthorized. Empty token.'], 401);
        }

        $tokenHash = hash('sha256', $plainToken);
        $record = DB::table('admin_tokens')
            ->where('token_hash', $tokenHash)
            ->where('expires_at', '>', now())
            ->first();

        if (! $record) {
            return response()->json(['message' => 'Unauthorized. Token invalid or expired.'], 401);
        }

        $user = User::find($record->user_id);
        if (! $user) {
            return response()->json(['message' => 'Unauthorized. User not found.'], 401);
        }

        DB::table('admin_tokens')->where('id', $record->id)->update(['last_used_at' => now()]);
        $request->attributes->set('admin_user', $user);
        $request->attributes->set('admin_token_hash', $tokenHash);

        return $next($request);
    }
}
