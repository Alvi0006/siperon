<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class UsersImport implements ToModel, WithHeadingRow, WithChunkReading
{
    public function model(array $row)
    {
        return new User([
            'name'  => $row['nama'],
            'email' => $row['email'],
        ]);
    }

    public function chunkSize(): int
    {
        return 500; // Mengolah 500 baris sekaligus agar hemat RAM
    }
}