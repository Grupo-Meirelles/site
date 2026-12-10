<?php
/**
 * POST api/indicacao.php — formulário do Indique e Ganhe (indique-ganhe/).
 *
 * Confere o captcha (Turnstile, se ligado no .env), valida os dados e repassa ao CRM (urlIndicacoes(), com a chave
 * SITE_LEADS_API_KEY em X-API-KEY). O CRM cria o negócio do indicado na etapa
 * Lead, origem INDICAÇÃO, e guarda quem indicou para a bonificação.
 * Responde 200 quando o CRM recebeu; 502/503 quando não (a página mostra o erro).
 */

declare(strict_types=1);

require __DIR__ . '/../inc/leads.php';
require __DIR__ . '/../inc/captcha.php';

date_default_timezone_set('America/Sao_Paulo');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

/**
 * Endereço do webhook de indicações: RECOMMENDATIONS_API_URL ou, se vazia, o
 * mesmo da API dos leads (SITE_LEADS_API_URL) trocando /webhooks/site-leads
 * por /webhooks/recommendations. Null quando não dá para montar.
 */
function urlIndicacoes(): ?string
{
    $propria = trim((string) env('RECOMMENDATIONS_API_URL', ''));
    if ($propria !== '') return $propria;

    $leads = trim((string) env('SITE_LEADS_API_URL', ''));
    if (!preg_match('#/webhooks/site-leads/?$#', $leads)) return null;

    return preg_replace('#/webhooks/site-leads/?$#', '/webhooks/recommendations', $leads);
}

function responder(int $status, array $corpo): never
{
    http_response_code($status);
    echo json_encode($corpo, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    responder(405, ['ok' => false, 'erro' => 'Método não permitido.']);
}

$entrada = json_decode((string) file_get_contents('php://input', false, null, 0, 10000), true);
if (!is_array($entrada)) {
    responder(400, ['ok' => false, 'erro' => 'Corpo inválido.']);
}

if (!dentroDoLimite('indicacao-' . ($_SERVER['REMOTE_ADDR'] ?? ''), 20)) {
    responder(429, ['ok' => false, 'erro' => 'Muitas tentativas. Tente de novo em alguns minutos.']);
}

if (!captchaValido((string) ($entrada['captcha'] ?? ''), $_SERVER['REMOTE_ADDR'] ?? '')) {
    responder(403, ['ok' => false, 'erro' => 'Não conseguimos confirmar que você não é um robô. Recarregue a página e tente de novo.']);
}

$texto = fn (string $campo, int $max = 120) => mb_substr(trim(preg_replace('/\s+/u', ' ', preg_replace('/[\p{C}<>]/u', '', (string) ($entrada[$campo] ?? '')))), 0, $max);
$digitos = fn (string $campo) => preg_replace('/\D/', '', (string) ($entrada[$campo] ?? ''));

$dados = [
    'recommender_name' => $texto('indicador_nome'),
    'recommender_cpf' => $digitos('indicador_cpf'),
    'recommender_phone' => $digitos('indicador_whatsapp'),
    'recommender_pix' => $texto('indicador_pix', 140),
    'referred_name' => $texto('indicado_nome'),
    'referred_phone' => $digitos('indicado_whatsapp'),
    'referred_profile' => $texto('indicado_perfil', 60),
];

$erros = [];
if (mb_strlen($dados['recommender_name']) < 3) $erros['indicador_nome'] = 'Informe seu nome.';
if ($dados['recommender_cpf'] !== '' && strlen($dados['recommender_cpf']) !== 11) $erros['indicador_cpf'] = 'CPF inválido.';
if (!preg_match('/^[1-9]{2}9?\d{8}$/', $dados['recommender_phone'])) $erros['indicador_whatsapp'] = 'Informe um WhatsApp válido com DDD.';
if (mb_strlen($dados['referred_name']) < 3) $erros['indicado_nome'] = 'Informe o nome do indicado.';
if (!preg_match('/^[1-9]{2}9?\d{8}$/', $dados['referred_phone'])) $erros['indicado_whatsapp'] = 'Informe o WhatsApp do indicado com DDD.';
if ($erros) {
    responder(422, ['ok' => false, 'erro' => 'Confira os campos.', 'campos' => $erros]);
}

$url = urlIndicacoes();
$chave = env('SITE_LEADS_API_KEY');
if (!$url || !$chave) {
    error_log('[indicacao] endereço do CRM (RECOMMENDATIONS_API_URL ou SITE_LEADS_API_URL) ou SITE_LEADS_API_KEY não configurado');
    responder(503, ['ok' => false, 'erro' => 'Não foi possível registrar a indicação agora.']);
}

try {
    postJson($url, $dados, ['X-API-KEY: ' . $chave], (float) env('SITE_LEADS_API_TIMEOUT', '8'), 'CRM');
} catch (Throwable $e) {
    error_log('[indicacao] CRM falhou: ' . $e->getMessage());
    responder(502, ['ok' => false, 'erro' => 'Não foi possível registrar a indicação agora.']);
}

responder(200, ['ok' => true]);
