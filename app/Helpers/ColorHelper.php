<?php

if (!function_exists('hex_to_rgba')) {
    /**
     * Converte um código de cor HEX para o formato RGBA com um valor de transparência.
     *
     * @param string $hex O código de cor HEX (ex: '#1a73e8' ou '1a73e8').
     * @param float $alpha O nível de opacidade (0.0 a 1.0).
     * @return string O valor RGBA (ex: 'rgba(26, 115, 232, 0.2)').
     */
    function hex_to_rgba(string $hex, float $alpha = 1): string
    {
        // Remove o '#' se estiver presente
        $hex = str_replace('#', '', $hex);

        // Garante que o comprimento seja 6 (expande short-hand)
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } elseif (strlen($hex) == 6) {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        } else {
            // Caso a cor não esteja em um formato válido (opcional: retorna fallback)
            return 'rgba(0, 0, 0, ' . $alpha . ')';
        }

        // Retorna a string RGBA formatada
        return 'rgba(' . $r . ', ' . $g . ', ' . $b . ', ' . $alpha . ')';
    }
}