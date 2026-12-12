<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\RevalidatesFrontend;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'name', 'description', 'sort_order'])]
class ComplianceStandard extends Model
{
    use RevalidatesFrontend;

    /** @return list<string> */
    public function revalidationTags(): array
    {
        return ['compliance'];
    }
}
