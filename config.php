<?php
// =====================================================
//  CONFIGURACAO — altere antes de fazer deploy
// =====================================================

// Senha para ativar o modo de edicao
define('EDIT_PASSWORD', 'europa2026');

// Caminhos internos (nao mudar salvo necessidade)
define('DATA_FILE',  __DIR__ . '/data/travel_data.json');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/');

// Tamanho maximo de arquivo: 20 MB
define('MAX_FILE_SIZE', 20 * 1024 * 1024);

// Tipos MIME permitidos para upload
define('ALLOWED_MIME', [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/gif',
]);
