<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // 检查用户是否已认证
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => '未认证用户'
            ], 401);
        }

        // 检查用户是否为管理员
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => '无管理员权限'
            ], 403);
        }

        return $next($request);
    }
}
