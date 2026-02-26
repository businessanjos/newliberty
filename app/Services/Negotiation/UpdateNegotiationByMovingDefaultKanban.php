<?php

namespace App\Services\Negotiation;

use App\Models\Negotiation;

class UpdateNegotiationByMovingDefaultKanban
{
    public function edit($negotiation_id, $new_column_id)
    {
        try {
            Negotiation::where('id', $negotiation_id)->update(['kanban_column_id' => $new_column_id]);

            return;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
