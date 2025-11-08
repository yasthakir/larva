INSERT INTO gateways (name, code, type, credentials, image, status, min_amount, max_amount, test_mode, created_at, updated_at)
VALUES (
    'FedaPay',
    'fedapay',
    'payment',
    '{"api_key":"","secret_key":"","sandbox":true,"currency":"XOF"}',
    'assets/global/gateway/fedapay.png',
    1,
    1,
    1000000,
    1,
    NOW(),
    NOW()
);