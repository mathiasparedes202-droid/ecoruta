# EcoRuta — Manual de Seguridad

**Universidad Nacional de Concepción**  
Facultad de Ciencias Económicas y Administrativas  
Carrera de Ingeniería en Informática Empresarial  

*Gustavo David Benitez Jara, María Lourdes Torres Gavilán, Nelson Mathías Paredes Martínez y Mikaela Arami Rodas Fernández*

Ingeniería del Software III — 03 de diciembre de 2026, Concepción, Paraguay

## Índice

- Introducción
- 1. Antivirus
- 2. Norma ISO/IEC 27001
- Confidencialidad
- Integridad
- Disponibilidad
- 3. Controles de acceso físico
- 4. Protección y ubicación de los equipos
- 5. Seguridad para el acceso al sistema
- 6. Cifrado de contraseñas
- 7. Auditoría de seguridad
- 8. Autorización de usuarios
- 9. Copias de respaldo
- 10. Integridad de la información
- 11. Alertas del sistema
- Conclusión
- Referencias

## Introducción

La seguridad de la información constituye un aspecto fundamental para garantizar el correcto funcionamiento de la plataforma de gestión logística verde EcoRuta S.A., debido a que mediante este sistema se administra información operativa importante relacionada con usuarios, comercios afiliados, repartidores, clientes, solicitudes de entrega, rutas de transporte, cálculo de tarifas ecológicas, cobros, facturación y métricas de impacto ambiental.

El manejo de esta información requiere la implementación de mecanismos y procedimientos de seguridad que permitan proteger los datos contra accesos no autorizados, modificaciones indebidas, pérdidas accidentales, ataques informáticos y otras situaciones que puedan comprometer la continuidad de las operaciones logísticas y de transporte de última milla.

El presente Manual de Seguridad tiene como finalidad establecer las medidas, políticas y recomendaciones necesarias para proteger tanto la plataforma tecnológica como la información almacenada en ella. Estas medidas comprenden aspectos relacionados con la protección de los equipos informáticos, el control de acceso físico, la autenticación de usuarios, la asignación de roles y permisos, el cifrado de contraseñas, la realización de copias de respaldo, la auditoría de operaciones y la protección de la integridad de los datos logísticos y financieros.

La plataforma EcoRuta S.A. contempla mecanismos de seguridad esenciales como el inicio de sesión mediante credenciales personales encriptadas, la recuperación de cuentas, el mantenimiento de usuarios y la asignación de roles específicos (Comerciante, Repartidor y Administrador), funcionalidades que forman parte del esquema de seguridad y control de acceso del sistema.

Asimismo, la seguridad debe aplicarse transversalmente a todos los módulos del sistema (Módulo de Comercios, Interfaz de Repartidores y Panel Administrativo), especialmente en aquellos procesos que manejan información sensible o ejecutan transacciones críticas, tales como la creación de solicitudes de entrega, la validación de datos de ruta, el cálculo de tarifas, la asignación de pedidos por turnos, el cobro y emisión de facturas, la confirmación de entregas mediante código QR o firma digital, y el registro de indicadores operativos y ambientales.

Este manual está dirigido principalmente a los administradores y usuarios autorizados de EcoRuta S.A., con el propósito de promover el uso responsable de la plataforma y garantizar los principios fundamentales de confidencialidad, integridad y disponibilidad de la información.

## 1. Antivirus

Uno de los principales mecanismos para proteger los equipos utilizados para acceder al Sistema EcoRuta consiste en disponer de un software antivirus actualizado. Esta herramienta permite detectar, bloquear y eliminar programas maliciosos que puedan afectar el funcionamiento de los equipos o comprometer la información utilizada por el sistema.

Los equipos desde los cuales los usuarios autorizados accedan deberán contar con una solución antivirus activa y permanentemente actualizada. Esto es especialmente importante porque los equipos pueden estar expuestos a amenazas provenientes de archivos descargados de Internet, dispositivos USB, correos electrónicos fraudulentos, páginas web maliciosas o programas instalados sin autorización.

