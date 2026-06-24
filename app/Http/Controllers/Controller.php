<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Base controller.
 *
 * Pulls in {@see AuthorizesRequests} so child controllers can call
 * `$this->authorize()` against policies (e.g. the {@see \App\Policies\ConversationPolicy}).
 */
abstract class Controller
{
    use AuthorizesRequests;
}
