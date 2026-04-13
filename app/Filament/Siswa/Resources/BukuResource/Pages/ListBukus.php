<?php

namespace App\Filament\Siswa\Resources\BukuResource\Pages;

use App\Filament\Siswa\Resources\BukuResource;
use Filament\Resources\Pages\ListRecords;

class ListBukus extends ListRecords
{
    protected static string $resource = BukuResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
