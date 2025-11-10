<?php

namespace App\Filament\Resources\Management\Pages;

use App\Filament\Resources\Management\ManagementResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditManagement extends EditRecord
{
    protected static string $resource = ManagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        // Assign role berdasarkan wilayah_type
        $this->assignRoleToUser($this->record);
    }

    protected function assignRoleToUser($management): void
    {
        if (! $management->user_id || ! $management->wilayah_type) {
            return;
        }

        $user = User::find($management->user_id);

        if (! $user) {
            return;
        }

        // Map wilayah_type ke role name
        $roleName = match ($management->wilayah_type) {
            'provinsi' => 'admin_provinsi',
            'kabupaten' => 'admin_kabupaten',
            'kecamatan' => 'admin_kecamatan',
            default => null,
        };

        if ($roleName && ! $user->hasRole($roleName)) {
            $user->assignRole($roleName);
        }
    }
}
