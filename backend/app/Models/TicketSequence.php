<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

#[Table(key: 'year', incrementing: false)]
#[Fillable(['year', 'last_number'])]
class TicketSequence extends Model
{
    /**
     * Issue the next HMX-YYYY-XXXX ticket ID. Row-locked so concurrent RFQs never collide.
     */
    public static function nextTicketId(?int $year = null): string
    {
        $year ??= (int) now()->format('Y');

        $number = DB::transaction(function () use ($year): int {
            DB::table('ticket_sequences')->insertOrIgnore([
                'year' => $year, 'last_number' => 0, 'created_at' => now(), 'updated_at' => now(),
            ]);

            $row = DB::table('ticket_sequences')->where('year', $year)->lockForUpdate()->first();
            $next = ((int) $row->last_number) + 1;

            DB::table('ticket_sequences')->where('year', $year)->update([
                'last_number' => $next, 'updated_at' => now(),
            ]);

            return $next;
        });

        return sprintf('HMX-%d-%04d', $year, $number);
    }
}
