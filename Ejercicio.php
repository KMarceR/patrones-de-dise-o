<?php
// Configura la codificación a UTF-8 para manejar acentos
header('Content-Type: text/html; charset=utf-8');

/**
 * =========================================================================
 * EJERCICIO 1: PATRÓN FACTORY (Fábrica)
 * =========================================================================
 */

// 1. Interfaz del "Producto" (Qué métodos debe tener todo personaje)
interface Personaje
{
    public function atacar();
    public function getVelocidad();
}

// 2. "Productos" Concretos (Las clases que implementan la interfaz)
class Esqueleto implements Personaje
{
    public function atacar()
    {
        return "El Esqueleto dispara una flecha!";
    }
    public function getVelocidad()
    {
        return "Velocidad: 10";
    }
}

class Zombi implements Personaje
{
    public function atacar()
    {
        return "El Zombi da un mordisco lento!";
    }
    public function getVelocidad()
    {
        return "Velocidad: 3";
    }
}

// 3. La "Fábrica" (La clase que decide qué objeto crear)
class PersonajeFactory
{
    // El método estático de fábrica. Recibe el criterio (nivel) y devuelve un objeto que cumple con la interfaz Personaje.
    public static function crearPersonaje($nivel)
    {
        if ($nivel == 'facil') {
            return new Esqueleto();
        } elseif ($nivel == 'dificil') {
            return new Zombi();
        } else {
            // Es bueno tener un caso por defecto o lanzar un error
            throw new Exception("Nivel desconocido: $nivel");
        }
    }
}


/**
 * =========================================================================
 * EJERCICIO 2: PATRÓN ADAPTER (Adaptador)
 * =========================================================================
 */

// 1. El "Adaptee" (El sistema viejo que no queremos tocar)
class ArchivoWordW7
{
    public function abrirFormatoW7()
    {
        return "Abriendo documento de Word (versión W7)...";
    }
}

// 2. La Interfaz "Target" (Lo que el sistema nuevo SÍ entiende)
interface ArchivoWindows10
{
    public function abrirFormatoW10();
}

// 3. El "Adaptador"
// Esta clase "traduce" de W7 a W10.
class AdaptadorW7aW10 implements ArchivoWindows10
{

    private $archivoW7;

    // El adaptador envuelve al objeto viejo en su constructor
    public function __construct(ArchivoWordW7 $archivoW7)
    {
        $this->archivoW7 = $archivoW7;
    }

    // Este es el método que el cliente (W10) llamará
    public function abrirFormatoW10()
    {
        echo "(Adaptador traduciendo...) <br>";
        return $this->archivoW7->abrirFormatoW7();
    }
}

// Clase de un archivo nativo de W10 (para ver la diferencia)
class ArchivoWordW10 implements ArchivoWindows10
{
    public function abrirFormatoW10()
    {
        return "Abriendo documento de Word (versión NATIVA W10)...";
    }
}


/**
 * =========================================================================
 * EJERCICIO 3: PATRÓN DECORATOR (Decorador)
 * =========================================================================
 */

// 1. Interfaz "Component" (La base común)
interface PersonajeJuego
{
    public function getNombre();
    public function getAtaqueBase();
}

// 2. "Concrete Component"
class Guerrero implements PersonajeJuego
{
    public function getNombre()
    {
        return "Guerrero";
    }
    public function getAtaqueBase()
    {
        return 10;
    }
}

class Mago implements PersonajeJuego
{
    public function getNombre()
    {
        return "Mago";
    }
    public function getAtaqueBase()
    {
        return 5;
    }
}

// 3. "Decorator" Abstracto
abstract class DecoradorArma implements PersonajeJuego
{
    protected $personaje;

    public function __construct(PersonajeJuego $personaje)
    {
        $this->personaje = $personaje;
    }

    public function getNombre()
    {
        return $this->personaje->getNombre();
    }

    public function getAtaqueBase()
    {
        return $this->personaje->getAtaqueBase();
    }
}

// 4. "Concrete Decorators"
class ConEspada extends DecoradorArma
{
    public function getNombre()
    {
        return $this->personaje->getNombre() . " con Espada";
    }

    public function getAtaqueBase()
    {
        return $this->personaje->getAtaqueBase() + 15;
    }
}

class ConBastonMagico extends DecoradorArma
{
    public function getNombre()
    {
        return $this->personaje->getNombre() . " con Bastón Mágico";
    }

    public function getAtaqueBase()
    {
        return $this->personaje->getAtaqueBase() + 20; // El bastón da más ataque
    }
}


/**
 * =========================================================================
 * EJERCICIO 4: PATRÓN STRATEGY (Estrategia)
 * =========================================================================
 */

// 1. Interfaz "Strategy"
interface FormatoSalida
{
    public function mostrar($mensaje);
}

// 2. "Concrete Strategies"
class SalidaConsola implements FormatoSalida
{
    public function mostrar($mensaje)
    {
        return "<pre>Consola: " . htmlspecialchars($mensaje) . "</pre>";
    }
}

