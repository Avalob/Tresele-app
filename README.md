# Tresele ERP

![Pantallazo Dashboard](inicio.png)
![Pantallazo Dashboard](index.png)


Aplicación web ERP en producción para la gestión integral de la empresa familiar Tresele (Alcalá de Henares). Centraliza y digitaliza la gestión de clientes, citas, prendas, cobros, alumnos, matrículas, clases, empleados y colaboraciones externas. Actualmente está en uso real por el equipo de Tresele.

---

## 📑 Tabla de Contenidos
1. [📝 Descripción General](#descripción-general)
2. [✨ Características Principales](#características-principales)
3. [📁 Estructura del Proyecto](#estructura-del-proyecto)
4. [⚙️ Instalación y Configuración](#instalación-y-configuración)
5. [🛠️ Tecnologías Utilizadas](#tecnologías-utilizadas)
6. [📦 Módulos y Detalles](#módulos-y-detalles)
7. [🔒 Seguridad](#seguridad)
8. [🚀 Despliegue](#despliegue)
9. [🌱 Mejoras Futuras](#mejoras-futuras)
10. [📄 Licencia](#licencia)

---

## 📝 Descripción General
Tresele ERP es una solución web personalizada para digitalizar y optimizar todos los procesos internos de la empresa, eliminando la gestión manual en papel y facilitando el acceso a la información histórica. Permite la gestión eficiente de la escuela de patronaje, el atelier de alta costura y la colaboración con diseñadores externos.

## ✨ Características Principales
- 👥 Gestión de clientes, productos, citas y pagos (atelier)
- 🎓 Gestión de alumnos, matrículas, clases, asistencias y recuperaciones (escuela)
- 🧑‍💼 Control de empleados y roles de usuario
- 🎨 Módulo de colaboraciones externas (diseñador Llop)
- 📊 Panel de inicio con estadísticas y gráficas en tiempo real
- 📅 Calendarios interactivos para citas y pedidos
- 🔔 Notificaciones visuales y validación de acciones
- 🔐 Acceso seguro y controlado por roles

## 📁 Estructura del Proyecto
- `assets/` — Recursos estáticos (CSS, JS, imágenes)
- `config/` — Configuración de base de datos y autenticación
- `controllers/` — Lógica de negocio y controladores de cada módulo
- `models/` — Modelos de datos y acceso a la base de datos
- `views/` — Vistas y formularios para cada módulo
- `index.php`, `login.php`, `logout.php` — Entradas principales de la aplicación

## ⚙️ Instalación y Configuración
1. Clona el repositorio y coloca los archivos en tu servidor web.
2. Copia `config/database.example.php` a `config/database.php` y añade tus datos de conexión.
3. Haz lo mismo con `config/auth.php` si es necesario.
4. Importa el archivo SQL de ejemplo para crear la estructura de la base de datos.
5. Accede a la aplicación desde tu navegador.

## 🛠️ Tecnologías Utilizadas
- **Backend:** PHP 7.2
- **Base de datos:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Librerías:** FullCalendar, SweetAlert2, ApexCharts, OverlayScrollbars
- **Herramientas:** phpMyAdmin, Hostinger

## 📦 Módulos y Detalles
### 🎓 Escuela
- Gestión de alumnos, matrículas, clases, asistencias y recuperaciones.
- Control de pagos y bonos de clases.
- Historial detallado de cada alumno.
- Calendario de clases y asistencias.

### 🧵 Atelier
- Gestión de clientes, productos (prendas), citas y pagos.
- Calendario de citas y vinculación con productos.
- Control de estados de prendas y pagos parciales.
- Fichas detalladas de clientes y productos.

### 🎨 Colaboración con Diseñador (Llop)
- Gestión de prendas confeccionadas para el diseñador externo.
- Pedidos individuales por prenda, con fechas y estados.
- Galería de imágenes técnicas y fichas técnicas editables.
- Calendario de entregas y seguimiento de pedidos.

### 🧑‍💼 Empleados y Usuarios
- Control de acceso y roles (administrador/usuario estándar).
- Gestión de empleados y permisos.

### 📊 Panel de Inicio (Dashboard)
- Estadísticas en tiempo real: alumnos activos, prendas entregadas, pagos, etc.
- Gráficas interactivas para análisis de actividad y evolución.

## 🔒 Seguridad
- Autenticación obligatoria y control de sesiones.
- Contraseñas cifradas y requisitos de seguridad.
- Validación y saneamiento de datos en formularios.
- Control de permisos según rol.
- Copias de seguridad automáticas.
- Cumplimiento de LOPD y RGPD.

## 🚀 Despliegue
La aplicación está desplegada y en uso real en: [https://treseleapp.es/](https://treseleapp.es/)

## 🌱 Mejoras Futuras
- Notificaciones automáticas por email/SMS
- Generación de facturas y descargables
- Exportación de informes a PDF/Excel
- Login en dos pasos
- Módulo de cursos y workshops
- Gestión de ingresos y gastos
- Inventario de compras
- Aplicación móvil

## 📄 Licencia
Proyecto privado en uso real. Para más información o colaboración, contactar con el equipo de Tresele.

---

# revicion tresele

## Configuración

1. Copia el archivo `config/database.example.php` a `config/database.php` y coloca tus datos de conexión.
2. Haz lo mismo con `config/auth.php` si es necesario.
3. No subas tus archivos de configuración reales al repositorio.

RESUMEN
•	Castellano:
Este proyecto presenta el desarrollo de una aplicación web ERP para la empresa familiar Tresele , situada en Alcalá de Henares. La herramienta digitaliza y centraliza la gestión de clientes, citas, prendas, cobros y otros datos relevantes, abarcando tanto la escuela de patronaje como el atelier de alta costura. El objetivo principal es optimizar los procesos internos, eliminar la gestión manual en papel y facilitar el acceso a la información histórica para mejorar la toma de decisiones. La plataforma es accesible desde cualquier dispositivo y permite a los usuarios gestionar de forma eficiente todas las áreas de la empresa, incluyendo el control de matrículas, asistencias, pagos y generación de informes. La implantación de esta solución supone una mejora significativa en la organización, productividad y capacidad de análisis de Tresele.

•	Inglés:
This project presents the development of a web-based ERP application for the family business Tresele, located in Alcalá de Henares. The tool digitizes and centralizes the management of clients, appointments, garments, payments, and other relevant data, covering both the pattern-making school and the haute couture atelier. The main objective is to optimize internal processes, eliminate manual paper management, and facilitate access to historical information to improve decision-making. The platform is accessible from any device and allows users to efficiently manage all company areas, including enrollment control, attendance, payments, and report generation. The implementation of this solution represents a significant improvement in Tresele’s organization, productivity, and analytical capacity.






INDICE

1.	Justificación y alcance ........................................................................................... 3
2.	Introducción y contexto ........................................................................................ 3
 2.1. Revisión bibliográfica .................................................................................. 3
3.	Objetivos ............................................................................................................... 4
4.	Marco teórico y tecnologías ................................................................................. 5
5.	Metodología ......................................................................................................... 6
6.	Desarrollo del sistema .......................................................................................... 6
 6.1. Análisis de requisitos ................................................................................. 6
 6.2. Diseño y arquitectura ................................................................................ 6
  6.2.1. Modelo de datos ................................................................................ 6
  6.2.2. Interfaz de usuario ............................................................................. 11
 6.3. Implementación ....................................................................................... 12
  6.3.1. Backend y frontend ........................................................................... 12
  6.3.2. Seguridad y buenas prácticas ............................................................ 12
 6.4. Funcionalidades principales ..................................................................... 14
 6.5. Pruebas y validación ................................................................................ 28
 6.6. Despliegue y manual de usuario .............................................................. 29
7.	Resultados y análisis ........................................................................................... 29
8.	Conclusiones y mejoras futuras ......................................................................... 19
9.	Bibliografía ......................................................................................................... 30
10.	Anexos ................................................................................................................ 31


1.	JUSTIFICACIÓN Y ALCANCE
La gestión interna de la empresa Tresele se ha llevado a cabo, hasta ahora, mediante procesos manuales, lo que ha derivado en una acumulación significativa de documentos en papel: encargos, pedidos, fichas técnicas, listados de alumnos, citas, entre otros. Esta forma de organización ha dificultado la consulta de información histórica y ha limitado la capacidad de análisis y toma de decisiones.
En un entorno cada vez más digitalizado, esta situación representa una desventaja competitiva. La implementación de un sistema digital no solo es deseable, sino necesaria. La creación de una aplicación web ERP permitirá centralizar la información, optimizar los flujos de trabajo y disponer de datos fiables y accesibles en tiempo real. Con ello, se mejorará sustancialmente la eficiencia, la organización y la toma de decisiones, incrementando así la competitividad y sostenibilidad de la empresa.
El proyecto está enfocado en el desarrollo de una aplicación web ERP personalizada para la empresa Tresele, que abarque tanto la escuela de patronaje como el atelier de alta costura. La solución propuesta busca digitalizar y centralizar la gestión de alumnos, matrículas, clases, citas, clientes, prendas, cobros y relaciones con empresas colaboradoras.
El sistema será accesible para todas las trabajadoras de Tresele, desde cualquier dispositivo con conexión a Internet y navegador web, permitiendo el trabajo tanto en la sede física como de forma remota. Se contemplan diferentes perfiles de usuario con distintos niveles de acceso, y se incluirán funcionalidades clave como informes automáticos, estadísticas, control de asistencia, gestión de prendas y citas, entre otros.
________________________________________

2. INTRODUCCIÓN Y CONTEXTO
La transformación digital representa un eje estratégico para la mejora de la competitividad y la eficiencia en pequeñas y medianas empresas (pymes), especialmente en sectores tradicionales como la moda y la confección, donde la gestión manual aún es frecuente.
La empresa Tresele, especializada en enseñanza de patronaje y confección, así como en alta costura y arreglos, enfrenta a diario las limitaciones propias de un modelo de gestión basado en papel. 
Esta situación afecta la trazabilidad de la información, la planificación de tareas y la toma de decisiones basada en datos.
En este contexto, se plantea como solución el desarrollo de una herramienta digital integral que responda a las necesidades concretas de Tresele, facilitando el acceso y análisis de información, y mejorando el control sobre la actividad tanto de la escuela como del atelier.

2.1. REVISIÓN BIBLIOGRÁFICA Y CONTEXTO TEÓRICO
La digitalización de procesos empresariales ha sido ampliamente estudiada en la literatura especializada. Según García et al. (2020), la implementación de sistemas digitales en pymes reduce errores operativos, mejora la productividad y optimiza la gestión de recursos. Los sistemas ERP (Enterprise Resource Planning), en particular, permiten centralizar la gestión de clientes, inventarios, citas, facturación y otros procesos clave.
López y Martínez (2019) destacan que los ERP son herramientas fundamentales para el acceso rápido a la información y para la generación de informes útiles para la gestión empresarial. En el sector de la moda, la Asociación Española de Empresas de Confección (2021) subraya la necesidad de digitalización para mejorar la atención al cliente y adaptarse a las exigencias del mercado actual.
La experiencia concreta de Tresele refleja esta necesidad, mostrando cómo la ausencia de un sistema digital impide el aprovechamiento de oportunidades y ralentiza procesos que podrían automatizarse fácilmente.
________________________________________

3. OBJETIVOS
3.1. OBJETIVO GENERAL
Desarrollar una aplicación web ERP personalizada para la empresa Tresele que permita digitalizar y centralizar la gestión de sus procesos internos, abarcando tanto la escuela de patronaje como el atelier de alta costura.


3.2. OBJETIVOS ESPECÍFICOS
•	Digitalizar y centralizar la gestión de clientes, citas, prendas, pagos y datos empresariales.
•	Organizar y estructurar eficientemente la información de la escuela y el atelier.
•	Facilitar la consulta histórica de trabajos realizados y del historial de alumnos y clientes.
•	Proporcionar herramientas gráficas y estadísticas para el análisis de la actividad y los ingresos de la empresa.
•	Implementar roles de usuario diferenciados para garantizar la seguridad y organización del sistema.
________________________________________

4. MARCO TEÓRICO Y TECNOLOGÍAS
La aplicación web ERP de Tresele se apoya en tecnologías ampliamente utilizadas en el desarrollo de software empresarial:
•	Backend: PHP (versión 7.2), siguiendo una arquitectura modular de controladores, modelos y vistas.
•	Base de datos: MySQL/MariaDB, con integridad referencial y relaciones entre tablas.
•	Frontend: HTML5, CSS3, JavaScript y Bootstrap 5 para diseño responsive.
•	Librerías adicionales: FullCalendar para calendarios, SweetAlert2 para notificaciones, OverlayScrollbars para experiencia de usuario.
•	Herramientas de administración: phpMyAdmin para la gestión de la base de datos.
•	Alojamientos y dominio: Hostinger. SSL, SFTP…
________________________________________



5. METODOLOGÍA
El desarrollo del proyecto se ha basado en una metodología incremental, combinando fases de análisis, diseño, implementación, pruebas y despliegue. Se han realizado reuniones periódicas con los usuarios finales para recoger feedback y adaptar la solución a las necesidades reales de la empresa. La validación se ha realizado mediante pruebas funcionales y de integración en cada módulo.
Cabe destacar que la base de datos ha sido modificada y ampliada progresivamente a medida que se detectaban nuevas necesidades y funcionalidades durante el desarrollo. Este proceso de adaptación continua ha resultado especialmente laborioso y ha supuesto el mayor reto del proyecto, ya que cada cambio en la estructura de la base de datos implicaba ajustes en el código y en la lógica de la aplicación para mantener la coherencia y el correcto funcionamiento del sistema.
________________________________________

6. DESARROLLO DEL SISTEMA
6.1. ANÁLISIS DE REQUISITOS
Se han identificado los siguientes requisitos principales:
•	Funcionales: Gestión de clientes, productos, citas, pagos, alumnos, matrículas, clases, asistencias, recuperaciones, roles de usuario, informes y estadísticas.
•	No funcionales: Seguridad, usabilidad, accesibilidad desde cualquier dispositivo, integridad de datos y rendimiento.
6.2. DISEÑO Y ARQUITECTURA
6.2.1. MODELO DE DATOS
El modelo de datos está compuesto por varias tablas que reflejan las entidades y relaciones principales de la empresa:



ESCUELA
Alumnos, matriculas, clases_disponibles, asistencias, recuperaciones, compras_clases, turnos (horarios y flanjas de clase) 

Explicación: En la escuela, los alumnos se inscriben en un mes específico a uno o varios turnos concretos, por ejemplo, “martes de 10:00 a 12:00”. Cada matrícula puede corresponder a un bono de clases, normalmente de cuatro sesiones, aunque también es posible adquirir bonos de ocho clases repartidas en dos turnos diferentes. Todas las clases compradas quedan registradas en el sistema, permitiendo además indicar si el bono ha sido pagado o está pendiente de pago, lo que facilita la gestión económica.
El sistema asocia a cada alumno con el turno y las fechas correspondientes, de modo que en cada clase se puede marcar su asistencia. Cada vez que el alumno asiste, el número de clases disponibles en su bono se va descontando automáticamente. Si un alumno no puede asistir a su turno habitual, es posible asignarle una recuperación en otro turno distinto, quedando también este registro reflejado en el sistema.
Además, el sistema permite marcar si un alumno está activo o no. Así, cuando se realiza una búsqueda o gestión de alumnos, solo aparecen los alumnos activos, evitando que se muestren aquellos que se dieron de baja hace tiempo. Esto facilita la organización y agiliza la gestión diaria, permitiendo centrarse únicamente en los alumnos que realmente forman parte de la escuela en cada momento.
El sistema registra de forma detallada las asistencias, las recuperaciones, la ficha de cada alumno y las clases compradas. Esto resuelve uno de los mayores problemas de la gestión en papel, donde era habitual que los alumnos reclamaran clases que ya habían recuperado y resultaba muy difícil llevar un control preciso de los pagos y de la situación de cada uno. Gracias a la digitalización, es posible consultar en cualquier momento el historial de asistencias y recuperaciones de cada alumno, así como el estado de sus bonos y pagos.
Por otro lado, el registro completo de datos personales, incluyendo el DNI, facilita enormemente la facturación y la identificación de los alumnos. Mientras que con la gestión manual era complicado encontrar a la persona correcta solo con el nombre, ahora, al tener toda la información asociada y organizada, el proceso de facturación y gestión administrativa es mucho más ágil y fiable.
ATELIER
Clientes, productos, citas, cita_productos, pagos_productos. 
Explicación: En el atelier, la gestión se centra en los clientes, los productos (prendas), las citas y los pagos asociados. El sistema cuenta con un calendario donde se registran todas las citas. El primer paso es añadir un cliente, al que se le pueden asociar uno o varios productos. Cada producto puede incluir múltiples fotografías, notas, ficha técnica, patrones y tejidos, lo que facilita su identificación, ya que solo con el nombre resulta complicado distinguir entre prendas únicas.
A cada cliente se le pueden asociar varias citas, que pueden estar vinculadas a un producto concreto o ser simplemente reuniones para plantear ideas o necesidades. Un cliente puede tener múltiples productos y citas, y en su ficha se visualizan todas las citas y productos asociados. Tanto los productos como las citas deben estar siempre vinculados a un cliente. Si se elimina un cliente, también se eliminan automáticamente sus citas. En la ficha del cliente solo se muestran las próximas citas, ya que las citas pasadas no son relevantes para la gestión diaria.
El registro detallado de cada cliente es fundamental para la empresa, ya que permite llevar un control exhaustivo de los trabajos realizados y de los precios cobrados, algo especialmente importante en el atelier, donde cada diseño es único. En cada producto se pueden registrar los pagos realizados, indicando la cantidad y la fecha, lo que resulta esencial porque el pago de una prenda suele dividirse en varios plazos: un porcentaje en la primera visita, otro en la prueba y el resto en la entrega. Antes, las fichas de pago en papel eran confusas y difíciles de seguir, pero con el ERP este proceso se ha simplificado y clarificado notablemente.
Además, cada prenda puede tener un estado asignado (por ejemplo, cortado, patronado, pendiente de prueba, entregado, etc.), lo que permite a los diferentes miembros del equipo saber en qué fase se encuentra cada trabajo y organizar mejor el flujo de producción y atención al cliente
DISEÑADOR
prendas_llop, pedido_llop, imagenes_prendas_llop, datos_llop. 

Explicación: En el apartado de diseñador, la aplicación permite gestionar de forma integral la colaboración con la firma externa para la que realizamos todas las colecciones, que suelen dividirse en temporadas de verano o invierno y se organizan por años. Para cada colección, se registran las prendas confeccionadas, siendo fundamental asociar a cada prenda varias imágenes. Esto resulta imprescindible para identificar detalles técnicos como la ubicación de pespuntes, bolsillos, ojales, márgenes, etc., que antes se anotaban manualmente en cuadernos y ahora quedan perfectamente documentados en formato digital.
Cada prenda cuenta con una ficha técnica desplegable, que puede ser muy extensa y detallada, y en la que se almacena toda la información relevante para su confección. Además, cada prenda tiene su propio precio, lo que facilita la gestión económica y la facturación.
En cuanto a los pedidos, inicialmente se planteó la posibilidad de agrupar varias prendas en un solo pedido, pero en la práctica se observó que el diseñador a menudo recogía o pagaba solo algunas de las prendas solicitadas. Por ello, se optó por gestionar los pedidos de forma unitaria, es decir, cada pedido corresponde a una única prenda. Cada pedido incluye su fecha de solicitud y su fecha de entrega, y permite especificar en las notas cualquier característica especial, como cambios de tejido o detalles personalizados, partiendo de un modelo base.
El sistema también incorpora un calendario para visualizar las fechas de entrega de los pedidos y facilita el seguimiento del estado de cada uno (por ejemplo, pendiente, cortado, terminado, entregado, etc.), de modo que cada persona encargada del proceso puede saber en todo momento qué prendas están listas para pasar a la siguiente fase de producción.
USUARIOS
Control de acceso y roles. 
 
Explicación: En el módulo de usuarios se lleva un recuento de los empleados que pueden acceder al sistema. Existen dos tipos de usuario: el usuario estándar y el administrador. El rol de administrador está reservado para mi madre (la directora) y para mí, y nos permite acceder a funcionalidades avanzadas y de gestión que no están disponibles para el resto de usuarios. De este modo, se garantiza la seguridad y el control sobre las operaciones más sensibles del sistema.
Las relaciones entre tablas están definidas mediante claves foráneas, garantizando la integridad referencial y permitiendo consultas complejas para la generación de informes y estadísticas.
6.2.2. Interfaz de usuario
La interfaz está diseñada para ser clara, intuitiva y completamente responsive. Los menús y paneles están organizados por módulos (atelier, diseñadores, escuela, empleados), permitiendo un acceso rápido a las funcionalidades principales. Se emplean formularios, tablas, filtros, gráficos y calendarios interactivos para facilitar la gestión y el análisis de la actividad.
Además, se ha prestado especial atención a la accesibilidad y facilidad de uso, ya que las cinco personas que utilizarán la aplicación tienen entre 40 y 60 años. Dos de ellas, de 60 años, no están muy familiarizadas con la tecnología, por lo que se han adaptado los tamaños de letra, los colores y los elementos visuales para que sean fácilmente legibles y manipulables. Todas las pantallas cuentan con explicaciones claras y funcionalidades repetidas en diferentes apartados, de modo que los usuarios puedan acceder rápidamente a las acciones más habituales sin perderse.  
6.3. Implementación
6.3.1. Backend y frontend
El backend está estructurado en PHP, separando controladores, modelos y vistas. La lógica de negocio gestiona la autenticación, la gestión de datos y la generación de informes. 
Construcción de estructura:

El frontend utiliza Bootstrap 5 y librerías JS para una experiencia moderna y adaptable.
6.3.2. Seguridad y buenas prácticas
La aplicación incorpora diversas medidas de seguridad para proteger los datos y garantizar un uso adecuado del sistema:
1.	Autenticación y control de sesiones:
Todos los usuarios deben iniciar sesión para acceder a cualquier pantalla de la aplicación. Si un usuario no está autenticado, es redirigido automáticamente a la página de inicio de sesión. Además, si una sesión permanece inactiva durante un periodo prolongado (por ejemplo, más de 30 minutos), el sistema cierra la sesión automáticamente por seguridad, obligando al usuario a volver a autenticarse.
2.	Contraseñas seguras:
Las contraseñas de los usuarios se almacenan cifradas en la base de datos y deben cumplir requisitos mínimos de seguridad. El sistema utiliza funciones seguras para el almacenamiento y la verificación de contraseñas.
3.	Bloqueo tras intentos fallidos:
Si un usuario introduce una contraseña incorrecta cinco veces consecutivas, la cuenta se bloquea temporalmente y debe esperar un tiempo antes de volver a intentarlo. Esto previene ataques de fuerza bruta y accesos no autorizados.
4.	Validación y saneamiento de datos:
Todos los formularios y entradas de datos son validados y saneados para evitar ataques de inyección SQL, XSS y otros riesgos habituales en aplicaciones web.
5.	Control de permisos según rol:
El acceso a las distintas funcionalidades está restringido según el rol del usuario (administrador o usuario estándar). Solo los administradores pueden acceder a las secciones más sensibles, como la gestión de empleados.
6.	Copias de seguridad:
El alojamiento contratado realiza copias de seguridad automáticas de la base de datos y los archivos, garantizando la recuperación de la información en caso de incidente.
7.	Cumplimiento legal:
La aplicación sigue las directrices de la LOPD y el RGPD para la protección de datos personales, asegurando la confidencialidad y el tratamiento adecuado de la información de los usuarios y clientes.

Estas medidas, combinadas, proporcionan un entorno seguro y fiable para la gestión diaria de la empresa.
6.4. Funcionalidades principales
LOGIN
La pantalla de login es la puerta de entrada al sistema y permite que solo los usuarios autorizados puedan acceder a las funcionalidades internas de la aplicación. Su funcionamiento y diseño están pensados para ser simples, seguros y accesibles desde cualquier dispositivo.
La pantalla de login es fundamental para garantizar la privacidad y la seguridad de los datos gestionados por la aplicación, ya que impide el acceso no autorizado y protege la información sensible de los usuarios.
 

PANEL DE INICIO (DASHBOARD)
La pantalla de inicio de la aplicación funciona como un panel de estadísticas que ofrece una visión global y rápida de la actividad reciente de la empresa. Al acceder, los usuarios encuentran varias tarjetas resumen con los datos más relevantes: número de alumnos activos, prendas pagadas en el atelier, prendas entregadas a Llop y prendas pendientes (tanto de Llop como del atelier).
Debajo de estos indicadores, se muestran varias gráficas interactivas generadas con ApexCharts, que permiten analizar la evolución y distribución de la actividad:
- Alumnos activos por mes: muestra la evolución mensual de alumnos matriculados.
- Distribución de alumnos por día y turno: permite ver en qué franjas horarias y días hay más actividad en la escuela.
- Pedidos Llop por estado: gráfico de donut que refleja cuántos pedidos están pendientes, cortados, terminados o entregados.
- Productos atelier por estado: gráfico de donut que muestra el estado de los productos del atelier.
- Entregados a Llop por mes: área temporal que permite analizar la entrega de prendas al diseñador a lo largo del tiempo.
- Pagado Atelier por mes: área temporal que muestra la evolución de los ingresos del atelier mes a mes.
Toda la información se actualiza automáticamente a partir de los datos reales de la base de datos, permitiendo tomar decisiones informadas y detectar rápidamente tendencias o posibles incidencias. 

USUARIOS
En la parte superior derecha del panel, cada usuario puede acceder a su perfil haciendo clic en su nombre o imagen en el header. Desde este menú desplegable, es posible ver los detalles del usuario (nombre, correo, rol y foto de perfil) y editar la información personal, incluyendo la imagen y la contraseña.
Además, desde este mismo menú, cualquier usuario puede cerrar sesión de forma rápida y segura.
Esta funcionalidad facilita la gestión de la cuenta personal y garantiza la privacidad y seguridad de los datos de cada usuario.

 

ATELIER
•	Calendario de citas
El módulo de calendario utiliza la librería FullCalendar en JavaScript, que obtiene los eventos mediante una función obtener_eventos (json) desde el backend (PHP), donde se generan los datos en formato JSON. Todos los eventos (citas) se muestran de forma visual y organizada en el calendario, permitiendo ver de un vistazo la planificación del atelier.
Desde el propio calendario se puede agregar una nueva cita. Al hacerlo, se despliega un formulario donde se puede seleccionar entre todos los clientes registrados y, si el cliente tiene productos asociados, también se puede elegir el producto correspondiente para vincularlo a la cita.
Las citas en el calendario son pinchables: al hacer clic sobre cualquier evento, el sistema lleva directamente a la pantalla de detalle de esa cita, facilitando la consulta y edición rápida.

 

•	Citas
El módulo de citas muestra una lista detallada de todas las citas programadas, con sus datos principales. Desde esta pantalla también se puede agregar una nueva cita, de forma similar al calendario. Si se hace clic en el nombre del cliente, se accede directamente a la pantalla de detalles de ese cliente.
Cada fila de la tabla de citas incluye un menú de tres puntos con opciones para editar (cambiar fecha, producto, etc.), eliminar o ver la cita. Al acceder a la página de detalles de una cita, se muestran todos los datos relevantes, junto con botones para editar o eliminar la cita. Además, en la parte inferior, se presentan en cajas de color los datos asociados del producto y del cliente, mostrando la información más relevante de ambos. Estas cajas son también pinchables, permitiendo acceder rápidamente a los detalles del producto o del cliente correspondiente.
 




•	Clientes
La gestión de clientes en el atelier es similar a la de las citas. Se presenta una tabla con todos los clientes y un botón para agregar nuevos. Al hacer clic en un cliente, se accede a su ficha de detalles, donde se muestran todos sus datos personales, así como las prendas (productos) y citas asociadas.
Un cliente puede tener múltiples productos y citas, y en la ficha solo aparecen las citas futuras, no las pasadas, para facilitar la gestión diaria.
 
•	Productos
El módulo de productos muestra una tabla con todos los productos registrados, permitiendo agregar nuevos productos fácilmente. En la tabla se visualizan también los pagos realizados y las deudas pendientes de cada producto. Al seleccionar un producto, se accede a su pantalla de detalles, donde se muestran todos los datos relevantes, el estado del producto, si es una confección o un arreglo, y las imágenes asociadas a la prenda. 
Las imágenes pueden agregarse y se almacenan en la carpeta correspondiente (imagenes_prendas dentro de img). También es posible eliminar imágenes si es necesario. En la parte inferior de la pantalla se encuentra el apartado de pagos, donde cada vez que se registra un pago, la deuda pendiente se actualiza automáticamente hasta quedar a cero.
Al agregar o editar un producto, el sistema permite seleccionar el cliente al que se desea asociar el producto, garantizando así la correcta vinculación de la información.  


MÓDULO LLOP (DISEÑADOR)
El módulo de Llop está diseñado para gestionar de forma integral la relación con el diseñador externo y sus colecciones. Incluye la gestión de prendas, pedidos, datos del diseñador y un calendario visual para el seguimiento de entregas.
•	Prendas
En la sección de prendas, se pueden consultar, crear, editar y eliminar todas las prendas confeccionadas para el diseñador. Cada prenda incluye información detallada como nombre, temporada (verano/invierno), año, precio, notas y una ficha técnica desplegable.
Además, es posible asociar varias imágenes a cada prenda, lo que resulta fundamental para documentar detalles técnicos como bolsillos, pespuntes, tejidos o acabados. Las imágenes pueden subirse y eliminarse fácilmente desde la propia interfaz, y se almacenan en la galería de la prenda.
La ficha técnica puede editarse de forma rápida mediante un modal, permitiendo mantener actualizada toda la información relevante para la confección.
 
 

•	Pedidos
El módulo de pedidos permite registrar y gestionar todos los pedidos realizados por el diseñador. Cada pedido está vinculado a una única prenda y contiene información como fecha de pedido, fecha de entrega, estado (pendiente, cortado, terminado, entregado, cancelado), precio, notas y si está pagado o no.
El sistema permite crear y editar pedidos mediante formularios intuitivos, donde se selecciona la prenda asociada y se pueden añadir observaciones específicas (por ejemplo, cambios de tejido o personalizaciones).
En la lista de pedidos se pueden buscar, filtrar y consultar rápidamente todos los pedidos, y cada uno puede visualizarse en detalle, mostrando la información de la prenda asociada, el estado, el pago y las fechas relevantes.
El estado del pedido es especialmente útil para la organización interna, ya que permite saber en qué fase se encuentra cada trabajo y facilita la coordinación entre los diferentes miembros del equipo.
 
•	Calendario de pedidos
El calendario de Llop utiliza la librería FullCalendar y muestra visualmente todos los pedidos según su fecha de entrega. Los eventos se obtienen dinámicamente en formato JSON desde el backend (PHP), y cada evento muestra el nombre de la prenda y el estado del pedido mediante colores y etiquetas.
Al hacer clic sobre un evento, se accede directamente al detalle del pedido correspondiente, facilitando la gestión y el seguimiento de las entregas.
El calendario incluye una leyenda de colores para identificar rápidamente el estado de cada pedido (pendiente, cortado, terminado, entregado, cancelado).
 
•	Datos del diseñador
En la sección de datos, se almacena toda la información relevante del diseñador y su empresa: nombre, dirección, correo electrónico, teléfono, página web, redes sociales, fecha de inicio de la colaboración y notas adicionales.
Estos datos pueden consultarse y editarse fácilmente desde la interfaz, garantizando que siempre estén actualizados y accesibles para cualquier gestión administrativa o de contacto.
 
ESCUELA
El módulo de Escuela es uno de los más completos y complejos del sistema, ya que gestiona todo el ciclo de vida de los alumnos, sus matrículas, clases, asistencias, recuperaciones y pagos.

•	Gestión de alumnos
La pantalla principal muestra una tabla con todos los alumnos registrados, permitiendo buscar por nombre, teléfono o DNI. Desde aquí se pueden agregar nuevos alumnos, editar sus datos, eliminar registros o acceder a la ficha detallada de cada uno.
Cada alumno tiene asociada información personal (nombre, DNI, teléfono, correo, dirección, notas) y un estado de actividad (activo/no activo), lo que permite filtrar fácilmente los alumnos que realmente forman parte de la escuela en cada momento
.    
•	Matrículas y turnos
Cada alumno puede estar inscrito en uno o varios turnos concretos (por ejemplo, “martes de 10:00 a 12:00”) durante un mes específico. Al matricular a un alumno, se seleccionan los turnos, el mes, el número de clases compradas y si el bono está pagado o pendiente.
El sistema impide que un alumno se inscriba dos veces en el mismo turno y mes, y permite gestionar bonos de diferentes tamaños (por ejemplo, 4 u 8 clases, incluso en varios turnos).
Las matrículas quedan registradas y pueden editarse o eliminarse fácilmente. En la ficha del alumno se muestra el historial de matrículas, con información sobre clases compradas, usadas, pagadas y el turno correspondiente.

 

•	Control de clases, asistencias y recuperaciones
El sistema cuenta con un calendario de clases donde se visualizan todos los turnos activos para cada día. En cada turno, se muestra la lista de alumnos inscritos, el número de clases restantes y la posibilidad de marcar la asistencia con un solo clic.
Cada vez que un alumno asiste a clase, el sistema descuenta automáticamente una clase de su bono. Si un alumno no puede asistir a su turno habitual, se le puede asignar una recuperación en otro turno y fecha, quedando todo perfectamente registrado.
El control de asistencias y recuperaciones es fundamental para evitar reclamaciones y confusiones, ya que todo queda reflejado de forma transparente y accesible. 
•	Pagos y gestión económica
En cada matrícula se registra si el bono de clases está pagado o pendiente, lo que facilita el control de los cobros y la gestión económica de la escuela.
El sistema permite consultar rápidamente el estado de pago de cada alumno y generar informes para la facturación, ya que todos los datos personales (incluido el DNI) están correctamente almacenados y asociados a cada alumno.

•	Ficha detallada del alumno
La ficha de cada alumno muestra de forma clara y ordenada todos sus datos personales, el historial de matrículas, las clases compradas y usadas, el estado de los pagos, y todas las asistencias y recuperaciones realizadas.
Desde aquí se pueden editar los datos, comprar nuevas clases, inscribir en nuevos turnos o eliminar registros, todo de forma sencilla y accesible.
 
EMPLEADOS
La sección de empleados es un panel exclusivo para administradores, donde se muestra un listado de todos los usuarios con rol de “admin” o “usuario”. Desde aquí, los administradores pueden consultar los datos básicos de cada empleado, como nombre, correo electrónico, rol y fotografía de perfil.
La interfaz presenta la información de manera visual y ordenada, facilitando la identificación de cada empleado mediante su imagen y datos principales. Esta sección es útil para llevar un control interno de los usuarios que tienen acceso al sistema y sus respectivos roles, garantizando así la seguridad y la correcta gestión de permisos dentro de la aplicación.
 

6.5. Pruebas y validación
Se han realizado pruebas manuales y funcionales en todos los módulos de la aplicación, incluyendo:
•	Alta, modificación y eliminación de registros.
•	Validación de formularios y control de errores.
•	Pruebas de seguridad y roles de usuario.
•	Pruebas de integración entre módulos.
Los resultados han sido satisfactorios, corrigiéndose errores menores detectados durante el proceso.
Durante las pruebas, se ha verificado también el sistema de notificaciones y avisos al usuario. La aplicación utiliza ventanas emergentes y mensajes visuales, implementados con la librería SweetAlert2, para informar de manera clara sobre el resultado de cada acción.
Por ejemplo, al realizar una operación como crear, modificar o eliminar un registro, el sistema muestra un aviso indicando si la acción se ha completado correctamente (“Operación realizada con éxito”), si ha habido algún error (“Ha ocurrido un error, inténtelo de nuevo”) o si se ha eliminado un elemento (“Registro eliminado correctamente”). Estos avisos aparecen en el centro de la pantalla y requieren confirmación por parte del usuario, evitando confusiones y mejorando la experiencia de uso.
Antes de eliminar cualquier registro importante, se solicita una confirmación adicional para evitar borrados accidentales.
A nivel técnico, estos avisos se activan cuando el backend devuelve una respuesta con el valor "ok". Si la respuesta es "ok", se muestra el mensaje de éxito; si no, se muestra un aviso de error. Este sistema de avisos ha sido probado en todos los módulos y ha demostrado ser eficaz para guiar al usuario y prevenir errores durante el uso de la aplicación.
 
6.6. Despliegue y manual de usuario
La aplicación está desplegada en el dominio: https://treseleapp.es/
Para la evaluación, se ha creado un usuario administrador para el tribunal. El acceso se realiza desde cualquier navegador moderno, sin necesidad de instalación adicional.
Pasos para acceder:
1.	Acceder a la URL de la aplicación.
2.	Introducir usuario y contraseña proporcionados.
Usuario: prueba
Contraseña: 1234
3.	Navegar por los módulos según el manual de usuario.
4.	¡Importante! Puedes agregar, modificar, y eliminar pero solo lo que no haya previo en la base de datos. Hay empleados trabajando ya con esos datos. 
________________________________________

7. Resultados y análisis
La implantación de la aplicación ha permitido digitalizar y centralizar la gestión de la empresa, mejorando la organización, la trazabilidad y la toma de decisiones. Se ha reducido la dependencia del papel y los errores manuales, y se ha facilitado el acceso a la información histórica y la generación de informes.
________________________________________

8. Conclusiones y mejoras futuras
8.1. Conclusiones
El desarrollo e implantación de la aplicación web ERP para Tresele ha supuesto una mejora significativa en la gestión interna, adaptándose a las necesidades reales de la empresa y facilitando la digitalización de todos los procesos clave.
Además, a lo largo del proyecto he dedicado muchas horas a solucionar errores y afrontar imprevistos, lo que me ha permitido aprender de primera mano todos los problemas que pueden surgir al programar en PHP y al instanciar un framework desde cero. Gracias a este proceso, he adquirido un dominio práctico y profundo de todos los lenguajes y tecnologías utilizados en el proyecto, así como de las distintas actividades necesarias para llevar a cabo una aplicación web profesional. Esta experiencia ha sido fundamental para mi desarrollo como programadora y para comprender la importancia de la planificación, la depuración y la mejora continua en el desarrollo de software.


8.2. Mejoras y ampliaciones futuras
Existen varias mejoras y ampliaciones que se han identificado y que se implementarán a corto plazo, muchas de las cuales no se han podido desarrollar aún por falta de tiempo durante este proyecto. Entre las más relevantes destacan:
•	Notificaciones automáticas: Avisos por email o SMS para recordar citas próximas y pedidos pendientes de entrega, mejorando la comunicación con clientes y usuarios.
•	Descargables y facturación: Generación de facturas y modelos descargables para entregar a los clientes, facilitando la gestión administrativa.
•	Exportación de informes: Posibilidad de exportar informes y listados en formato PDF y Excel para análisis y archivo.
•	Identificación en dos pasos: Implementación de un sistema de login en dos pasos para aumentar la seguridad de acceso.
•	Nueva sección de cursos: Creación de un módulo específico para gestionar cursos y workshops de corta duración, como los talleres de un mes.
•	Gestión de ingresos y gastos: Incorporación de una pestaña exclusiva para el control de ingresos y gastos de la empresa, accesible solo para administradores.
•	Inventario de compras: Desarrollo de un sistema de inventario para registrar compras y analizar estadísticas de materiales y recursos.
•	Aplicación móvil: Creación de una app móvil adaptada para facilitar el acceso y la gestión desde cualquier dispositivo.
•	Mejoras continuas: Implementación de nuevas funcionalidades y ajustes según las necesidades que vayan surgiendo en el uso diario de la aplicación.
________________________________________




9. Bibliografía
•	García, M., López, J., & Martínez, A. (2020). Digitalización de procesos en pymes: retos y oportunidades. Editorial Empresa Digital.
•	Asociación Española de Empresas de Confección (2021). Informe sobre la digitalización en el sector moda.
•	Documentación oficial de PHP: https://www.php.net/docs.php
•	Documentación oficial de MariaDB: https://mariadb.com/kb/en/documentation/
•	Bootstrap Framework: https://getbootstrap.com/
•	phpMyAdmin: https://www.phpmyadmin.net/
•	FullCalendar: https://fullcalendar.io/
•	Smartmockups: https://smartmockups.com/
•	dbdiagram.io: https://dbdiagram.io/
•	Manual RGPD: https://www.aepd.es/es/guias-y-herramientas/guias