El antivirus deberá permanecer activo durante todo el tiempo de utilización del equipo y sus actualizaciones automáticas deberán estar habilitadas para garantizar la detección de amenazas recientes. También se recomienda programar análisis automáticos periódicos y realizar un análisis completo del sistema al menos una vez por semana.

Entre las principales funciones del antivirus para la protección del entorno de EcoRuta se encuentran:

- Detectar virus, troyanos, spyware, ransomware y otros programas maliciosos.
- Analizar archivos descargados antes de su apertura.
- Verificar dispositivos USB y otros medios de almacenamiento externos.
- Bloquear programas potencialmente peligrosos.
- Evitar modificaciones no autorizadas en el sistema operativo.
- Detectar actividades sospechosas que puedan comprometer las credenciales de los usuarios.
- Contribuir a proteger la información relacionada con comercios, clientes, pedidos, entregas, facturación y métricas de impacto ambiental.

El uso de un antivirus actualizado disminuye significativamente el riesgo de pérdida o alteración de información y contribuye a mantener un entorno tecnológico más seguro para la utilización del sistema. Esta sección mantiene el enfoque general de protección informática como primer mecanismo de defensa.

## 2. Norma ISO/IEC 27001

La Norma ISO/IEC 27001 es un estándar internacional orientado a la gestión de la seguridad de la información. Su propósito es proporcionar un marco para proteger los activos de información de una organización mediante la aplicación de políticas, controles y procedimientos que permitan identificar y reducir los riesgos relacionados con la seguridad.

Para el Sistema EcoRuta, esta norma constituye una referencia importante para establecer medidas destinadas a proteger la información administrada por el sistema. Aunque EcoRuta no necesariamente cuente con una certificación oficial ISO/IEC 27001, es posible aplicar varios de sus principios y buenas prácticas para mejorar la protección de los datos.

Entre las principales medidas relacionadas con esta norma que pueden aplicarse al sistema se encuentran:

- Controlar el acceso al sistema mediante usuario y contraseña.
- Administrar usuarios y roles.
- Asignar permisos de acuerdo con las responsabilidades de cada usuario.
- Proteger la información personal de clientes y usuarios.
- Restringir operaciones sensibles únicamente a usuarios autorizados.
- Realizar copias de respaldo de la información.
- Registrar operaciones relevantes para facilitar procesos de auditoría.
- Validar la información antes de almacenarla.
- Proteger las credenciales de acceso.
- Prevenir modificaciones o eliminaciones no autorizadas.

Los tres principios fundamentales de la seguridad de la información son los siguientes:

### Confidencialidad

La confidencialidad garantiza que solamente las personas autorizadas puedan acceder a determinada información.

En EcoRuta, cada usuario deberá acceder al sistema mediante sus propias credenciales y disponer únicamente de los permisos correspondientes a su rol. De esta manera, un usuario no deberá visualizar, registrar, modificar o eliminar información para la cual no tenga autorización.

Por ejemplo, determinadas funciones administrativas relacionadas con usuarios, roles, permisos o configuraciones sensibles deberán estar disponibles únicamente para el administrador o para aquellos usuarios expresamente autorizados.

### Integridad

La integridad garantiza que la información permanezca correcta, completa y protegida contra modificaciones no autorizadas.

En EcoRuta, este principio se aplica mediante la validación de los datos antes de su almacenamiento, la confirmación de operaciones importantes y las restricciones establecidas según el rol del usuario. De esta forma se busca evitar registros incorrectos, modificaciones indebidas y eliminaciones accidentales.

La integridad es especialmente importante en procesos como:

- Registro y modificación de entregas.
- Registro y modificación de pedidos.
- Cobros a clientes.
- Asignación de pedidos a repartidores.
- Emisión y anulación de facturas.

### Disponibilidad

La disponibilidad garantiza que la información y las funciones del sistema se encuentren accesibles cuando los usuarios autorizados las necesiten.

Para EcoRuta, esto implica mantener el sistema, la base de datos y la infraestructura tecnológica en condiciones adecuadas de funcionamiento, además de disponer de copias de respaldo que permitan recuperar la información en caso de fallos técnicos o pérdida de datos.

