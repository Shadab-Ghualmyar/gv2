<?php
namespace App\Http\Middleware;
use Closure;use Illuminate\Http\Request;use Illuminate\Support\Facades\App;
class SetLocale{public function handle(Request $request,Closure $next){$locale=session('locale','en');if(!in_array($locale,['en','dr','ps']))$locale='en';App::setLocale($locale);return $next($request);}}
