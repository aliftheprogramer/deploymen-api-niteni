<?php

namespace App\Services;

use App\Repositories\CropRepository;
use App\Models\Field;
use App\Models\Crop;
use App\Models\Nursery;
use App\Models\Seed;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CropService
{
    protected $cropRepository;

    public function __construct(CropRepository $cropRepository)
    {
        $this->cropRepository = $cropRepository;
    }

    /**
     * Mengambil daftar tanaman untuk sebuah lahan.
     */
    public function getCropsForField(Field $field, Request $request): CursorPaginator
    {
        return $this->cropRepository->getForFieldCursorPaginated($field, $request);
    }

    /**
     * Membuat catatan tanaman baru.
     * Menangani logika untuk "pindah tanam" dan "tanam langsung".
     */
    public function createCrop(Field $field, array $data): Crop
    {
        $data['field_id'] = $field->id;

        // Logika untuk "Tanam Langsung":
        // Jika tidak ada nursery_id yang diberikan, buat nursery "virtual".
        if (!isset($data['nursery_id'])) {
            $seed = Seed::findOrFail($data['seed_id']);
            
            $nursery = Nursery::create([
                'user_id' => Auth::id(),
                'seed_id' => $data['seed_id'],
                'sowing_date' => $data['planting_date'],
                'quantity_sown' => $data['plant_quantity'],
                'unit_id' => $seed->unit_id,
                'status' => Nursery::STATUS_DIRECT_SOWN,
                'notes' => 'Dibuat otomatis dari proses tanam langsung.',
            ]);
            $data['nursery_id'] = $nursery->id;
        } else {
             // Jika berasal dari persemaian, tandai persemaian sebagai selesai.
             Nursery::where('id', $data['nursery_id'])->update(['status' => Nursery::STATUS_COMPLETED]);
        }

        return $this->cropRepository->create($data);
    }

    /**
     * Memperbarui data tanaman.
     */
    public function updateCrop(Crop $crop, array $data): Crop
    {
        return $this->cropRepository->update($crop, $data);
    }

    /**
     * Menghapus data tanaman.
     */
    public function deleteCrop(Crop $crop): bool
    {
        return $this->cropRepository->delete($crop);
    }
}
