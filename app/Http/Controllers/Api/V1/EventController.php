<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventAgendaItemResource;
use App\Http\Resources\EventResource;
use App\Http\Resources\ExpenseResource;
use App\Models\Event;
use App\Models\EventAgendaItem;
use App\Models\EventBudget;
use App\Models\Game;
use App\Models\Program;
use App\Models\Rating;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    /**
     * List events (paginated)
     */
    #[QueryParameter('search', description: 'Matches name, venue or description', type: 'string')]
    #[QueryParameter('per_page', description: 'Page size, 1 to 100 (default 15)', type: 'integer')]
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->string('search')->trim()->toString();

        $events = Event::withCount('agendaItems')
            ->when($search, fn ($query) => $query->where(
                fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
            ))
            ->latest()
            ->paginate(max(1, min($request->integer('per_page', 15), 100)));

        return EventResource::collection($events);
    }

    /** Create an event */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'description' => 'nullable|string',
            'venue' => 'nullable|string|max:255',
            'invitation_title' => 'nullable|string|max:255',
            'invitation_message' => 'nullable|string',
        ]);

        $data['created_by'] = $request->user()->id;

        return (new EventResource(Event::create($data)))->response()->setStatusCode(201);
    }

    /** Get one event with its agenda, expenses and budget */
    public function show(Event $event): EventResource
    {
        return new EventResource(
            $event->load(['agendaItems.item', 'expenses.media', 'budget'])
        );
    }

    /** Games and programs that can be added to an agenda */
    public function catalog(): JsonResponse
    {
        return response()->json([
            'games' => Game::where('status', 1)->get(['id', 'name']),      // adjust columns
            'programs' => Program::where('status', 1)->get(['id', 'name']),
        ]);
    }

    /** Add a game or program to the agenda */
    public function addAgenda(Request $request, Event $event): JsonResponse
    {
        $this->ensureDraft($event);

        $table = $request->input('item_type') === 'program'
            ? (new Program)->getTable()
            : (new Game)->getTable();

        $data = $request->validate([
            'item_type' => ['required', Rule::in(['game', 'program'])],
            'item_id' => ['required', 'integer', Rule::exists($table, 'id')->where('status', 1)],
            'start_time' => 'required',
            'end_time' => 'nullable',
            'expense_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $data['expense_amount'] = $data['expense_amount'] ?? 0;
        $data['sequence'] = (int) $event->agendaItems()->max('sequence') + 1;

        $item = $event->agendaItems()->create($data);

        return (new EventAgendaItemResource($item->load('item')))->response()->setStatusCode(201);
    }

    /** Update an agenda item */
    public function updateAgenda(Request $request, Event $event, EventAgendaItem $agendaItem): EventAgendaItemResource
    {
        $this->ensureDraft($event);

        $data = $request->validate([
            'title_override' => 'nullable|max:255',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'expense_amount' => 'nullable|numeric|min:0',
            'expense_notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $data['expense_amount'] = $data['expense_amount'] ?? 0;
        $agendaItem->update($data);

        return new EventAgendaItemResource($agendaItem->load('item'));
    }

    /** Remove an agenda item */
    public function removeAgenda(Event $event, EventAgendaItem $agendaItem): JsonResponse
    {
        $this->ensureDraft($event);
        $agendaItem->delete();

        return response()->json(['message' => 'Agenda item removed.']);
    }

    /** Set or update the budget cap */
    public function saveBudget(Request $request, Event $event): JsonResponse
    {
        $budget = EventBudget::updateOrCreate(
            ['event_id' => $event->id],
            $request->validate([
                'total_budget' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string',
            ])
        );

        return response()->json($budget->only('total_budget', 'notes'));
    }

    /** Add an extra expense (optional bill file) */
    public function addExpense(Request $request, Event $event): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'bill' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $expense = DB::transaction(function () use ($request, $event, $data) {
            $expense = $event->expenses()->create(collect($data)->except('bill')->all());

            if ($request->hasFile('bill')) {
                $expense->addMediaFromRequest('bill')->toMediaCollection('bills');
            }

            return $expense;
        });

        return (new ExpenseResource($expense->load('media')))->response()->setStatusCode(201);
    }

    /** Verify the event and lock it */
    public function verify(Request $request, Event $event): EventResource
    {
        $this->ensureDraft($event);

        $event->update([
            'status' => 'verified',
            'verified_at' => now(),
            'verified_by' => $request->user()->id,
        ]);

        return new EventResource($event);
    }

    /** Rate an agenda item after the event */
    public function rate(Request $request, Event $event): JsonResponse
    {
        $data = $request->validate([
            'event_agenda_item_id' => ['required', Rule::exists('event_agenda_items', 'id')->where('event_id', $event->id)],
            'rating_value' => 'required|integer|between:1,5',
            'feedback' => 'nullable|string',
        ]);

        $data['event_id'] = $event->id;
        $data['rated_by'] = $request->user()->id;

        Rating::create($data);

        return response()->json(['message' => 'Thank you for your rating!'], 201);
    }

    private function ensureDraft(Event $event): void
    {
        abort_if($event->status !== 'draft', 403, 'Verified events are locked.');
    }
}