La aplicación conjunta de estos tres principios permite proteger la información administrada por EcoRuta y mantener un sistema confiable para las operaciones diarias de la empresa. Estos tres principios constituyen la base de la sección sobre ISO/IEC 27001.

## 3. Controles de acceso físico

Los controles de acceso físico tienen como objetivo impedir que personas no autorizadas tengan acceso directo a los equipos informáticos, dispositivos de red o infraestructura tecnológica utilizada para acceder al Sistema EcoRuta.

Aunque el sistema disponga de mecanismos de autenticación mediante usuario y contraseña, la seguridad informática también depende de la protección física de los dispositivos desde los cuales se accede al sistema.

Por este motivo, se recomienda implementar las siguientes medidas:

- Ubicar los equipos en áreas seguras y controladas.
- Permitir el acceso únicamente al personal autorizado.
- Evitar que personas externas utilicen los equipos de trabajo sin supervisión.
- Bloquear la sesión del equipo cuando el usuario se ausente de su puesto.
- No dejar contraseñas escritas en papeles visibles.
- Evitar compartir las credenciales entre empleados.
- Proteger los equipos de red contra manipulaciones no autorizadas.
- Mantener los dispositivos de almacenamiento externo bajo control.
- Cerrar correctamente la sesión del sistema después de finalizar las actividades.

En caso de que un usuario abandone temporalmente su puesto de trabajo, deberá bloquear el equipo para impedir que otra persona pueda acceder al sistema utilizando una sesión que haya quedado abierta.

Los controles de acceso físico complementan las medidas de seguridad lógica del sistema y contribuyen a prevenir accesos indebidos a información relacionada con comercios, clientes, pedidos, entregas, repartidores y movimientos financieros y de facturación.

## 4. Protección y ubicación de los equipos

Los equipos informáticos utilizados para acceder a EcoRuta deberán instalarse en lugares adecuados que reduzcan el riesgo de daños físicos, fallos técnicos o interrupciones en el funcionamiento.

Se recomienda evitar la ubicación de computadoras, equipos de red y otros dispositivos tecnológicos en zonas expuestas directamente a:

- Humedad.
- Altas temperaturas.
- Luz solar intensa.
- Polvo excesivo.
- Líquidos.
- Vibraciones.
- Fuentes de calor.
- Riesgos de golpes o caídas.
- Instalaciones eléctricas defectuosas.

Los equipos deberán mantenerse en superficies estables, ventiladas y limpias. Además, se recomienda realizar mantenimientos preventivos periódicos para eliminar polvo y verificar el correcto funcionamiento de los componentes.

También es recomendable utilizar sistemas de alimentación ininterrumpida o UPS cuando sea posible, especialmente en equipos críticos, para reducir el riesgo de pérdida de información ante cortes repentinos de energía eléctrica.

La correcta ubicación y protección de los equipos ayuda a prolongar su vida útil y garantiza una mayor continuidad en el acceso al sistema.

## 5. Seguridad para el acceso al sistema

El acceso al Sistema EcoRuta deberá realizarse exclusivamente mediante credenciales personales asignadas a cada usuario autorizado.

Para iniciar sesión, el usuario deberá proporcionar los datos requeridos por el sistema. Las credenciales serán verificadas antes de permitir el acceso a las funcionalidades correspondientes.

El sistema deberá impedir el ingreso cuando:

- Los campos obligatorios estén vacíos.
- El usuario no exista.
- La contraseña sea incorrecta.
- La cuenta se encuentre inactiva o deshabilitada.
- El usuario no disponga de los permisos necesarios para una determinada función.

Cada cuenta deberá ser de uso personal. Los usuarios no deberán compartir sus contraseñas ni permitir que otras personas utilicen sus credenciales.

Además, los permisos deberán asignarse de acuerdo con el rol y las responsabilidades de cada usuario. De esta forma, no todos los usuarios tendrán acceso a todas las funciones del sistema.

