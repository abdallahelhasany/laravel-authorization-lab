<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;
use App\Support\Authorization\AuthContext;
use App\Support\Authorization\AuthorizationEngine;
use Illuminate\Auth\Access\Response;

/**
 * Every ability is decided by the AuthorizationEngine, so the policy stays
 * thin and the Permission Explorer explains exactly what the policy does.
 */
class DocumentPolicy
{
    public function __construct(private readonly AuthorizationEngine $engine) {}

    public function view(User $user, Document $document): Response
    {
        return $this->respond($user, $document, 'view');
    }

    public function create(User $user): Response
    {
        return $user->hasPermission('document.create')
            ? Response::allow()
            : Response::deny('No role grants "document.create".');
    }

    public function update(User $user, Document $document): Response
    {
        return $this->respond($user, $document, 'update');
    }

    public function delete(User $user, Document $document): Response
    {
        return $this->respond($user, $document, 'delete');
    }

    public function publish(User $user, Document $document): Response
    {
        return $this->respond($user, $document, 'publish');
    }

    private function respond(User $user, Document $document, string $action): Response
    {
        $decision = $this->engine->decide($user, $document, $action, AuthContext::fromRequest(request()));

        return $decision->allowed
            ? Response::allow()
            : Response::deny($decision->reason);
    }
}
