<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventAgendaItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sequence' => $this->sequence,
            'item_type' => $this->item_type,           // game | program
            'item_id' => $this->item_id,
            'item_name' => $this->whenLoaded('item', fn () => $this->item?->name),   // adjust to your column
            'title_override' => $this->title_override,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'expense_amount' => $this->expense_amount,
            'expense_notes' => $this->expense_notes,
            'notes' => $this->notes,
        ];
    }
}
