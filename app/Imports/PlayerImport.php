<?php

namespace App\Imports;

use App\Models\Player;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PlayerImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return Player::updateOrCreate(
            ['mobile' => $row['mobile']],
            [
                'name' => $row['name'],
                'status' => $row['status'] ?? 1,
            ]
        );
    }
}