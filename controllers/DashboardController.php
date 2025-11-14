<?php

namespace Controllers;

use MVC\Router;
use Model\Registro;
use Model\Usuario;
use Model\Evento;

class DashboardController {

    public static function index(Router $router){

        // obtener últimos registrados
        $registros = Registro::get(5);
        foreach($registros as $registro){
            $registro->usuario = Usuario::find($registro->usuario_id);
        }

        // calcular los ingresos
        $virtuales = Registro::total('paquete_id', 2);
        $presenciales = Registro::total('paquete_id', 1);

        // 46.41 y 189.54 son los ingresos después de la comisión de paypal
        $ingresos = ($virtuales * 46.41) + ($presenciales * 189.54);

        // obtener eventos con más y menos lugares disponibles
        $menos_disponibles = Evento::ordenarLimite('disponibles', 'ASC', 5);
        $mas_disponibles = Evento::ordenarLimite('disponibles', 'DESC', 5);


        $router->render('admin/dashboard/index', [
            'titulo' => 'Panel de Administracion',
            'registros' => $registros,
            'ingresos' => $ingresos,
            'menos_disponibles' => $menos_disponibles,
            'mas_disponibles' => $mas_disponibles
        ]);
    }
}