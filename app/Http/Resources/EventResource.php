<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'name' => $this->name,
            'event_date' => $this->event_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'venue' => $this->venue,
            'description' => $this->description,
            'invitation_title' => $this->invitation_title,
            'invitation_message' => $this->invitation_message,
            'status' => $this->status,          // draft | verified
            'verified_at' => $this->verified_at,
            'agenda_items_count' => $this->whenCounted('agendaItems'),
            'agenda_items' => EventAgendaItemResource::collection($this->whenLoaded('agendaItems')),
            'expenses' => ExpenseResource::collection($this->whenLoaded('expenses')),
            'budget' => $this->whenLoaded('budget', fn () => $this->budget?->only('total_budget', 'notes')),
        ];
    }
}
