<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NurseryService;
use App\Models\Nursery;
use App\Helpers\ApiResponse;
use App\Http\Requests\StoreNurseryRequest;
use App\Http\Requests\UpdateNurseryRequest;
use Illuminate\Support\Facades\Gate;

class NurseryController extends Controller
{
    protected $nurseryService;

    public function __construct(NurseryService $nurseryService)
    {
        $this->nurseryService = $nurseryService;
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Nursery::class);
        $nurseriesPaginator = $this->nurseryService->getAllNurseries($request);
        
        $transformedItems = collect($nurseriesPaginator->items())->map(function ($nursery) {
            return $this->formatNursery($nursery);
        });

        return ApiResponse::cursor($nurseriesPaginator, $transformedItems, 'Nurseries retrieved successfully.');
    }

    public function store(StoreNurseryRequest $request)
    {
        Gate::authorize('create', Nursery::class);
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $nursery = $this->nurseryService->createNursery($data);
        return ApiResponse::created($this->formatNursery($nursery->load('seed.unit')), 'Nursery created successfully.');
    }

    public function show(Nursery $nursery)
    {
        Gate::authorize('view', $nursery);
        return ApiResponse::success('Nursery retrieved successfully.', $this->formatNursery($nursery->load('seed.unit')));
    }

    public function update(UpdateNurseryRequest $request, Nursery $nursery)
    {
        Gate::authorize('update', $nursery);
        $updatedNursery = $this->nurseryService->updateNursery($nursery, $request->validated());
        return ApiResponse::success('Nursery updated successfully.', $this->formatNursery($updatedNursery->load('seed.unit')));
    }

    public function destroy(Nursery $nursery)
    {
        Gate::authorize('delete', $nursery);
        $this->nurseryService->deleteNursery($nursery);
        return ApiResponse::success('Nursery deleted successfully.');
    }

    private function formatNursery(Nursery $nursery): array
    {
        return [
            'id' => $nursery->id,
            'user_id' => $nursery->user_id,
            'sowing_date' => $nursery->sowing_date,
            'quantity_sown' => (float) $nursery->quantity_sown,
            'unit' => $nursery->unit?->symbol,
            'estimated_transplant_date' => $nursery->estimated_transplant_date,
            'status' => $nursery->status,
            'notes' => $nursery->notes,
            'seed' => $nursery->relationLoaded('seed') ? [
                'id' => $nursery->seed->id,
                'name' => $nursery->seed->name,
                'variety' => $nursery->seed->variety,
            ] : null,
            'created_at' => $nursery->created_at,
        ];
    }
}