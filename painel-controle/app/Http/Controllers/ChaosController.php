<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class ChaosController extends Controller
{
    private $chaosTypes = [
        'kill-container' => 'Mata containers aleatórios',
        'network-delay' => 'Adiciona latência na rede',
        'cpu-stress' => 'Consome CPU do sistema',
        'memory-stress' => 'Consome memória do sistema',
        'disk-fill' => 'Preenche disco'
    ];

    public function iniciarCaos(Request $request)
    {
        $type = $request->input('type', 'kill-container');
        $duration = $request->input('duration', 60); // segundos
        $target = $request->input('target', 'random');

        if (!array_key_exists($type, $this->chaosTypes)) {
            return response()->json([
                'error' => 'Tipo de chaos inválido',
                'available_types' => array_keys($this->chaosTypes)
            ], 400);
        }

        $chaosId = uniqid('chaos_');
        
        // Simula execução do chaos
        $this->executeChaos($type, $duration, $target);

        return response()->json([
            'message' => 'Chaos iniciado com sucesso!',
            'chaos_id' => $chaosId,
            'type' => $type,
            'description' => $this->chaosTypes[$type],
            'duration' => $duration,
            'target' => $target,
            'timestamp' => Carbon::now()->format('d/m/Y H:i:s'),
            'status' => 'running'
        ]);
    }

    public function statusCaos(Request $request)
    {
        $chaosId = $request->input('chaos_id');
        
        return response()->json([
            'chaos_id' => $chaosId,
            'status' => 'completed',
            'timestamp' => Carbon::now()->format('d/m/Y H:i:s')
        ]);
    }

    public function listarTipos()
    {
        return response()->json([
            'available_chaos_types' => $this->chaosTypes
        ]);
    }

    private function executeChaos($type, $duration, $target)
    {
        // Aqui você implementará a lógica real de chaos
        // Por enquanto, apenas simula
        switch ($type) {
            case 'kill-container':
                // docker kill container_name
                break;
            case 'network-delay':
                // tc qdisc add dev eth0 root netem delay 100ms
                break;
            case 'cpu-stress':
                // stress --cpu 2 --timeout {$duration}s
                break;
        }
    }
}