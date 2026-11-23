-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql107.infinityfree.com
-- Tiempo de generación: 23-11-2026 a las 09:24:54
-- Versión del servidor: 11.4.14-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_43337717_lumina`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Anillos', 'Diseños contemporáneos para acompañar cada gesto con luz y elegancia.'),
(2, 'Collares', 'Piezas delicadas que iluminan el escote con detalles serenos y atemporales.'),
(3, 'Aretes', 'Destellos ligeros que enmarcan el rostro con formas delicadas y luminosas.'),
(4, 'Brazaletes', 'Líneas envolventes y acabados luminosos para llevar una presencia sutil en la muñeca.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `checkout_intentos`
--

CREATE TABLE `checkout_intentos` (
  `token` char(36) NOT NULL,
  `id_pedido` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `checkout_intentos`
--

INSERT INTO `checkout_intentos` (`token`, `id_pedido`) VALUES
('0805711c-ee49-4f53-a486-5c3a11155080', 1),
('877b789a-9e4c-4c87-a85d-1a8c40ce39d6', 2),
('6e5659d4-b05f-4a37-ae9c-bb37e88932fe', 3),
('f61ce285-864d-47a6-8476-bc9b2e8d8b63', 4),
('8ae993d4-5212-4428-8144-5a8b5ee2a444', 5),
('ca254132-be7c-4a56-ba65-1c888e296949', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `id_usuario`, `nombre`, `correo`, `telefono`, `fecha_registro`) VALUES
(1, 1, 'Ceo Lumina', 'director@lumina.com', '+593 98 765 4321', '2026-11-22 02:04:29'),
(2, 2, 'Zahid Zambrano', 'zahidzambrano@lumina.com', '+593 99 999 9999', '2026-11-22 02:06:31'),
(3, 3, 'José Rosado', 'joserosado@lumina.com', '+593 88 888 8888', '2026-11-22 02:07:46'),
(4, 4, 'Camila Andrade', 'camila.andrade@example.com', NULL, '2026-11-22 23:18:49'),
(5, 5, 'Mateo Salazar', 'mateo.salazar@example.com', NULL, '2026-11-22 23:23:54'),
(6, 6, 'Valentina Cedeño', 'valentina.cedeno@example.com', '+593 99 999 9999', '2026-11-23 07:52:17'),
(7, 7, 'Edgar Parker', 'thanostalgico@example.com', NULL, '2026-11-23 07:55:29'),
(8, 8, 'Isabella Torres', 'isabella.torres@example.com', NULL, '2026-11-23 08:04:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_inventario`
--

