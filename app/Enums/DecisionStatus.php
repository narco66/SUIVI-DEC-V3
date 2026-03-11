<?php

namespace App\Enums;

enum DecisionStatus: string
{
    case DRAFT = 'draft';
    case ACTIVE = 'active';
    case IN_PROGRESS = 'in_progress';
    case VALIDATED = 'validated';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';
}
