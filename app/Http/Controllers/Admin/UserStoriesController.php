<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Inertia\Response;

class UserStoriesController extends Controller
{
    public function index(): Response
    {
        $markdownPath = base_path('USER_STORIES.md');
        $markdownContent = File::exists($markdownPath)
            ? File::get($markdownPath)
            : '# User Stories\n\nLe fichier USER_STORIES.md n\'a pas été trouvé.';

        return Inertia::render('Admin/UserStories/Index', [
            'markdownContent' => $markdownContent,
        ]);
    }
}