CREATE TABLE `compras_inventario` (
  `id` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `id_movimiento` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `costo_unitario` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha_compra` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Volcado de datos para la tabla `compras_inventario`
--

INSERT INTO `compras_inventario` (`id`, `id_producto`, `id_movimiento`, `cantidad`, `costo_unitario`, `total`, `fecha_compra`) VALUES
(1, 1, 1, 8, '22.00', '176.00', '2026-11-22 19:23:47'),
(2, 2, 2, 10, '20.00', '200.00', '2026-11-22 19:24:00'),
(3, 3, 3, 6, '25.00', '150.00', '2026-11-22 19:24:02'),
(4, 4, 4, 7, '22.00', '154.00', '2026-11-22 19:24:05'),
(5, 5, 5, 4, '28.00', '112.00', '2026-11-22 19:24:07'),
(6, 6, 6, 6, '32.00', '192.00', '2026-11-22 19:24:09'),
(7, 7, 7, 8, '30.00', '240.00', '2026-11-22 19:24:11'),
(8, 8, 8, 5, '31.00', '155.00', '2026-11-22 19:24:13'),
(9, 9, 9, 4, '35.00', '140.00', '2026-11-22 19:24:16'),
(10, 10, 10, 3, '38.00', '114.00', '2026-11-22 19:24:18'),
(11, 11, 11, 10, '18.00', '180.00', '2026-11-22 19:24:20'),
(12, 12, 12, 7, '20.00', '140.00', '2026-11-22 19:24:22'),
(13, 13, 13, 6, '23.00', '138.00', '2026-11-22 19:24:24'),
(14, 14, 14, 8, '21.00', '168.00', '2026-11-22 19:24:26'),
(15, 15, 15, 2, '26.00', '52.00', '2026-11-22 19:24:28'),
(16, 16, 16, 1, '30.00', '30.00', '2026-11-22 19:24:30'),
(17, 16, 19, 1, '30.00', '30.00', '2026-11-22 23:30:11'),
(18, 16, 21, 3, '90.00', '270.00', '2026-11-22 23:31:26'),
(19, 15, 22, 2, '26.00', '52.00', '2026-11-22 23:33:04'),
(20, 18, 23, 3, '38.00', '114.00', '2026-11-22 23:33:30'),
(21, 6, 24, 2, '32.00', '64.00', '2026-11-22 23:44:00'),
(22, 6, 25, 2, '32.00', '64.00', '2026-11-22 23:44:18'),
(23, 13, 26, 3, '23.00', '69.00', '2026-11-22 23:44:40'),
(24, 2, 27, 5, '10.00', '50.00', '2026-11-23 02:18:50'),
(25, 11, 28, 4, '9.99', '39.96', '2026-11-23 02:19:02'),
(26, 14, 29, 3, '8.00', '24.00', '2026-11-23 02:19:29'),
(27, 10, 30, 3, '3.00', '9.00', '2026-11-23 02:20:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedidos`
--

CREATE TABLE `detalle_pedidos` (
  `id` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_pedidos`
--

INSERT INTO `detalle_pedidos` (`id`, `id_pedido`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 5, 2, '59.99'),
(2, 1, 16, 1, '62.99'),
(3, 1, 14, 3, '44.99'),
(4, 1, 10, 3, '79.99'),
(5, 2, 11, 4, '39.99'),
(6, 2, 16, 1, '62.99'),
(7, 2, 6, 4, '69.99'),
(8, 3, 2, 5, '44.99'),
(9, 3, 13, 3, '46.99'),
(10, 3, 15, 2, '54.99'),
(11, 3, 3, 4, '54.99'),
(12, 4, 1, 2, '49.99'),
(13, 4, 16, 2, '62.99'),
(14, 4, 12, 2, '42.99'),
(15, 4, 8, 2, '67.99'),
(16, 5, 9, 2, '74.99'),
(17, 5, 6, 2, '69.99'),
(18, 5, 8, 3, '67.99'),
(19, 5, 10, 1, '79.99'),
(20, 6, 11, 4, '39.99'),
(21, 6, 2, 4, '44.99'),
(22, 6, 4, 3, '47.99'),
(23, 6, 14, 1, '44.99');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_financieros`
--

CREATE TABLE `movimientos_financieros` (
  `id` int(11) NOT NULL,
  `tipo` enum('Ingreso','Gasto') NOT NULL,
  `concepto` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_pedido` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos_financieros`
--

INSERT INTO `movimientos_financieros` (`id`, `tipo`, `concepto`, `monto`, `fecha_movimiento`, `id_pedido`) VALUES
(1, 'Gasto', 'Compra de inventario: Anillo Aurora', '176.00', '2026-11-22 19:23:47', NULL),
(2, 'Gasto', 'Compra de inventario: Anillo Luna', '200.00', '2026-11-22 19:24:00', NULL),
(3, 'Gasto', 'Compra de inventario: Anillo Horizonte', '150.00', '2026-11-22 19:24:02', NULL),
(4, 'Gasto', 'Compra de inventario: Anillo Celeste', '154.00', '2026-11-22 19:24:05', NULL),
(5, 'Gasto', 'Compra de inventario: Anillo Eclipse', '112.00', '2026-11-22 19:24:07', NULL),
(6, 'Gasto', 'Compra de inventario: Collar Aura', '192.00', '2026-11-22 19:24:09', NULL),
(7, 'Gasto', 'Compra de inventario: Collar Estrella', '240.00', '2026-11-22 19:24:11', NULL),
(8, 'Gasto', 'Compra de inventario: Collar Alba', '155.00', '2026-11-22 19:24:13', NULL),
(9, 'Gasto', 'Compra de inventario: Collar Serenidad', '140.00', '2026-11-22 19:24:16', NULL),
(10, 'Gasto', 'Compra de inventario: Collar Constelación', '114.00', '2026-11-22 19:24:18', NULL),
(11, 'Gasto', 'Compra de inventario: Aretes Celeste', '180.00', '2026-11-22 19:24:20', NULL),
(12, 'Gasto', 'Compra de inventario: Aretes Destello', '140.00', '2026-11-22 19:24:22', NULL),
(13, 'Gasto', 'Compra de inventario: Aretes Nácar', '138.00', '2026-11-22 19:24:24', NULL),
(14, 'Gasto', 'Compra de inventario: Aretes Sol', '168.00', '2026-11-22 19:24:26', NULL),
(15, 'Gasto', 'Compra de inventario: Brazalete Brisa', '52.00', '2026-11-22 19:24:28', NULL),
(16, 'Gasto', 'Compra de inventario: Brazalete Áureo', '30.00', '2026-11-22 19:24:30', NULL),
(17, 'Ingreso', 'Venta del pedido #3', '695.86', '2026-11-22 23:27:50', 3),
(18, 'Ingreso', 'Venta del pedido #2', '502.91', '2026-11-22 23:27:56', 2),
(19, 'Gasto', 'Compra de inventario: Brazalete Áureo', '30.00', '2026-11-22 23:30:11', NULL),
(20, 'Ingreso', 'Venta del pedido #1', '557.91', '2026-11-22 23:30:19', 1),
(21, 'Gasto', 'Compra de inventario: Brazalete Áureo', '270.00', '2026-11-22 23:31:26', NULL),
(22, 'Gasto', 'Compra de inventario: Brazalete Brisa', '52.00', '2026-11-22 23:33:04', NULL),
(23, 'Gasto', 'Compra de inventario: Collar Estrella Boreal', '114.00', '2026-11-22 23:33:30', NULL),
(24, 'Gasto', 'Compra de inventario: Collar Aura', '64.00', '2026-11-22 23:44:00', NULL),
(25, 'Gasto', 'Compra de inventario: Collar Aura', '64.00', '2026-11-22 23:44:18', NULL),
(26, 'Gasto', 'Compra de inventario: Aretes Nácar', '69.00', '2026-11-22 23:44:40', NULL),
(27, 'Gasto', 'Compra de inventario: Anillo Luna', '50.00', '2026-11-23 02:18:50', NULL),
(28, 'Gasto', 'Compra de inventario: Aretes Celeste', '39.96', '2026-11-23 02:19:02', NULL),
(29, 'Gasto', 'Compra de inventario: Aretes Sol', '24.00', '2026-11-23 02:19:29', NULL),
(30, 'Gasto', 'Compra de inventario: Collar Constelación', '9.00', '2026-11-23 02:20:01', NULL),
(31, 'Ingreso', 'Venta del pedido #4', '447.92', '2026-11-23 08:00:09', 4),
(32, 'Ingreso', 'Venta del pedido #5', '573.92', '2026-11-23 08:00:11', 5),
(33, 'Ingreso', 'Venta del pedido #6', '528.88', '2026-11-23 08:08:15', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('Pendiente','Confirmado','Entregado','Cancelado') NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `id_cliente`, `fecha_pedido`, `estado`) VALUES
(1, 4, '2026-11-22 23:20:52', 'Entregado'),
(2, 4, '2026-11-22 23:22:46', 'Entregado'),
(3, 5, '2026-11-22 23:25:16', 'Entregado'),
(4, 6, '2026-11-23 07:54:07', 'Entregado'),
(5, 7, '2026-11-23 07:57:16', 'Entregado'),
(6, 8, '2026-11-23 08:06:44', 'Confirmado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen` varchar(255) DEFAULT NULL,
  `id_categoria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `description`, `precio`, `stock`, `imagen`, `id_categoria`) VALUES
(1, 'Anillo Aurora', 'Un destello cálido inspirado en la primera luz del día. Su piedra color champaña y acabado dorado aportan elegancia serena a cualquier ocasión.', '49.99', 6, 'productos/gBUAGbxgJwlEggl8exXX72koPgjA9Hw80oEKhPxC.png', 1),
(2, 'Anillo Luna', 'Una pieza delicada de acabado plateado y motivo lunar. Su brillo discreto acompaña tanto los momentos cotidianos como las celebraciones.', '44.99', 6, 'productos/e9FoqOTElGwQYAy3puZFUQ6LhRcGtajskrcryEci.png', 1),
(3, 'Anillo Horizonte', 'Líneas limpias y piedras alineadas que evocan la luz sobre el horizonte. Un diseño contemporáneo de presencia equilibrada.', '54.99', 2, 'productos/BBcsgnLiiCFhjy7izVPGCmSVFQXqdCkuhvAwtopH.png', 1),
(4, 'Anillo Celeste', 'Una gema azul claro aporta frescura a este anillo de silueta mínima. Ligero, luminoso y fácil de combinar.', '47.99', 4, 'productos/ZUPLlAmVq49cs9KInIGbvTNOLhtoe7iFXo6MMxg7.png', 1),
(5, 'Anillo Eclipse', 'El contraste de una piedra oscura con destellos champaña crea una pieza intensa y elegante para ocasiones especiales.', '59.99', 2, 'productos/yfABcpdpPbKrXzvbpSIY9vNTFYnC6uTiYRs7ptcd.png', 1),
(6, 'Collar Aura', 'Cadena fina y gema color champaña en forma de gota. Una pieza serena que concentra la luz cerca del corazón.', '69.99', 4, 'productos/4b67vevKItIrww9vZsyTvbCbce41B7O0GtSzeAjf.png', 2),
(7, 'Collar Estrella', 'Un pequeño destello estelar sobre una cadena delicada. Diseñado para acompañar el día con una luz sutil.', '64.99', 8, 'productos/r2ZWbBODCZMU1RdcVOwnvm1ZUj4PMIJIpwa2MZCI.png', 2),
(8, 'Collar Alba', 'Inspirado en el comienzo de un nuevo día, combina un motivo solar con proporciones delicadas y elegantes.', '67.99', 0, 'productos/EJi6cS043MMFvKhFC1VXlrAZvXjTyLaJatfgOVjh.png', 2),
(9, 'Collar Serenidad', 'El nácar y el dorado se encuentran en una silueta alargada. Una pieza suave, luminosa y atemporal.', '74.99', 2, 'productos/7izgd7lXSXb7T2car5AP7Qi1obKhxpjWYRGxPUIs.png', 2),
(10, 'Collar Constelación', 'Tres puntos de luz forman una constelación mínima sobre cadenas doradas. Serie corta para quienes buscan una pieza especial.', '79.99', 2, 'productos/g5WpxnZP3EEFN39nYHta2ycds3eJo7fvbNCr4AaT.png', 2),
(11, 'Aretes Celeste', 'Gemas azul cielo en un formato ligero y refinado. Un toque de color sereno para iluminar el rostro.', '39.99', 6, 'productos/PxvucZxcOwn9hHbRAyH4tGKWhSdy2BRh1NR4PoKV.png', 3),
(12, 'Aretes Destello', 'Dos piedras brillantes suspendidas en un diseño dorado y delicado. Movimiento y luz en cada gesto.', '42.99', 5, 'productos/duIY89LqkIJbCWLaZsUc3meeIaGDOzzZFMRW2DnG.png', 3),
(13, 'Aretes Nácar', 'Aros dorados con colgantes de nácar. Su brillo suave aporta elegancia natural y una presencia ligera.', '46.99', 6, 'productos/DXOvx7v4ToPK5VtD1IOhaTyWIn3wDrvaW7YwNE85.png', 3),
(14, 'Aretes Sol', 'Motivos solares con piedras color champaña. Una pieza radiante que equilibra carácter y sutileza.', '44.99', 7, 'productos/lyAvgxWxrw8kPoh8xin7IHsNPGVJCHSiGIFeR32Q.png', 3),
(15, 'Brazalete Brisa', 'Edición limitada. Brazalete abierto con hojas delicadas y líneas ligeras, inspirado en el movimiento sereno de la brisa.', '54.99', 2, 'productos/ARYycpm0jH4cQdIcdyyVqBpgHHgkIuv6QhXi6I2R.png', 4),
(16, 'Brazalete Áureo', 'Casi agotado. Brazalete escultórico de acabado dorado y forma envolvente, pensado para destacar con elegancia.', '62.99', 1, 'productos/UNlJGu9Zp49rYKQQvDKzCpx4K4AAGRE6lqqZAYmF.png', 4),
(17, 'Brazalete Infinito', 'Actualmente agotado. Cadena fina con símbolo infinito y pequeños destellos, una pieza dedicada a los vínculos que permanecen.', '59.99', 0, 'productos/4jWuQOKwS5mAq3QigLMmkHmaFN6DATcau40LKBVM.png', 4),
(18, 'Collar Estrella Boreal', 'Elegante collar de acero inoxidable con acabado dorado y colgante en forma de estrella, decorado con pequeños cristales brillantes. Su diseño delicado y moderno es ideal para ocasiones especiales o para complementar un estilo sofisticado.', '54.99', 3, 'productos/YnzgbzXg5lsENMCv6exOvJMTiVN5di55sEIVUqyT.png', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'Administrador'),
(3, 'Cliente'),
(2, 'Empleado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `contrasena`, `id_rol`) VALUES
(1, 'Ceo Lumina', 'director@lumina.com', '$2y$12$wVtFB6S8QmmI6fAtbBCozOmUZAoAFU9C.I5x1LbKmS7Bf4JQyV/xO', 1),
(2, 'Zahid Zambrano', 'zahidzambrano@lumina.com', '$2y$12$UyynKKX0QiwJkVWmY.wJN.5dSw9erMfjqOkpcp3HxZ2HvYvR3sABK', 3),
(3, 'José Rosado', 'joserosado@lumina.com', '$2y$12$taBy.CXasPJ4ltqMguHcEucnwnIXjkDhcwBIyJOXyhbkzmCFfLoDC', 2),
(4, 'Camila Andrade', 'camila.andrade@example.com', '$2y$12$eLU5bOyTNxFHyQPH6XBuk.hvcZUlaJhyPxUSOaMBpSWbjGquRyA6q', 3),
(5, 'Mateo Salazar', 'mateo.salazar@example.com', '$2y$12$luiP0ZRM20AYSkZ2ecg8gOgoq.d7qirDlcs.eEjW7To8VRtVvOhYC', 3),
(6, 'Valentina Cedeño', 'valentina.cedeno@example.com', '$2y$12$7RND7pT9XJlXVu9oslo1n.NZTCJD38o2WpyDg26kvL5XakuOL0q6K', 3),
(7, 'Edgar Parker', 'thanostalgico@example.com', '$2y$12$Rb/wmbNeOH8PUFuV2Z3gLuqi.Grudc7P7ap2leXSn69V/UERFTtRW', 3),
(8, 'Isabella Torres', 'isabella.torres@example.com', '$2y$12$ADoVaBjwPLT0dnPMjYNjj.lw5a4umj1GnQaQW1EMFxiSWbtGKo3y2', 3);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `checkout_intentos`
--
ALTER TABLE `checkout_intentos`
  ADD PRIMARY KEY (`token`),
  ADD KEY `checkout_intentos_id_pedido_foreign` (`id_pedido`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_clientes_id_usuario` (`id_usuario`);

--
-- Indices de la tabla `compras_inventario`
--
ALTER TABLE `compras_inventario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_compra_movimiento` (`id_movimiento`),
  ADD KEY `fk_compra_producto` (`id_producto`);

--
-- Indices de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_pedido` (`id_pedido`,`id_producto`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos_financieros`
--
ALTER TABLE `movimientos_financieros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pedido` (`id_pedido`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `compras_inventario`
--
ALTER TABLE `compras_inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimientos_financieros`
--
ALTER TABLE `movimientos_financieros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `checkout_intentos`
--
ALTER TABLE `checkout_intentos`
  ADD CONSTRAINT `checkout_intentos_id_pedido_foreign` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`);

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `fk_clientes_id_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `compras_inventario`
--
ALTER TABLE `compras_inventario`
  ADD CONSTRAINT `fk_compra_movimiento` FOREIGN KEY (`id_movimiento`) REFERENCES `movimientos_financieros` (`id`),
  ADD CONSTRAINT `fk_compra_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD CONSTRAINT `detalle_pedidos_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `detalle_pedidos_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `movimientos_financieros`
--
ALTER TABLE `movimientos_financieros`
  ADD CONSTRAINT `movimientos_financieros_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