Esta medida resulta especialmente importante porque EcoRuta contempla específicamente los procesos de inicio de sesión, recuperación de cuenta y mantenimiento de usuarios.

## 6. Cifrado de contraseñas

Las contraseñas representan uno de los principales mecanismos de protección para impedir accesos no autorizados al sistema. Por esta razón, no deberán almacenarse directamente en texto visible dentro de la base de datos.

Las contraseñas deberán almacenarse utilizando mecanismos seguros de hash criptográfico (por ejemplo, bcrypt mediante password_hash de PHP), de modo que no puedan ser leídas directamente incluso si una persona obtiene acceso a la base de datos.

Además, el sistema aplica la siguiente política de contraseñas al crear una cuenta o al modificarla:

- Longitud entre 8 y 72 caracteres.
- Al menos una letra mayúscula y una letra minúscula.
- Al menos un número.
- Al menos un carácter especial (por ejemplo: #, $, !, ?).
- No deben contener el nombre, el correo ni el documento de identidad del usuario.
- No deben ser compartidas con otros usuarios.
- Deben modificarse cuando exista sospecha de acceso no autorizado.

En caso de recuperación de cuenta, el sistema deberá aplicar un procedimiento seguro que permita al usuario recuperar el acceso sin revelar la contraseña almacenada. La recuperación se realiza mediante un enlace temporal de un solo uso.

## 7. Auditoría de seguridad

La auditoría de seguridad permite verificar las operaciones realizadas dentro del sistema y detectar actividades inusuales, modificaciones indebidas o posibles accesos no autorizados.

EcoRuta registra en una bitácora de seguridad las operaciones más relevantes, especialmente aquellas relacionadas con:

- Inicio de sesión exitoso y fallido.
- Creación y modificación de usuarios.
- Activación y desactivación de cuentas.
- Asignación y cambio de roles.
- Cambio y restablecimiento de contraseñas.
- Registro y modificación de pedidos y entregas.

Cada registro de auditoría incluye el usuario responsable, la fecha y hora de la operación, el tipo de acción realizada, el resultado (éxito o fallo), la dirección IP, el agente de usuario y el registro afectado cuando corresponda.

Esto permite mejorar la trazabilidad de las operaciones y facilita la investigación de posibles incidentes.

## 8. Autorización de usuarios

La autorización determina qué acciones puede realizar cada usuario después de haber iniciado sesión correctamente.

EcoRuta cuenta con procesos específicos para el mantenimiento de roles, mantenimiento de usuarios y asignación de roles a usuarios, por lo que el acceso a las diferentes funcionalidades debe establecerse según las responsabilidades asignadas a cada cuenta.

Un usuario solamente deberá poder acceder a las funciones necesarias para realizar su trabajo. Esto permite aplicar el principio de mínimo privilegio y reducir el riesgo de modificaciones accidentales o intencionadas.

El sistema trabaja con tres roles fijos: Comerciante, Repartidor y Administrador. El comerciante administra únicamente sus pedidos, facturas y clientes; el repartidor gestiona únicamente los pedidos asignados a su recorrido; y el administrador controla usuarios, roles, métricas, timbrados y la anulación de facturas.

El administrador será responsable de:

- Crear cuentas de usuario.
- Modificar datos de usuarios.
- Activar o desactivar cuentas.
- Asignar los roles existentes (Comerciante, Repartidor y Administrador).
- Revisar periódicamente los permisos existentes.
- Retirar accesos cuando un usuario deje de necesitar determinadas funciones.

## 9. Copias de respaldo

Las copias de respaldo permiten recuperar la información en caso de fallos del sistema, errores humanos, ataques informáticos, daños en la base de datos o pérdida accidental de información.

La base de datos de EcoRuta contiene información importante relacionada con usuarios, roles, comercios, clientes, repartidores, pedidos, entregas, rutas, turnos, facturas, timbrados y registros de auditoría. Por ello, deberán realizarse copias de seguridad periódicas.

Se recomienda:

- Realizar copias de seguridad automáticas diariamente.
- Mantener copias adicionales semanales.
- Almacenar los respaldos en una ubicación diferente al servidor principal.
- Proteger los archivos de respaldo contra accesos no autorizados.
- Verificar periódicamente que las copias puedan restaurarse correctamente.
- Mantener varias versiones de respaldo para evitar depender de una única copia.

El respaldo diario se implementa mediante la herramienta tools/backup_ecoruta.ps1, que genera un volcado completo con mysqldump, lo comprime en formato ZIP, aplica una retención configurable (30 días por defecto) y deja un registro (log) de cada ejecución. La tarea se programa diariamente en el Programador de tareas de Windows, fuera del horario de atención. El instructivo completo de ejecución y restauración se encuentra en docs/07-respaldo-base-datos.md.

Una copia de respaldo que nunca ha sido probada no garantiza por sí sola la recuperación de los datos. Por eso, deberán realizarse pruebas periódicas de restauración.

## 10. Integridad de la información

La integridad de la información garantiza que los datos almacenados sean correctos, completos y consistentes.

EcoRuta deberá aplicar validaciones antes de guardar información y restricciones para evitar registros incorrectos. Esto es especialmente importante en los módulos de Pedidos, Comercios, Repartidores, Facturación y Panel Administrativo.

Entre las principales medidas se encuentran:

- Validación de campos obligatorios.
- Validación del formato de los datos.
- Prevención de registros duplicados cuando corresponda.
- Confirmación antes de eliminar información.
- Restricción de operaciones según permisos.

El objetivo es evitar que una operación incorrecta produzca inconsistencias que afecten otros módulos del sistema.

## 11. Alertas del sistema

Las alertas y mensajes permiten informar al usuario sobre el resultado de las operaciones realizadas.

EcoRuta deberá mostrar mensajes claros cuando una operación:

- Se complete correctamente.
- No pueda realizarse.
- Contenga datos incorrectos.
- Requiera confirmación.
- Sea cancelada.
- Presente un error.
- Intente acceder a una función sin autorización.
- No encuentre un timbrado vigente o folios disponibles para facturar.
- Detecte campos obligatorios incompletos.

Las alertas deben ser comprensibles y proporcionar al usuario información suficiente para conocer qué ocurrió y, cuando corresponda, qué acción debe realizar.

## Conclusión

El presente Manual de Seguridad establece las principales medidas, políticas y recomendaciones destinadas a proteger la plataforma de gestión logística verde EcoRuta S.A. y la información administrada a través de sus diferentes módulos.

La seguridad del sistema no depende únicamente de mecanismos tecnológicos, sino también del comportamiento responsable de los usuarios, la administración adecuada de las credenciales de acceso, la asignación precisa de roles y permisos, la protección física de los dispositivos informáticos y la realización periódica de copias de respaldo de la base de datos.

La aplicación de medidas como el uso de un software antivirus actualizado, los controles de acceso físico, la autenticación mediante credenciales personales, el cifrado seguro de contraseñas, la auditoría de operaciones, la autorización basada en roles y la validación de la integridad de los datos contribuye directamente a garantizar los principios fundamentales de confidencialidad, integridad y disponibilidad inspirados en la norma ISO/IEC 27001.

Asimismo, considerando que EcoRuta S.A. administra información operativa y financiera sensible, incluyendo registros de comerciantes, datos de clientes, asignación de repartidores, cálculo de tarifas ecológicas, comprobantes de facturación legal, confirmaciones por código QR e indicadores de CO2 ahorrado, resulta indispensable proteger estos datos contra accesos no autorizados, modificaciones indebidas y pérdidas accidentales.

Por lo tanto, se recomienda mantener este manual como un documento de consulta permanente para los administradores y usuarios autorizados, asegurando su actualización periódica cada vez que se incorporen nuevos módulos, se modifiquen los esquemas tecnológicos o se detecten nuevos riesgos en el entorno operativo.

## Referencias

International Organization for Standardization. (2022). ISO/IEC 27001:2022. Information security, cybersecurity and privacy protection — Information security management systems — Requirements. ISO.
