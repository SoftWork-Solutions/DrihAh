<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class PostmarkMailService
{
    public function sendTestEmail(?string $toEmail = null, ?string $fromEmailOverride = null): object
    {
        $subject = (string) config('services.postmark.subject', 'Hello from Postmark');
        $htmlBody = (string) config('services.postmark.html_body', '<strong>Hello</strong> dear Postmark user.');
        $textBody = (string) config('services.postmark.text_body', 'Hello dear Postmark user.');
        $tag = (string) config('services.postmark.tag', 'example-email-tag');
        $trackOpens = (bool) config('services.postmark.track_opens', true);
        $trackLinks = (string) config('services.postmark.track_links', 'None');
        $messageStream = (string) config('services.postmark.message_stream', 'outbound');
        $replyTo = config('services.postmark.reply_to');
        $defaultToEmail = (string) config('services.postmark.to_address');
        $recipient = trim((string) ($toEmail ?: $defaultToEmail));

        if ($recipient === '') {
            throw new RuntimeException('POSTMARK_TO_ADDRESS nao configurado.');
        }

        return $this->sendEmail(
            $recipient,
            $subject,
            $htmlBody,
            $textBody,
            [
                'tag' => $tag,
                'track_opens' => $trackOpens,
                'track_links' => $trackLinks,
                'message_stream' => $messageStream,
                'reply_to' => $replyTo,
                'from' => $fromEmailOverride,
            ]
        );
    }

    public function sendVerificationEmail(string $toEmail, ?string $name, string $verificationUrl): object
    {
        $safeName = trim((string) $name) !== '' ? trim((string) $name) : 'usuario';
        $subject = 'Verifique seu email';
        $htmlBody = '<p>Ola, ' . e($safeName) . '.</p>'
            . '<p>Confirme seu email clicando no botao abaixo:</p>'
            . '<p><a href="' . e($verificationUrl) . '" style="display:inline-block;padding:10px 16px;background:#0d6efd;color:#fff;text-decoration:none;border-radius:4px;">Verificar Email</a></p>'
            . '<p>Se voce nao criou esta conta, ignore esta mensagem.</p>';
        $textBody = 'Ola, ' . $safeName . '. Verifique seu email acessando: ' . $verificationUrl;

        return $this->sendEmail($toEmail, $subject, $htmlBody, $textBody, [
            'tag' => 'email-verification',
            'track_opens' => true,
            'track_links' => 'HtmlAndText',
            'message_stream' => (string) config('services.postmark.message_stream', 'outbound'),
            'reply_to' => config('services.postmark.reply_to'),
        ]);
    }

    public function sendPasswordResetEmail(string $toEmail, ?string $name, string $resetUrl): object
    {
        $safeName = trim((string) $name) !== '' ? trim((string) $name) : 'usuario';
        $subject = 'Recuperacao de senha';
        $htmlBody = '<p>Ola, ' . e($safeName) . '.</p>'
            . '<p>Recebemos um pedido para redefinir sua senha.</p>'
            . '<p><a href="' . e($resetUrl) . '" style="display:inline-block;padding:10px 16px;background:#dc3545;color:#fff;text-decoration:none;border-radius:4px;">Redefinir Senha</a></p>'
            . '<p>Se voce nao solicitou, ignore esta mensagem.</p>';
        $textBody = 'Ola, ' . $safeName . '. Redefina sua senha acessando: ' . $resetUrl;

        return $this->sendEmail($toEmail, $subject, $htmlBody, $textBody, [
            'tag' => 'password-reset',
            'track_opens' => true,
            'track_links' => 'HtmlAndText',
            'message_stream' => (string) config('services.postmark.message_stream', 'outbound'),
            'reply_to' => config('services.postmark.reply_to'),
        ]);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function sendEmail(string $toEmail, string $subject, string $htmlBody, string $textBody, array $options = []): object
    {
        $token = (string) config('services.postmark.token');
        $endpoint = (string) config('services.postmark.endpoint', 'https://api.postmarkapp.com/email');
        $fromEmail = trim((string) (($options['from'] ?? null) ?: config('services.postmark.from_address')));

        if ($token === '') {
            throw new RuntimeException('POSTMARK_API_TOKEN nao configurado.');
        }

        if ($fromEmail === '') {
            throw new RuntimeException('POSTMARK_FROM_ADDRESS nao configurado.');
        }

        if (trim($toEmail) === '') {
            throw new RuntimeException('Destinatario de email nao informado.');
        }

        $tag = (string) ($options['tag'] ?? config('services.postmark.tag', 'app-email'));
        $trackOpens = (bool) ($options['track_opens'] ?? config('services.postmark.track_opens', true));
        $trackLinks = (string) ($options['track_links'] ?? config('services.postmark.track_links', 'None'));
        $messageStream = (string) ($options['message_stream'] ?? config('services.postmark.message_stream', 'outbound'));
        $replyTo = $options['reply_to'] ?? config('services.postmark.reply_to');

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Postmark-Server-Token' => $token,
        ])->timeout(15)->post($endpoint, [
            'From' => $fromEmail,
            'To' => trim($toEmail),
            'Subject' => $subject,
            'HtmlBody' => $htmlBody,
            'TextBody' => $textBody,
            'Tag' => $tag,
            'TrackOpens' => $trackOpens,
            'ReplyTo' => $replyTo,
            'TrackLinks' => $trackLinks,
            'MessageStream' => $messageStream,
        ]);

        if ($response->failed()) {
            $errorMessage = $response->json('Message') ?: $response->body();

            if (str_contains(strtolower((string) $errorMessage), 'not a sender signature')) {
                $errorMessage .= ' Configure um remetente valido no Postmark (Sender Signature ou Domain) e atualize POSTMARK_FROM_ADDRESS.';
            }

            throw new RuntimeException('Falha ao enviar email via Postmark: ' . $errorMessage);
        }

        return (object) $response->json();
    }
}
