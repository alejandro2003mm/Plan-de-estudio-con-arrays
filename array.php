<?php
// Array multidimensional con las materias de cada cuatrimestre
$planDeEstudios = [
    [ // Primer cuatrimestre
        "Inglés I",
        "Química básica",
        "Álgebra lineal",
        "Introducción a la programación",
        "Introducción a las tecnologías de información",
        "Herramientas y ofimáticas",
        "Expresión oral y escrita I"
    ],
    [ // Segundo cuatrimestre
        "Inglés II",
        "Desarrollo humano y valores",
        "Funciones matemáticas",
        "Física",
        "Electricidad y magnetismo",
        "Matemáticas básicas para computación",
        "Arquitectura de computadoras"
    ],
    [ // Tercer cuatrimestre
        "Inglés III",
        "Inteligencia emocional y manejo de conflictos",
        "Cálculo diferencial",
        "Probabilidad y estadística",
        "Programación",
        "Introducción a redes",
        "Mantenimiento a equipo de cómputo"
    ],
    [ // Cuarto cuatrimestre
        "Inglés IV",
        "Habilidades cognitivas y creatividad",
        "Calculo integral",
        "Ingeniería de software",
        "Estructura de datos",
        "Ruteo y conmutación",
        "Estancia I (120 hr)"
    ],
    [ // Quinto cuatrimestre
        "Inglés V",
        "Ética profesional",
        "Matemáticas para ingeniería I",
        "Física para ingeniería",
        "Fundamentos de programación orientada a objetos",
        "Escalamientos de redes",
        "Base de datos"
    ],
    [ // Sexto cuatrimestre
        "Inglés VI",
        "Habilidades gerenciales",
        "Matemáticas para ingeniería II",
        "Sistemas operativos",
        "Programación orientada a objetos",
        "Interconexión de redes",
        "Administración de base de datos"
    ]
];

// Se crea directamente el array asociativo usando las posiciones del array principal
$asociativo = [
    "primerCuatrimestre" => $planDeEstudios[0],
    "segundoCuatrimestre" => $planDeEstudios[1],
    "tercerCuatrimestre" => $planDeEstudios[2],
    "cuartoCuatrimestre" => $planDeEstudios[3],
    "quintoCuatrimestre" => $planDeEstudios[4],
    "sextoCuatrimestre" => $planDeEstudios[5]
];

// Mostrar el plan de estudios
foreach ($asociativo as $cuatrimestre => $materias) {
    echo "<h3>$cuatrimestre</h3>"; // Muestra el nombre del cuatrimestre
    foreach ($materias as $materia) {
        echo "- $materia <br>"; // Muestra cada materia
    }
    echo "<br>"; // Espacio entre cuatrimestres
}
?>
