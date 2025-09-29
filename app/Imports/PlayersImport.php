<?php

namespace App\Imports;

use App\Player;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class PlayersImport implements ToModel, WithStartRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        return new Player([
            'name' => $row[1],
            'address' => $row[2] ?? null,
            'description' => $row[3] ?? null,
            'retired' => (int) ($row[4] ?? 0)
        ]);
    }

    /**
     * Start from row 2 to skip header
     */
    public function startRow(): int
    {
        return 2;
    }

}