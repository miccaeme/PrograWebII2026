<?php

namespace app\model;

class LobbyModel
{
    private $database;
    public function __construct($database){
        $this->database = $database;
    }

    public function getUltimasPartidas($idUsuario, $limite, $offset){
        // Volver al inicio también reconcilia una pregunta vencida, aunque JS no haya avisado.
        $activas = $this->database->queryParams(
            "SELECT id FROM partidas WHERE id_usuario = ? AND estado = 'en_curso'", [$idUsuario]
        );
        $partidaModel = new PartidaModel($this->database);
        foreach ($activas as $activa) {
            $partidaModel->consultarPartida($activa['id'], $idUsuario);
        }
        return $this->database->queryParams(
            "SELECT p.id, p.puntaje, p.fecha_creacion, c.nombre AS categoria, c.color, c.icono
            FROM partidas p
            INNER JOIN categorias c ON p.id_categoria = c.id
            WHERE p.id_usuario=?
            ORDER BY p.fecha_creacion DESC
            LIMIT " . (int)$limite . " OFFSET " . (int)$offset,
            [$idUsuario]
        );
    }

    public function contarPartidas($idUsuario){
        $res = $this->database->queryOneParams(
            "SELECT COUNT(*) AS total
            FROM partidas p
            INNER JOIN categorias c ON p.id_categoria = c.id
            WHERE p.id_usuario = ?",
            [$idUsuario]
        );
        return (int)($res['total'] ?? 0);
    }

}