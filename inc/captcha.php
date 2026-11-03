<?php
/**
 * Captcha dos formulários de lead: Cloudflare Turnstile.
 * Usado pelas páginas (widget) e por api/leads*.php (verificação).
 * Chaves TURNSTILE_* no .env — ver .env.example. Sem as chaves, desligado.
 */

declare(strict_types=1);

require_once __DIR__ . '/leads.php';

const TURNSTILE_SCRIPT = 'https://challenges.cloudflare.com/turnstile/v0/api.js';
const TURNSTILE_VERIFICAR = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

/** Chave pública do widget; '' quando o captcha está desligado. */
function captchaChaveSite(): string
{
    $chave = trim((string) env('TURNSTILE_SITE_KEY', ''));
    return env('TURNSTILE_SECRET_KEY') && preg_match('/^[A-Za-z0-9_-]{10,100}$/', $chave) ? $chave : '';
}

/**
 * Widget + script do Turnstile, para colocar dentro do <form>. O widget põe o
 * token num campo oculto "cf-turnstile-response", que o JS envia como "captcha".
 * Só aparece para a pessoa quando a Cloudflare precisa de uma interação.
 */
function captchaWidget(): string
{
    $chave = captchaChaveSite();
    if ($chave === '') return '';
    return '<div class="captcha cf-turnstile" data-sitekey="' . $chave . '" data-language="pt-br"'
        . ' data-appearance="interaction-only" data-size="flexible"></div>' . "\n"
        . '<script src="' . TURNSTILE_SCRIPT . '" async defer></script>';
}

/**
 * Confere o token do widget na Cloudflare. Devolve true quando o captcha está
 * desligado. Se a Cloudflare não responder, deixa passar (e registra no log):
 * o honeypot e o limite por IP continuam valendo, e o lead não se perde.
 */
function captchaValido(string $token, string $ip): bool
{
    $segredo = env('TURNSTILE_SECRET_KEY');
    if (!$segredo || captchaChaveSite() === '') return true;
    if ($token === '' || strlen($token) > 2048) return false;

    try {
        $resposta = json_decode(postJson(TURNSTILE_VERIFICAR, [
            'secret' => $segredo,
            'response' => $token,
            'remoteip' => $ip,
        ], [], 8, 'Turnstile'), true);
    } catch (Throwable $e) {
        error_log('[captcha] verificação indisponível: ' . $e->getMessage());
        return true;
    }

    if (($resposta['success'] ?? false) === true) return true;
    error_log('[captcha] recusado: ' . implode(',', (array) ($resposta['error-codes'] ?? [])));
    return false;
}
