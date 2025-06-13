<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SeedService;
use App\Models\Seed;
use App\Helpers\ApiResponse;
use App\Http\Requests\StoreSeedRequest;
use App\Http\Requests\UpdateSeedRequest;
use Illuminate\Support\Facades\Gate;

class SeedController extends Controller
{
    protected $seedService;

    public function __construct(SeedService $seedService)
    {
        $this->seedService = $seedService;
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Seed::class);
        
        $seedsPaginator = $this->seedService->getAllSeeds($request);

        $transformedData = $seedsPaginator->getCollection()->map(function ($seed) {
            return $this->formatSeed($seed);
        });

        return ApiResponse::success('Seeds retrieved successfully.', [
            'data' => $transformedData,
            'pagination' => [
                'total' => $seedsPaginator->total(),
                'per_page' => $seedsPaginator->perPage(),
                'current_page' => $seedsPaginator->currentPage(),
                'last_page' => $seedsPaginator->lastPage(),
            ]
        ]);
    }

    public function store(StoreSeedRequest $request)
    {
        $seed = $this->seedService->createSeed($request->validated());
        return ApiResponse::created($this->formatSeed($seed), 'Seed created successfully.');
    }

    public function show(Seed $seed)
    {
        Gate::authorize('view', $seed);
        return ApiResponse::success('Seed retrieved successfully.', $this->formatSeed($seed));
    }

    public function update(UpdateSeedRequest $request, Seed $seed)
    {
        $updatedSeed = $this->seedService->updateSeed($seed, $request->validated());
        return ApiResponse::success('Seed updated successfully.', $this->formatSeed($updatedSeed));
    }

    public function destroy(Seed $seed)
    {
        Gate::authorize('delete', $seed);
        $this->seedService->deleteSeed($seed);
        return ApiResponse::success('Seed deleted successfully.');
    }

    private function formatSeed(Seed $seed): array
    {
        return [
            'id' => $seed->id,
            'name' => $seed->name,
            'brand' => $seed->brand,
            'variety' => $seed->variety,
            'stock' => (float) $seed->stock,
            'unit' => $seed->unit->symbol,
            'price' => (float) $seed->price,
            'created_at' => $seed->created_at,
        ];
    }
}