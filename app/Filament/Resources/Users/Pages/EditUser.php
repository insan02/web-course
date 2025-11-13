<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;
    
    protected $selectedRole;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load role ID untuk ditampilkan di form
        $data['role'] = $this->record->roles->first()?->id;
        
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Simpan role untuk diproses nanti
        $this->selectedRole = $data['role'] ?? null;
        
        // Hapus role dari data yang akan disave ke users table
        unset($data['role']);
        
        return $data;
    }

    protected function afterSave(): void
    {
        // Sync role setelah user disave
        if ($this->selectedRole) {
            $this->record->syncRoles([$this->selectedRole]);
        }
    }
}