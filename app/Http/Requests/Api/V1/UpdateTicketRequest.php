<?php

namespace App\Http\Requests\Api\V1;

use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(TicketAuthorizationStrategy $tickets): bool
    {
        /** @var Ticket $ticket */
        $ticket = $this->route('ticket');

        return $tickets->canUpdate($this->user(), $ticket);
    }

    public function rules(TicketAuthorizationStrategy $tickets): array
    {
        /** @var Ticket $ticket */
        $ticket = $this->route('ticket');

        return $tickets->updateRules($this->user(), $ticket);
    }

    public function allowedFields(TicketAuthorizationStrategy $tickets): array
    {
        return $tickets->updateFields($this->user());
    }
}
