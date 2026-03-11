<?php

namespace App\Enums;

enum SessionStatus: string
{
    case DRAFT = 'draft';
    case PLANNED = 'planned';
    case HELD = 'held';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';
}
