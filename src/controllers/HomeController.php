<?php

namespace Daniel\Alcafe\Controllers;

use Daniel\Alcafe\Config\Parameters;
use Daniel\Alcafe\Helpers\Authentication;
use Daniel\Alcafe\Helpers\GoRoute;
use Daniel\Alcafe\Models\RecaudacionModel;
use Daniel\Alcafe\Models\MaquinaModel;

class HomeController {

    public function index() {

        Authentication::checkSession();

        $recaudacionModel = new RecaudacionModel();
        $maquinaModel = new MaquinaModel();

        $recaudaciones = $recaudacionModel->getRecaudacionMes();
        $totalMes = $recaudacionModel->getTotalMes();
        $mejorMaquina = !empty($recaudaciones) ? $recaudaciones[0] : null;
        $peorMaquina  = !empty($recaudaciones) ? $recaudaciones[count($recaudaciones) - 1] : null;

        // Datos de la sección "Visitas Programadas" (semanas del mes)
        $datosVisitas = $this->prepararVisitasProgramadas($maquinaModel);

        ViewController::show(__DIR__ . '/../../views/home/index.php', array_merge([
            'recaudaciones' => $recaudaciones,
            'totalMes' => $totalMes,
            'mejorMaquina' => $mejorMaquina,
            'peorMaquina' => $peorMaquina
        ], $datosVisitas));

    }

    /**
     * Prepara los datos de la sección "Visitas Programadas":
     * valida el mes, crea las semanas (1-7, 8-14, 15-21, 22-28, 29-fin)
     * y reparte en ellas las visitas del mes.
     */
    private function prepararVisitasProgramadas(MaquinaModel $maquinaModel): array {

        // Mes a mostrar (por defecto, el actual). Se valida el formato Y-m
        $mes = $_GET['mes'] ?? date('Y-m');
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) {
            $mes = date('Y-m');
        }

        $primerDia = new \DateTime($mes . '-01');
        $diasMes   = (int) $primerDia->format('t');

        $nombresMes = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                       'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        // Estructura de semanas vacías
        $semanas = [];
        for ($inicio = 1, $n = 1; $inicio <= $diasMes; $inicio += 7, $n++) {
            $semanas[$n] = ['inicio' => $inicio, 'fin' => min($inicio + 6, $diasMes), 'visitas' => []];
        }

        $hoy = new \DateTime('today');

        // Visitas del mes, repartidas por semana, con los días que faltan para cada una
        foreach (($maquinaModel->getProgramadasDelMes($mes) ?? []) as $v) {
            $fecha = new \DateTime($v->proximaVisita);
            $v->dias = (int) $hoy->diff(new \DateTime($fecha->format('Y-m-d')))->format('%r%a');

            $numSemana = intdiv((int) $fecha->format('j') - 1, 7) + 1;
            $semanas[$numSemana]['visitas'][] = $v;
        }

        return [
            'semanas'      => $semanas,
            'semanaActiva' => ($mes === date('Y-m')) ? intdiv((int) date('j') - 1, 7) + 1 : 1,
            'nombreMes'    => $nombresMes[(int) $primerDia->format('n')],
            'anioMes'      => $primerDia->format('Y'),
            'mesAnterior'  => (clone $primerDia)->modify('-1 month')->format('Y-m'),
            'mesSiguiente' => (clone $primerDia)->modify('+1 month')->format('Y-m'),
            'vencidas'     => $maquinaModel->getVencidasFueraDelMes($mes) ?? []
        ];
    }
}
?>