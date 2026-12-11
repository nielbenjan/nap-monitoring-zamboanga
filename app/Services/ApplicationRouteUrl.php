<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use RuntimeException;

class ApplicationRouteUrl
{
    /**
     * @param  array<string, mixed>  $parameters
     */
    public function to(Request $request, string $routeName, array $parameters = []): string
    {
        if (! Route::has($routeName)) {
            throw new RuntimeException("The [{$routeName}] route is not registered.");
        }

        // Path only, e.g. /admin/login?session=expired
        $relative = route($routeName, $parameters, false);

        // Remove the base path if Laravel already included it, so it's never doubled
        $base = rtrim($request->getBaseUrl(), '/');
        if ($base !== '' && str_starts_with($relative, $base.'/')) {
            $relative = substr($relative, strlen($base));
        }

        // Return a full absolute URL: root already contains the subfolder
        return $request->root().$relative;
    }
}
