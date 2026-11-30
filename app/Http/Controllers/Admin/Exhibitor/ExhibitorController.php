<?php

namespace App\Http\Controllers\Admin\Exhibitor;

use App\Http\Controllers\Controller;
use App\Models\Exhibitor;
use App\Models\ExhibitorCategory;
use App\Modules\ExhibitorManagement\UseCases\GetExhibitorDetailsUseCase;
use App\Modules\Shared\Services\AddressOptions;
use Inertia\Inertia;
use Inertia\Response;

class ExhibitorController extends Controller
{
    public function index(): Response
    {
        $filters = request()->only('search', 'type');
        $applicationType = $filters['type'] ?? 'all';

        $query = Exhibitor::query()
            ->select(['id', 'firstname', 'lastname', 'email', 'other_category', 'created_at'])
            ->with(['exhibitorCategories:id,name'])
            ->filter($filters);

        // Charge et filtre les applications selon le type
        if ($applicationType === 'spot') {
            $query->with(['applications' => fn ($query) => $query->select('id', 'exhibitor_id', 'type')->where('type', 'spot')])
                ->withCount(['applications' => fn ($query) => $query->where('type', 'spot')])
                ->has('applications', '>=', 1, 'and', function ($query) {
                    $query->where('type', 'spot');
                });
        } elseif ($applicationType === 'workshop') {
            $query->with(['applications' => fn ($query) => $query->select('id', 'exhibitor_id', 'type')->where('type', 'workshop')])
                ->withCount(['applications' => fn ($query) => $query->where('type', 'workshop')])
                ->has('applications', '>=', 1, 'and', function ($query) {
                    $query->where('type', 'workshop');
                });
        } elseif ($applicationType === 'performer') {
            $query->with(['applications' => fn ($query) => $query->select('id', 'exhibitor_id', 'type')->where('type', 'performer')])
                ->withCount(['applications' => fn ($query) => $query->where('type', 'performer')])
                ->has('applications', '>=', 1, 'and', function ($query) {
                    $query->where('type', 'performer');
                });
        } else {
            $query->with(['applications:id,exhibitor_id,type'])
                ->withCount('applications');
        }

        $sortField = request('sort', 'created_at');
        $sortOrder = request('order', 'desc');

        if ($sortField === 'name') {
            $query->orderByRaw("CONCAT(firstname, ' ', lastname) $sortOrder");
        } elseif ($sortField === 'applications_count') {
            $query->orderBy('applications_count', $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $exhibitors = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/Exhibitor/List', [
            'exhibitors' => $exhibitors,
            'searchTerm' => request('search'),
            'applicationType' => $applicationType,
            'sortField' => $sortField,
            'sortOrder' => $sortOrder,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(
        Exhibitor $exhibitor,
        GetExhibitorDetailsUseCase $getExhibitorDetails
    ): Response {
        $exhibitorData = $getExhibitorDetails($exhibitor);

        return Inertia::render('Admin/Exhibitor/Show', [
            'exhibitor' => $exhibitorData,
            'categories' => ExhibitorCategory::query()->select(['id', 'name'])->orderBy('name')->get(),
            'countries' => AddressOptions::countries(),
            'provinces' => AddressOptions::provinces(),
            'states' => AddressOptions::states(),
        ]);
    }
}
