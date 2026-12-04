
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/Calculator.php';

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        throw new RuntimeException("Méthode non autorisée.");
    }

    $data = json_decode(
        file_get_contents('php://input'),
        true,
        512,
        JSON_THROW_ON_ERROR
    );

    if (
        !isset($data['first'], $data['operator'], $data['second']) ||
        !is_numeric($data['first']) ||
        !is_numeric($data['second']) ||
        !is_string($data['operator'])
    ) {
        http_response_code(400);
        throw new InvalidArgumentException("Données invalides.");
    }

    $first = (float) $data['first'];
    $second = (float) $data['second'];
    $operator = $data['operator'];

    if (!is_finite($first) || !is_finite($second)) {
        throw new InvalidArgumentException("Nombre invalide.");
    }

    $calculator = new Calculator();

    $result = $calculator->calculate(
        $first,
        $operator,
        $second
    );

    echo json_encode([
        'success' => true,
        'result' => $result
    ]);

} catch (JsonException $e) {

    http_response_code(400);

    echo json_encode([
        'error' => 'Format JSON invalide.'
    ]);

} catch (InvalidArgumentException $e) {

    if (http_response_code() === 200) {
        http_response_code(400);
    }

    echo json_encode([
        'error' => $e->getMessage()
    ]);

} catch (RuntimeException $e) {

    echo json_encode([
        'error' => $e->getMessage()
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        'error' => 'Une erreur interne est survenue.'
    ]);
}
