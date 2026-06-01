<?php

class DashboardController
{
    public function index(): void
    {
        $tituloPagina = 'Painel';
        $paginaAtiva  = 'painel';
        require ROOT . '/views/dashboard.php';
    }
}