class SalidaJson implements FormatoSalida
{
    public function mostrar($mensaje)
    {
        return "<pre>" . json_encode(['tipo' => 'mensaje', 'contenido' => $mensaje], JSON_PRETTY_PRINT) . "</pre>";
    }
}

class SalidaTxt implements FormatoSalida
{
    public function mostrar($mensaje)
    {
        file_put_contents("mensaje_salida.txt", $mensaje);
        return "<i>Mensaje guardado en 'mensaje_salida.txt'</i>";
    }
}

// 3. El "Context"
class SistemaMensajeria
{
    private $estrategia;

    public function setEstrategia(FormatoSalida $formato)
    {
        $this->estrategia = $formato;
    }

    // El Contexto delega el trabajo a la estrategia que tenga configurada
    public function enviarMensaje($texto)
    {
        if (empty($this->estrategia)) {
            return "Error: No se ha definido una estrategia de salida.";
        }
        return $this->estrategia->mostrar($texto);
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultados de Patrones de Diseño</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            padding: 20px;
            background-color: #f9f9f9;
        }

        h1 {
            color: #333;
            border-bottom: 2px solid #000;
        }

        h2 {
            color: #444;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        pre,
        code {
            background-color: #eee;
            padding: 10px;
            border-radius: 5px;
            display: block;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <h1>Resultados de los Ejercicios de Patrones de Diseño</h1>

    <h2>1. Patrón Factory</h2>
    <?php
    echo "<p>Creando personaje para nivel 'facil':</p>";
    $personajeFacil = PersonajeFactory::crearPersonaje('facil');
    echo "<code>" . $personajeFacil->atacar() . " | " . $personajeFacil->getVelocidad() . "</code>";

    echo "<p>Creando personaje para nivel 'dificil':</p>";
    $personajeDificil = PersonajeFactory::crearPersonaje('dificil');
    echo "<code>" . $personajeDificil->atacar() . " | " . $personajeDificil->getVelocidad() . "</code>";
    ?>

    <h2>2. Patrón Adapter</h2>
    <p>Simulando que Windows 10 abre sus archivos:</p>
    <?php
    // Creamos los objetos
    $archivoNativoW10 = new ArchivoWordW10();
    $archivoViejoW7 = new ArchivoWordW7();

    // Creamos el adaptador para el archivo viejo
    $adaptador = new AdaptadorW7aW10($archivoViejoW7);

    // Para el "Cliente" (Windows 10), ambos son lo mismo (ambos implementan ArchivoWindows10)
    $archivosEnMiEscritorio = [$archivoNativoW10, $adaptador];

    foreach ($archivosEnMiEscritorio as $archivo) {
        echo "<code>" . $archivo->abrirFormatoW10() . "</code>";
    }
    ?>

    <h2>3. Patrón Decorator</h2>
    <?php
    echo "<p>Personajes base:</p>";
    $miGuerrero = new Guerrero();
    echo "<code>" . $miGuerrero->getNombre() . " | Ataque: " . $miGuerrero->getAtaqueBase() . "</code>";

    $miMago = new Mago();
    echo "<code>" . $miMago->getNombre() . " | Ataque: " . $miMago->getAtaqueBase() . "</code>";

    echo "<p>Decorando los personajes:</p>";

    // Envolvemos al guerrero con una espada
    $guerreroConEspada = new ConEspada($miGuerrero);
    echo "<code>" . $guerreroConEspada->getNombre() . " | Ataque: " . $guerreroConEspada->getAtaqueBase() . "</code>";

    // Envolvemos al mago con un bastón
    $magoConBaston = new ConBastonMagico($miMago);
    echo "<code>" . $magoConBaston->getNombre() . " | Ataque: " . $magoConBaston->getAtaqueBase() . "</code>";

    echo "<p>Decorando múltiples veces:</p>";
    $guerreroSuperArmado = new ConEspada($miGuerrero);
    $guerreroSuperArmado = new ConBastonMagico($guerreroSuperArmado); // Le damos un bastón también
    echo "<code>" . $guerreroSuperArmado->getNombre() . " | Ataque: " . $guerreroSuperArmado->getAtaqueBase() . "</code>";
    ?>

    <h2>4. Patrón Strategy</h2>
    <?php
    $miMensaje = "Hola Comadre! Probando el patrón Strategy.";
    echo "<p>Mensaje a enviar: '$miMensaje'</p>";

    // 1. Creamos el contexto
    $sistema = new SistemaMensajeria();

    // 2. Usamos la estrategia de Consola
    echo "<p>Usando estrategia de Consola:</p>";
    $sistema->setEstrategia(new SalidaConsola());
    echo $sistema->enviarMensaje($miMensaje);

    // 3. Cambiamos la estrategia a JSON
    echo "<p>Cambiando a estrategia JSON:</p>";
    $sistema->setEstrategia(new SalidaJson());
    echo $sistema->enviarMensaje($miMensaje);

    // 4. Cambiamos la estrategia a TXT
    echo "<p>Cambiando a estrategia TXT:</p>";
    $sistema->setEstrategia(new SalidaTxt());
    echo $sistema->enviarMensaje($miMensaje);
    ?>

</body>

</html>