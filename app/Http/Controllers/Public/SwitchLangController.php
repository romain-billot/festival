<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SwitchLangController extends Controller
{
    public function __invoke($lang)
    {
        if (in_array($lang, config('app.available_locales')) && $lang !== App::currentLocale()) {
            Session::put('locale', $lang);
        }

        return redirect()->back();
    }
}
