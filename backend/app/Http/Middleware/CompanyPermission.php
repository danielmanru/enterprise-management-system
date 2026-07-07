<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission): Response
    {
        $user = $request->user();
        $company_id = session('company_id');

        if (! $company_id) {
            abort(403, 'No company selected');
        }

        if (! $user->hasCompanyPermission($permission, $company_id)) {
            abort(403, "You don't have permission for this company");
        }

        return $next($request);
    }
}
