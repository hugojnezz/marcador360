<?php
include __DIR__ . '/database.php';

$deporte = $_GET['deporte'] ?? 'soccer';

// Cache de 60 segundos
$archivo_cache = sys_get_temp_dir() . '/m360_' . $deporte . '_v2.json';
$tiempo_cache  = 60;

if (file_exists($archivo_cache) && (time() - filemtime($archivo_cache) < $tiempo_cache)) {
    header('Content-Type: application/json');
    readfile($archivo_cache);
    exit;
}

$fecha = date('Ymd');
$url   = "https://livescore6.p.rapidapi.com/matches/v2/list-by-date?Category=$deporte&Date=$fecha&Timezone=1";

$contexto = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => [
            "x-rapidapi-key: $api_key",
            "x-rapidapi-host: livescore6.p.rapidapi.com"
        ]
    ]
]);

$respuesta = file_get_contents($url, false, $contexto);

if ($respuesta === false) {
    echo json_encode(['ligas' => [], 'totales' => ['en_vivo' => 0, 'terminados' => 0, 'programados' => 0]]);
    exit;
}

$datos  = json_decode($respuesta, true);
$ligas  = [];
$totales = ['en_vivo' => 0, 'terminados' => 0, 'programados' => 0];

if (isset($datos['Stages'])) {
    foreach ($datos['Stages'] as $fase) {

        // Nombre de la liga y país
        $nombre_liga = $fase['Snm'] ?? ($fase['Cnm'] ?? 'Otra liga');
        $pais        = $fase['Cnm'] ?? '';
        $pais_iso    = strtolower($fase['CnId'] ?? '');

        $partidos_liga = [];

        if (isset($fase['Events'])) {
            foreach ($fase['Events'] as $evento) {

                $estado_api = $evento['Eps'] ?? '';

                if ($estado_api == 'HT') {
                    $estado       = 'Descanso';
                    $estado_clase = 'en-juego';
                    $totales['en_vivo']++;
                } elseif (is_numeric($estado_api)) {
                    $estado       = $estado_api . "'";
                    $estado_clase = 'en-juego';
                    $totales['en_vivo']++;
                } elseif ($estado_api == 'FT' || $estado_api == 'AET' || $estado_api == 'AP') {
                    $estado       = 'FT';
                    $estado_clase = 'finalizado';
                    $totales['terminados']++;
                } else {
                    $hora_raw     = isset($evento['Esd']) ? substr($evento['Esd'], 8, 4) : '----';
                    $estado       = substr($hora_raw, 0, 2) . ':' . substr($hora_raw, 2, 2);
                    $estado_clase = 'programado';
                    $totales['programados']++;
                }

                // Marcadores separados para mostrar uno encima del otro
                $goles_local  = $evento['Tr1'] ?? null;
                $goles_visit  = $evento['Tr2'] ?? null;

                // Determinar ganador para resaltar
                $ganador = '';
                if ($estado_clase === 'finalizado' || $estado_clase === 'en-juego') {
                    if ($goles_local !== null && $goles_visit !== null) {
                        if ((int)$goles_local > (int)$goles_visit)  $ganador = 'local';
                        if ((int)$goles_local < (int)$goles_visit)  $ganador = 'visit';
                    }
                }

                $partidos_liga[] = [
                    'local'        => $evento['T1'][0]['Nm'] ?? 'Local',
                    'visitante'    => $evento['T2'][0]['Nm'] ?? 'Visitante',
                    'goles_local'  => $goles_local,
                    'goles_visit'  => $goles_visit,
                    'estado'       => $estado,
                    'estado_clase' => $estado_clase,
                    'ganador'      => $ganador,
                ];
            }
        }

        if (!empty($partidos_liga)) {
            $ligas[] = [
                'liga'     => $nombre_liga,
                'pais'     => $pais,
                'pais_iso' => $pais_iso,
                'partidos' => $partidos_liga,
            ];
        }
    }
}

$resultado = ['ligas' => $ligas, 'totales' => $totales];
file_put_contents($archivo_cache, json_encode($resultado));
header('Content-Type: application/json');
echo json_encode($resultado);
?>