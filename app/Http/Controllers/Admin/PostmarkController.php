<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PostmarkMailService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class PostmarkController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        return view('admin.postmark.index', [
            'defaultRecipient' => config('services.postmark.to_address'),
            'fromAddress' => config('services.postmark.from_address'),
            'messageStream' => config('services.postmark.message_stream'),
        ]);
    }

    public function sendTest(Request $request, PostmarkMailService $postmarkMailService): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        $validated = $request->validate([
            'to_email' => ['nullable', 'email'],
            'from_email' => ['nullable', 'email'],
        ]);

        try {
            $result = $postmarkMailService->sendTestEmail(
                $validated['to_email'] ?? null,
                $validated['from_email'] ?? null
            );

            $message = 'Email de teste enviado via Postmark com sucesso.';
            if (isset($result->MessageID)) {
                $message .= ' MessageID: ' . $result->MessageID;
            }

            return redirect()->route('admin.postmark.index')->with('msg', $message);
        } catch (Throwable $throwable) {
            return redirect()->route('admin.postmark.index')->with('error', $throwable->getMessage());
        }
    }

    private function authorizeSuperAdmin(Request $request): void
    {
        if (! $request->user() || ! $request->user()->hasRole('super-admin')) {
            throw new AuthorizationException('Apenas super-admin pode testar configuracoes do Postmark.');
        }
    }
}
