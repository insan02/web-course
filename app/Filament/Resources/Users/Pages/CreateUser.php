<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    
    protected $selectedRole;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Simpan role untuk diproses nanti
        $this->selectedRole = $data['role'] ?? null;
        
        // Hapus role dari data yang akan disave ke users table
        unset($data['role']);
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // Assign role setelah user dibuat
        if ($this->selectedRole) {
            $this->record->assignRole($this->selectedRole);
        }
    }
}