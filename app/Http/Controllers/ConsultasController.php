<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;

class ConsultasController extends Controller
{
    // Método para insertar datos de prueba
    public function insertarDatosPrueba()
    {
        // Insertar usuarios
        $usuarios = [
            ['nombre' => 'Roberto García', 'email' => 'roberto@email.com'],
            ['nombre' => 'Maria Rodriguez', 'email' => 'maria@email.com'],
            ['nombre' => 'Carlos López', 'email' => 'carlos@email.com'],
            ['nombre' => 'Rosa Martínez', 'email' => 'rosa@email.com'],
            ['nombre' => 'Juan Pérez', 'email' => 'juan@email.com'],
        ];

        foreach ($usuarios as $usuarioData) {
            Usuario::create($usuarioData);
        }

        // Insertar pedidos
        $pedidos = [
            ['usuario_id' => 1, 'total' => 150.50, 'producto' => 'Laptop', 'cantidad' => 1],
            ['usuario_id' => 1, 'total' => 75.25, 'producto' => 'Mouse', 'cantidad' => 2],
            ['usuario_id' => 2, 'total' => 200.00, 'producto' => 'Tablet', 'cantidad' => 1],
            ['usuario_id' => 2, 'total' => 120.75, 'producto' => 'Teclado', 'cantidad' => 1],
            ['usuario_id' => 3, 'total' => 300.00, 'producto' => 'Monitor', 'cantidad' => 1],
            ['usuario_id' => 4, 'total' => 80.00, 'producto' => 'Auriculares', 'cantidad' => 1],
            ['usuario_id' => 5, 'total' => 180.50, 'producto' => 'Impresora', 'cantidad' => 1],
            ['usuario_id' => 5, 'total' => 95.30, 'producto' => 'Webcam', 'cantidad' => 1],
        ];

        foreach ($pedidos as $pedidoData) {
            Pedido::create($pedidoData);
        }

        return "Datos de prueba insertados correctamente";
    }

    // 1. Recupera todos los pedidos asociados al usuario con ID 2
    public function pedidosUsuario2()
    {
        $pedidos = Pedido::where('usuario_id', 2)->get();
        return $pedidos;
    }

    // 2. Información detallada de pedidos con nombre y email de usuarios
    public function pedidosConUsuarios()
    {
        $pedidos = Pedido::with('usuario')->get();
        return $pedidos;
    }

    // 3. Pedidos con total entre $100 y $250
    public function pedidosRango100a250()
    {
        $pedidos = Pedido::whereBetween('total', [100, 250])->get();
        return $pedidos;
    }

    // 4. Usuarios cuyos nombres comienzan con "R"
    public function usuariosConR()
    {
        $usuarios = Usuario::where('nombre', 'LIKE', 'R%')->get();
        return $usuarios;
    }

    // 5. Total de pedidos para el usuario con ID 5
    public function totalPedidosUsuario5()
    {
        $total = Pedido::where('usuario_id', 5)->count();
        return "Total de pedidos del usuario 5: " . $total;
    }

    // 6. Pedidos con información de usuarios, ordenados por total descendente
    public function pedidosOrdenados()
    {
        $pedidos = Pedido::with('usuario')
            ->orderBy('total', 'DESC')
            ->get();
        return $pedidos;
    }

    // 7. Suma total de todos los pedidos
    public function sumaTotalPedidos()
    {
        $sumaTotal = Pedido::sum('total');
        return "Suma total de todos los pedidos: $" . $sumaTotal;
    }

    // 8. Pedido más económico con nombre del usuario
    public function pedidoMasEconomico()
    {
        $pedido = Pedido::with('usuario')
            ->orderBy('total', 'ASC')
            ->first();
        return $pedido;
    }

    // 9. Producto, cantidad y total agrupados por usuario
    public function pedidosAgrupadosPorUsuario()
    {
        $resultado = DB::table('pedidos')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->select('usuarios.nombre', 'pedidos.producto', 'pedidos.cantidad', 'pedidos.total')
            ->orderBy('usuarios.nombre')
            ->get();
        return $resultado;
    }
}