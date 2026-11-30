<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Market;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $markets = Market::published()
            ->latest('start_date')
            ->select([
                'id',
                'name',
                'image',
                'start_date',
                'end_date',
                'registration_deadline',
            ])
            ->paginate(5);

        return Inertia::render('Public/Home', [
                'markets' => $markets,
            ]
        );
    }
}
