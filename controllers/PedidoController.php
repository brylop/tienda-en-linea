<?php
require_once 'models/Pedido.php';
require_once 'models/Configuracion.php'; // IMPORTANTE: Añadir esto

class PedidoController {
    
    // ... (Los otros métodos hacer, add, confirmado, mis_pedidos, detalle se quedan igual) ...
    // Para ahorrar espacio, solo pongo los métodos que cambian o son necesarios, 
    // pero TÚ MANTÉN EL ARCHIVO COMPLETO COMO ESTABA, solo cambia 'factura'.
    
    // TE PASO EL CONTROLADOR COMPLETO PARA EVITAR ERRORES:
    
    public function hacer(){
        if(!isset($_SESSION['identity'])){
            header("Location:".base_url."usuario/login");
        }else{
            require_once 'views/pedido/hacer.php';
        }
    }

    public function add(){
        if(isset($_SESSION['identity'])){
            $provincia = isset($_POST['provincia']) ? $_POST['provincia'] : false;
            $localidad = isset($_POST['localidad']) ? $_POST['localidad'] : false;
            $direccion = isset($_POST['direccion']) ? $_POST['direccion'] : false;
            $metodo_pago = isset($_POST['metodo_pago']) ? $_POST['metodo_pago'] : 'No especificado';
            
            $stats = Utils::statsCarrito();
            $coste = $stats['total_con_descuento'];
            
            if($provincia && $localidad && $direccion){
                $pedido = new Pedido();
                $pedido->setUsuario_id($_SESSION['identity']->id);
                $pedido->setProvincia($provincia);
                $pedido->setLocalidad($localidad);
                $pedido->setDireccion($direccion);
                $pedido->setCoste($coste);
                $pedido->setCosteEnvio( ($coste >= 200) ? 0 : 10 ); // Lógica simple envío
                $pedido->setMetodoPago($metodo_pago);
                
                $save = $pedido->save();
                $save_linea = $pedido->save_linea();
                
                if($save && $save_linea){
                    $_SESSION['pedido'] = "complete";
                    unset($_SESSION['carrito']);
                    unset($_SESSION['cupon']);
                    header("Location:".base_url."pedido/confirmado");
                }else{
                    $_SESSION['pedido'] = "failed";
                    header("Location:".base_url."pedido/hacer");
                }
            }else{
                $_SESSION['pedido'] = "failed";
                header("Location:".base_url."pedido/hacer");
            }
        }else{
            header("Location:".base_url);
        }
    }

    public function confirmado(){
        if(isset($_SESSION['identity'])){
            $identity = $_SESSION['identity'];
            $pedido = new Pedido();
            $pedido->setUsuario_id($identity->id);
            $pedido = $pedido->getOneByUser();
            $pedido_productos = new Pedido();
            $productos = $pedido_productos->getProductosByPedido($pedido->id);
        }
        require_once 'views/pedido/confirmado.php';
    }

    public function mis_pedidos(){
        Utils::isAdmin();
        if(isset($_SESSION['identity'])){
            $usuario_id = $_SESSION['identity']->id;
            $pedido = new Pedido();
            $pedido->setUsuario_id($usuario_id);
            $pedidos = $pedido->getAllByUser();
            require_once 'views/pedido/mis_pedidos.php';
        }else{
            header("Location:".base_url."usuario/login");
        }
    }

    public function detalle(){
        if(isset($_SESSION['identity'])){
            if(isset($_GET['id'])){
                $id = $_GET['id'];
                $pedido = new Pedido();
                $pedido->setId($id);
                $pedido = $pedido->getOne();
                $pedido_productos = new Pedido();
                $productos = $pedido_productos->getProductosByPedido($id);
                require_once 'views/pedido/detalle.php';
            }else{
                header("Location:".base_url."pedido/mis_pedidos");
            }
        }else{
            header("Location:".base_url."usuario/login");
        }
    }

    // --- FACTURA CON DATOS DE CONFIGURACIÓN ---
    public function factura(){
        Utils::isAdmin();
        if(isset($_SESSION['identity'])){
            if(isset($_GET['id'])){
                $id = $_GET['id'];
                
                // 1. Datos del Pedido
                $pedido = new Pedido();
                $pedido->setId($id);
                $pedido = $pedido->getOne();
                
                // 2. Productos del Pedido
                $pedido_productos = new Pedido();
                $productos = $pedido_productos->getProductosByPedido($id);
                
                // 3. Datos de la Empresa (Configuración)
                $confModel = new Configuracion();
                $empresa = $confModel->getAll(); // Objeto con nombre_empresa, ruc, logo...

                require_once 'views/pedido/factura.php';
            }
        }else{
            header("Location:".base_url);
        }
    }
    // ------------------------------------------

    public function gestion(){
        Utils::isAdmin();
        $gestion = true;
        $pedido = new Pedido();
        
        if(isset($_POST['busquedaId']) && !empty($_POST['busquedaId'])){
            $pedidos = $pedido->getById($_POST['busquedaId']);
        } elseif(isset($_POST['filtroEstado']) && $_POST['filtroEstado'] != ''){
            $pedidos = $pedido->getByStatus($_POST['filtroEstado']);
        } else {
            $pedidos = $pedido->getAll();
        }
        
        require_once 'views/pedido/mis_pedidos.php';
    }

    public function estado(){
        Utils::isAdmin();
        if(isset($_POST['pedido_id']) && isset($_POST['estado'])){
            $id = $_POST['pedido_id'];
            $estado = $_POST['estado'];
            $pedido = new Pedido();
            $pedido->setId($id);
            $pedido->setEstado($estado);
            $pedido->edit();
            header("Location:".base_url.'pedido/detalle?id='.$id);
        }else{
            header("Location:".base_url);
        }
    }

    public function cancelar(){
        if(isset($_SESSION['identity']) && isset($_GET['id'])){
            $id = $_GET['id'];
            $pedido = new Pedido();
            $pedido->setId($id);
            $ped = $pedido->getOne();
            
            if($ped->usuario_id == $_SESSION['identity']->id || isset($_SESSION['admin'])){
                if($ped->estado == 'confirm'){
                    $pedido->cancelar();
                }
            }
            header("Location:".base_url.'pedido/detalle?id='.$id);
        }else{
            header("Location:".base_url);
        }
    }

    public function exportar(){
        Utils::isAdmin();
        while (ob_get_level()) { ob_end_clean(); }
        $filename = "pedidos_" . date('Y-m-d') . ".csv";
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');
        fputs($output, $bom =(chr(0xEF) . chr(0xBB) . chr(0xBF)));
        fputcsv($output, array('ID Pedido', 'Usuario ID', 'Provincia', 'Ciudad', 'Direccion', 'Coste Total', 'Coste Envio', 'Metodo Pago', 'Estado', 'Fecha', 'Hora'));
        $pedido = new Pedido();
        $pedidos = $pedido->getAll();
        while($fila = $pedidos->fetch_assoc()){
            fputcsv($output, $fila);
        }
        fclose($output);
        exit();
    }
}