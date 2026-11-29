<?php

namespace app\controller;
use Redirect;
use Request;


class LobbyController
{
    private const POR_PAGINA = 5;

    private $model;
    private $rankingModel;
    private $render;

    public function __construct($model, $rankingModel, $render){
        $this->model = $model;
        $this->rankingModel = $rankingModel;
        $this->render = $render;
    }

    public function show(){

        $idUsuario = $_SESSION["usuario_id"]?? null;
        $partidas = [];
        $paginado = $this->datosPaginado(0);

        if($idUsuario){
            $paginado = $this->datosPaginado($this->model->contarPartidas($idUsuario));
            $partidas = $this->model->getUltimasPartidas($idUsuario, self::POR_PAGINA, $paginado["offset"]);

            foreach ($partidas as &$p){
                $p['fecha_formateada'] = date("d/m/Y H:i", strtotime($p['fecha_creacion']));
            }
            unset($p);
        }

        $miRanking = $idUsuario ? $this->rankingModel->obtenerPosicionDe($idUsuario) : null;

        $data = [
            "logueado"       => !empty($_SESSION["logueado"]),
            "nombre_usuario" => $_SESSION["nombre_usuario"] ?? "Jugador",
            "puntos_ranking" => $miRanking["puntaje_total"] ?? 0,
            "posicion_ranking"=> $miRanking ? "#" . $miRanking["posicion"] : "-",
            "partidas_recientes"=> $partidas,
            "sin_partidas"=> empty($partidas),
            "paginado" => $paginado
        ];

        $this->render->renderiza("lobby", $data);
    }

    private function datosPaginado($total)
    {
        $totalPaginas = max(1, (int) ceil($total / self::POR_PAGINA));
        $pagina = (int) Request::get("pagina", 1);
        $pagina = min(max(1, $pagina), $totalPaginas);

        return [
            "pagina"           => $pagina,
            "offset"           => ($pagina - 1) * self::POR_PAGINA,
            "total_paginas"    => $totalPaginas,
            "hay_paginas"      => $totalPaginas > 1,
            "hay_anterior"     => $pagina > 1,
            "hay_siguiente"    => $pagina < $totalPaginas,
            "pagina_anterior"  => $pagina - 1,
            "pagina_siguiente" => $pagina + 1
        ];
    }
}