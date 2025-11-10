<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to list after create to avoid 404 on edit page
        // (user might not have work data yet so won't pass wilayah filter)
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Validasi role yang dipilih
        if (isset($data['roles']) && ! empty($data['roles'])) {
            $authUser = Auth::user();

            // Define role hierarchy
            $allowedRoles = $this->getAllowedRoles();

            // Check if all selected roles are allowed
            foreach ($data['roles'] as $roleId) {
                $roleName = \Spatie\Permission\Models\Role::find($roleId)?->name;

                if (! in_array($roleName, $allowedRoles)) {
                    Notification::make()
                        ->danger()
                        ->title('Error')
                        ->body("Anda tidak memiliki izin untuk assign role '{$roleName}'.")
                        ->send();

                    $this->halt();
                }
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->success()
            ->title('User berhasil dibuat')
            ->body('User baru telah berhasil ditambahkan.')
            ->send();
    }

    private function getAllowedRoles(): array
    {
        $authUser = Auth::user();

        if ($authUser->hasRole('super_admin')) {
            return ['super_admin', 'admin_provinsi', 'admin_kabupaten', 'admin_kecamatan', 'anggota'];
        }

        if ($authUser->hasRole('admin_provinsi')) {
            return ['admin_provinsi', 'admin_kabupaten', 'anggota'];
        }

        if ($authUser->hasRole('admin_kabupaten')) {
            return ['admin_kecamatan', 'anggota'];
        }

        if ($authUser->hasRole('admin_kecamatan')) {
            return ['anggota'];
        }

        return [];
    }
}
