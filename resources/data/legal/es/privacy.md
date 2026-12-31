---
title: Política de privacidad
description: Qué recoge TablePro, para qué, quién lo recibe, cuánto se conserva y tus opciones y derechos.
updatedAt: "2027-01-01"
---

Esta política cubre TablePro para Mac, Windows, Linux, iPhone y iPad; tablepro.app; docs.tablepro.app; y los servicios de cuentas, compras, soporte y boletines. El [inventario técnico](https://docs.tablepro.app/account/privacy) enumera campos, destinos y controles. El código está en el [repositorio público]({github}). La cuenta de TablePro es también la cuenta de OSMates, así que esta política cubre lo que OSMates le envía y las compras de OSMates. La [política de privacidad de OSMates](https://osmates.com/privacy) cubre su aplicación y su web.

## Resumen {#summary}

Las consultas y resultados habituales viajan entre tu dispositivo y tu base de datos. Los datos de uso no contienen SQL, filas ni credenciales. El contenido que eliges sincronizar con TablePro Sync o publicar en Team Library es distinto: se guarda en nuestro servidor, o en el de tu organización si usas uno. El contenido de TablePro Sync llega allí con cifrado de extremo a extremo y no podemos leerlo; seguimos viendo metadatos, como cuántos elementos de cada tipo sincronizas, su tamaño aproximado y cuándo cambian. El contenido de Team Library sigue siendo legible para nosotros, salvo sus contraseñas, que llegan con cifrado de extremo a extremo. Los [enlaces compartidos](#shared-links) también se guardan en nuestro servidor: podemos leerlos, y cualquiera que tenga el enlace puede abrirlos, con la contraseña si pones una. El contenido que envíes a soporte o compartas con IA y herramientas externas llega a esos destinatarios.

Los datos de uso de Mac, Windows y Linux están activados por defecto y tienen un interruptor. Las versiones de Windows hasta la 0.1.1 no envían ninguno. La aplicación publicada para iPhone y iPad solo envía informes si aceptas. La analítica directa puede vincularse a tu cuenta y compras. Desactivarla no detiene las solicitudes de cuenta ni la analítica del servidor.

La web mide visitas y carga Crisp en cada página. Las cookies de Google Analytics requieren tu elección. Los boletines miden aperturas y clics. Borrar la cuenta deja algunos registros, incluidos los de PostHog y Crisp. Consulta la [conservación](#retention) y [tus derechos](#rights). El [responsable](#controller) atiende solicitudes también sin cuenta.

Una cuenta de TablePro sirve para TablePro y OSMates. Los datos de cuenta de ambos productos están en una base de datos, los eventos del servidor indican su producto, y la exportación y el borrado cubren ambos. Consulta [una cuenta para ambos productos](#osmates).

<span id="contact"></span>

## Responsable {#controller}

{publisherName}, desarrollador independiente en {publisherCountry}, es el responsable de estos datos personales. Contacta en [{email}](mailto:{email}). No tenemos delegado de protección de datos. Para equipos, somos responsables de los registros de cuenta, invitaciones y servicio. Tratamos el contenido publicado en Team Library según las instrucciones del equipo, que decide qué publicar y quién accede. {publisherName} también desarrolla OSMates y es responsable de los datos de OSMates en la cuenta de TablePro. Para los informes de los Mac de un equipo de OSMates, el equipo es el responsable y nosotros su encargado del tratamiento, como describe [Informes de Mac a un equipo de OSMates](#osmates-team-macs).

<span id="lawful-basis"></span>

## Qué recogemos y por qué {#data-use}

Para el EEE y Reino Unido indicamos la base jurídica de cada fin: contrato (artículo 6(1)(b)), interés legítimo (6(1)(f)), consentimiento (6(1)(a)) u obligación legal (6(1)(c)). No tomamos decisiones automatizadas con efectos jurídicos o de importancia similar.

<span id="mac-account"></span>

### Cuentas y dispositivos {#account}

El uso local gratuito no requiere cuenta. Los servicios de cuenta necesitan tu correo. Guardamos nombre, idioma, métodos de acceso, licencias, pedidos, dispositivos, roles y plazas de equipo. El registro de Mac, Windows y Linux envía identificador de máquina, nombre del dispositivo, plataforma y versiones de aplicación/sistema. El nombre puede contener el tuyo. Es independiente de los datos de uso. El fin y la base son ofrecer tu cuenta y plan mediante contrato.

El acceso usa enlaces y códigos por correo, passkeys, Apple, GitHub o Google. Las passkeys incluyen clave pública, nombre, estado de sincronización y fechas de uso. Los proveedores de identidad envían un ID y correo verificado; Apple también puede enviar el nombre. Su token se cifra y revoca al desvincular Apple o borrar la cuenta. Registramos cambios con IP y agente de usuario. El interés legítimo es proteger cuentas e investigar abusos.

El [portal]({account}) permite editar perfil y acceso, gestionar dispositivos, exportar datos en JSON y borrar la cuenta. No puedes borrarla si eres propietario de un equipo con otros miembros. La exportación y el borrado cubren TablePro y OSMates: la exportación marca cada licencia, dispositivo y plaza con su producto, y antes de borrar el portal indica cada producto de la cuenta. El borrado cancela todas las suscripciones activas de ambos productos, sin reembolso. La [conservación](#retention) explica qué queda.

### Una cuenta para TablePro y OSMates {#osmates}

La cuenta de TablePro es una sola cuenta para TablePro y OSMates, en el mismo servidor. Los datos de cuenta de ambos productos están en una base de datos. Perfil, métodos de acceso y pertenencia a equipos sirven para ambos; licencias, pedidos, dispositivos y plazas pertenecen cada uno a un producto, y una plaza en un producto no lo es en el otro. Team Library, Pro para estudiantes y docentes y el boletín son solo de TablePro.

Acceder en OSMates registra el Mac como se describe en [cuentas](#account), con un identificador derivado de su UUID de hardware, nunca el UUID en sí. Después el Mac recibe sus licencias de OSMates como un derecho firmado. Un Mac sin internet se activa con un archivo de activación hecho para su identificador, que contiene tu ID de cuenta y sus licencias; guardamos un registro de cada archivo. AWS KMS firma los derechos y archivos de activación de OSMates, por lo que recibe su contenido.

Las cuentas del servicio de cuentas anterior de OSMates, en account.osmates.com, pasan a la cuenta de TablePro según estas reglas. Una cuenta cuyo correo coincide con el de una cuenta de TablePro se fusiona con ella si ambos correos están verificados. Una cuenta sin coincidencia pasa como cuenta propia. Si solo coincide un correo sin verificar o un acceso vinculado, fusionamos la cuenta con esa cuenta a mano o la dejamos atrás; una cuenta que se deja atrás se borra con la base de datos anterior. Guardamos el ID de cuenta anterior vinculado a la cuenta para encontrarla en soporte, también desde archivos de activación emitidos antes del traslado. Las passkeys creadas para osmates.com no se trasladan; crea otras nuevas en el portal. Trasladar y fusionar cuentas se basa en nuestro interés legítimo en mantener una sola cuenta por persona, con sus licencias y dispositivos; puedes oponerte ejerciendo [tus derechos](#rights).

### Informes de Mac a un equipo de OSMates {#osmates-team-macs}

Los propietarios y administradores de un equipo de OSMates pueden activar informes diarios de los Mac del equipo. Un Mac informa solo si ejecuta la app oficial de OSMates con una cuenta que tiene plaza en ese equipo, el perfil de configuración de la organización nombra el equipo en ese Mac y un propietario o administrador aprobó ese Mac en la página Macs del equipo en el portal. Hasta entonces, el Mac solo lo solicita, y el equipo ve su nombre de dispositivo y el nombre o correo de su miembro.

Un informe contiene la versión, el canal y la edición de la app; el modelo, la versión de macOS, la memoria y el espacio libre del Mac, y si su clave de inicio de sesión está en su Secure Enclave; cada ajuste gestionado en vigor, por nombre y con un hash SHA-256 de su valor; el día y el resultado de la última exportación diaria de auditoría; el número de máquinas temporales; y, para hasta 256 máquinas más, un ID opaco, el sistema y la versión, su origen, sus ajustes de red, carpetas compartidas, portapapeles y sandbox, y sus procesadores, memoria y tamaño de disco. No contiene nombres de máquinas, nombre del dispositivo, rutas de archivos, contenido de dentro de una máquina ni uso. [La lista de OSMates](https://osmates.com/privacy/macs) nombra cada campo.

En estos informes, el equipo decide qué se recoge y para qué, así que es el responsable y nosotros su encargado del tratamiento. Los guardamos en nuestro servidor de OVH, los mostramos a los propietarios y administradores del equipo según sus instrucciones y no los usamos para nada más. Nunca llegan a PostHog ni a Crisp, nunca se envían por correo y quedan fuera de la exportación de la cuenta, porque son registros del equipo. Los eventos de auditoría del equipo registran cuándo un Mac lo solicitó, fue aprobado o salió, sin ningún informe. [Conservación](#retention) indica cuándo se borran los informes.

### Compras {#purchases}

{merchant} (Polar Software, Inc.) es el merchant of record y revendedor. Recoge nombre, correo, dirección de facturación y datos de pago según sus condiciones. Gestiona pagos, impuestos, recibos y disputas. Nunca recibimos los datos completos de la tarjeta. {merchant} vende TablePro y OSMates. Mantiene un registro de cliente por cuenta, y otro por equipo, para ambos productos, y su portal de cliente muestra los pedidos de ambos.

Enviamos compra, idioma, origen de visita e IP para el pago, impuestos y moneda. Recibimos datos del comprador y facturación, importes, IDs de pedido/suscripción, renovaciones, cancelaciones y reembolsos. El pedido conserva correo, país, importes y atribución. Comprar sin acceder crea una cuenta no verificada para ese correo si no existe. Motivos y comentarios de cancelación llegan a {merchant} y quedan con la suscripción. El tratamiento cumple el contrato; los registros fiscales y contables cumplen obligaciones legales. Sin los datos necesarios no se completa el pago. Gestiona la facturación en [el portal de {merchant}]({portal}); consulta [condiciones](/es/terms) y [reembolsos](/es/refund-policy). Las compras de OSMates requieren una cuenta con sesión iniciada; se rigen por las [condiciones](https://osmates.com/terms) y la [política de reembolso](https://osmates.com/refund) de OSMates.

### Pro para estudiantes y docentes {#education}

Cuando solicitas Pro para estudiantes y docentes, te preguntamos tu franja de edad (menos de 13, de 13 a 15, de 16 a 17, o 18 o más) y, si tienes menos de 18, si tu padre, madre o tutor legal está de acuerdo. Guardamos la franja y esa respuesta, nunca una fecha de nacimiento, y rechazamos a cualquier persona menor de 13 años. Comparamos el correo de tu cuenta con una lista pública de dominios de instituciones educativas, le enviamos un código de confirmación y registramos en la Licencia el dominio de la institución que dio derecho a ella. PostHog recibe ese dominio, nunca tu dirección.

Si tu dirección no se puede comprobar así, puedes enviar un documento de tu institución educativa a partir de los 16 años. Guardamos tu rol (estudiante o docente), tu nombre completo, el nombre y el sitio web de tu institución, tu número de estudiante solo como hash con clave que no se puede revertir, el documento o un enlace a tu página de docente, el país que Cloudflare indica para la solicitud, y la hora y la versión del texto de tu consentimiento. Los usamos para decidir, a petición tuya, si cumples los requisitos antes de darte la Licencia; la base es la aplicación de medidas precontractuales que solicitas (artículo 6(1)(b)), y además das tu consentimiento en el formulario. Comparamos la huella digital de un documento y el hash de un número de estudiante con las solicitudes de otras cuentas para prevenir abusos.

El archivo espera en un bucket propio de Cloudflare R2, sin copias de seguridad, hasta que decidimos, y se borra cuando decidimos o a los 14 días si nadie lo ha revisado. Nunca entra en nuestra base de datos, registros, correos ni copias de seguridad. No envíes un documento nacional de identidad, un pasaporte ni una tarjeta bancaria; si llega uno, lo rechazamos y lo borramos de inmediato. La [conservación](#retention) cubre el registro de la decisión.

### Equipos y contenido compartido {#library}

Quien invita aporta correo, rol y plaza. Propietarios y administradores ven nombres y correos, invitaciones y cambios del equipo, incluidas las direcciones invitadas, pero no IP ni navegadores del registro. Los miembros ven equipo, plan, plazas y su rol. Usamos estos registros para prestar el servicio bajo contrato.

En Mac y Windows, publicar en Team Library envía ajustes de conexión y consultas guardadas al servidor para miembros autorizados. Incluye host, puerto, base, usuario, SSH/SSL, comandos iniciales, Tunnel Command y ajustes de IA. Las consultas incluyen nombres, SQL, palabras clave y carpetas. Podemos leer estos datos. La contraseña de la conexión, la contraseña SSH y el secreto TOTP van con cifrado de extremo a extremo mediante la clave del equipo, que llega a un miembro cuando un propietario o administrador lo confirma; los guardamos como texto cifrado. Solo se envían mientras el equipo sincroniza contraseñas, y desactivarlo elimina de nuestro servidor las contraseñas guardadas del equipo. Las frases de contraseña de las claves quedan en tu ordenador. Los secretos escritos en SQL u otro texto libre no se eliminan y siguen siendo legibles. Se muestra quién cambió cada elemento por última vez. Los miembros también ven cuándo cambiaron las claves de otro miembro y quién confirmó a quién. Salir del equipo no borra su contenido. Consulta los [plazos de borrado](#retention). Team Catalog escribe archivos en la carpeta compartida que elijas.

### Enlaces compartidos {#shared-links}

Un enlace compartido pone una consulta o un resultado en nuestro servidor. Cualquiera que tenga el enlace, y su contraseña si pones una, puede abrirlo sin cuenta. Guardamos su título, nota, tipo de base de datos, SQL y la fecha de fin que eliges, y las filas y los nombres de columna de un resultado. El SQL se guarda aunque **Hide SQL** esté activado. Las columnas se quitan o se enmascaran en tu ordenador: los valores de una columna quitada nunca nos llegan, y los de una enmascarada solo como los deja la máscara. El contenido de un enlace no lleva cifrado de extremo a extremo y podemos leerlo. Guardamos la contraseña como hash.

Contamos cuántas veces se abre un enlace y guardamos la hora de la última visita, sin un registro por visitante. Los registros del servidor sí anotan la dirección IP, el agente de usuario y la página de cada solicitud, como en nuestras [webs](#website). El fin y la base son prestar el enlace que creas, mediante contrato.

**Report this link** nos envía tu motivo, con detalles y un correo de contacto si los das. Los guardamos para revisar el enlace, con un hash con clave de tu dirección IP en lugar de la dirección. El formulario carga Cloudflare Turnstile. Nuestro interés legítimo es prevenir abusos. Consulta los [plazos de borrado](#retention).

### TablePro Sync {#sync}

TablePro Sync está desactivado hasta que lo elijas en la aplicación de Mac o Windows, y necesita Pro, una plaza de Team o una plaza en el servidor de tu organización. Envía lo que sincronizas a nuestro servidor, o al servidor de tu organización si accediste a uno. Esa organización gestiona su servidor y decide cuánto tiempo se conservan allí los datos; esta sección cubre el nuestro.

Sincroniza conexiones, grupos y etiquetas, proyectos, perfiles SSH y de credenciales, consultas guardadas y sus carpetas, favoritos, carpetas de tablas, ajustes e historial de consultas. Las conexiones que marques como Local only quedan en el dispositivo. Las contraseñas se sincronizan salvo que lo desactives: contraseñas de conexión, SSH y perfiles de credenciales, frases de contraseña de claves y secretos TOTP.

Todo lo que TablePro Sync sincroniza se cifra de extremo a extremo en tu dispositivo, con claves que tienen tus dispositivos aprobados y que tu clave de recuperación restaura: conexiones con sus hosts, nombres de usuario y rutas de archivo, perfiles, consultas guardadas con su SQL, ajustes, favoritos, contraseñas y otros secretos, y el historial de consultas. Lo guardamos como texto cifrado bajo identificadores que no nombran nada, y no podemos leerlo. Las versiones beta anteriores a 0.89.0-beta.6 enviaban estos elementos, salvo contraseñas e historial, en forma legible; borramos esas copias de nuestro servidor, y las [copias de seguridad](#retention) aún pueden contenerlas. Para que el servicio funcione, seguimos viendo lo siguiente. Quién y cuándo: tu cuenta, tus equipos y roles; tus dispositivos con su nombre, plataforma y versión de la app; la hora y la dirección IP de cada sincronización; las solicitudes de aprobación de dispositivos con su plataforma y hora, y los restablecimientos de claves pendientes y sus cancelaciones; una huella de clave que vincula cada solicitud a un dispositivo; y qué cuenta y qué dispositivo cambiaron por última vez cada registro. Claves: tus claves públicas y cuándo cambian, por ejemplo cuando quitas un dispositivo, recuperas la cuenta, sustituyes tu clave de recuperación o restableces las claves; qué dispositivos conserva cada versión de tus claves; y en un equipo, quién confirmó a quién y cuándo, y quién sustituyó cada clave del equipo. La forma de tus datos: el tipo de cada elemento, es decir, cuántos elementos de cada tipo tienes y cuándo cambió cada uno; qué elementos contienen qué tipos de secreto, como qué conexiones tienen contraseña, y a qué elemento pertenece cada secreto; la versión de clave y el tamaño aproximado de cada elemento, secreto y entrada del historial; y cuántas entradas de historial tienes, su tamaño y cuándo se enviaron. Los identificadores de las entradas del historial son aleatorios y se envían por lotes, así que no revelan cuándo ejecutaste una consulta. Una sesión iniciada que aún no está aprobada puede leer los mismos datos de claves. Los registros del servidor anotan la IP y el agente de usuario de cada solicitud, y las acciones clave, como aprobar un dispositivo o restablecer las claves, quedan registradas con esos datos en los eventos de auditoría de tu cuenta.

El fin y la base son prestar el servicio de sincronización que eliges, mediante contrato. Los datos sincronizados se conservan hasta que los borres, restablezcas tus claves o borres tu cuenta, también después de que termine tu plan; consulta la [conservación](#retention). La exportación de la cuenta en el portal no incluye los datos sincronizados; los guardan tus dispositivos.

### Analítica de uso y servicio {#analytics}

Nuestro interés legítimo es conocer el uso, corregir problemas y medir compras. Mac, Windows y Linux envían los datos de [Tus aplicaciones](#apps). El servidor envía a PostHog eventos de acceso, compras, dispositivos y equipos con IDs de cuenta, sin nombres ni correos. Estos IDs vinculan uso y servicio. Los eventos del servidor cubren TablePro y OSMates: cada evento de un producto lo indica, y una cuenta que usa ambos es una sola persona en PostHog. El interruptor detiene eventos de la aplicación, no solicitudes necesarias ni eventos del servidor. Ejerce [tus derechos](#rights) para oponerte o pedir borrado.

### Boletines y correo {#newsletter}

Amazon SES envía códigos, invitaciones, avisos de cuenta y boletines. Los correos de acceso, cuenta y licencias cubren TablePro y OSMates; los boletines son solo de TablePro. Los correos de servicio cumplen lo solicitado. Las nuevas suscripciones al boletín requieren confirmación y consentimiento. Guardamos dirección, idioma, fechas de alta/confirmación, IP, agentes de usuario, página y versión del consentimiento.

Cada boletín mide aperturas y clics de todos los destinatarios mediante una imagen y `links.news.tablepro.app`. Amazon SES recibe hora, enlace, IP y agente de usuario y los pasa al servidor para contar. Bloquear imágenes impide medir aperturas, no clics. No se siguen enlaces de baja ni de correo. No hay control separado para la medición. Date de baja en el boletín o con el control de un clic de tu aplicación de correo; no enviamos confirmación posterior. Volver a suscribirse requiere confirmar. Rebotes permanentes y avisos de spam detienen el envío. Pide borrar la dirección mediante [contacto](#controller).

La lista anterior migró todas las direcciones que no se habían dado de baja, confirmadas o no, incluidos compradores, titulares de licencias y registros beta. Las bajas se conservaron; rebotes y quejas pasaron a la lista de supresión. Consulta la [conservación](#retention).

### Soporte {#support}

Tus mensajes, adjuntos y diagnósticos llegan a nosotros y al servicio de soporte elegido. Pueden incluir datos o secretos que tú aportes. Al cargarse el chat, Crisp recibe IP, navegador y páginas visitadas en web y portal. Conserva la IP si inicias conversación. Le damos idioma y, en el portal con sesión, correo e ID de cuenta. En el portal, el chat también indica el producto de la página, TablePro u OSMates. Cargar chat en cada página responde al interés legítimo de ofrecer soporte. Las conversaciones que inicias se basan en consentimiento.

## Tus aplicaciones {#apps}

| Aplicación y versión | Datos de uso | Control |
| --- | --- | --- |
| Mac 0.86.0, desde 0.86.0-beta.1 | Directos a PostHog; activados | Settings > General > Privacy |
| Windows hasta 0.1.1 | La aplicación no envía ninguno | No hace falta |
| Windows posterior a 0.1.1 | Directo a PostHog; activado por defecto | Settings > General > Privacy |
| Linux desde 0.1.0-beta.1 | Directos a PostHog; activados | Preferences > General > Privacy |
| iPhone y iPad publicados | Informe por nuestro servidor; desactivado hasta aceptar | Settings > Privacy |

<span id="mac-local"></span>

### Datos en tu dispositivo {#local-data}

Los registros locales y las pestañas abiertas quedan en el dispositivo. Las listas de conexiones y el historial de consultas también quedan allí, salvo que actives [TablePro Sync](#sync), que los envía con cifrado de extremo a extremo, o elijas una función para compartir. El tráfico de base de datos va a tus servidores. Las contraseñas usan el almacén de credenciales de la plataforma; TablePro Sync y Team Library también las envían, con cifrado de extremo a extremo. Mac referencia las claves SSH donde están en disco. La analítica nunca incluye hosts, usuarios, SQL, filas ni credenciales. TablePro Sync, Team Library, los [enlaces compartidos](#shared-links), las [integraciones](#integrations) y soporte tienen las excepciones descritas.

### Mac {#mac-app}

Este comportamiento de cuenta y analítica directa empieza en 0.86.0, incluido 0.86.0-beta.1. Acceder registra el Mac y obtiene el plan. El token queda en el Keychain de ese Mac y no sincroniza por iCloud Keychain. Una clave de licencia existente se intercambia por una sesión y se borra localmente.

#### Datos de uso de Mac {#mac-usage-report}

Están activados por defecto y no se pregunta antes del primer evento. Desactiva **Share usage data** en **Settings > General > Privacy**. Si arrancas con la opción desactivada, no se inicia la biblioteca PostHog. No se envían fallos automáticamente; su capturador de fallos está desactivado.

Los eventos cubren uso diario con tipos/cantidad de conexiones abiertas, primer intento, conexión correcta y primera consulta por tipo, bloqueos de funciones de pago y motivos, clics de mejora, método de acceso/salida y preguntas de compra de licencia con respuestas. PostHog añade contexto de dispositivo, pantalla, red, sesión, aplicación y sistema. Recibe IP y deduce ubicación aproximada. Antes de acceder usa ID aleatorio de instalación sin perfil personal. Después usa ID de cuenta y un perfil con versiones, arquitectura, idioma y ubicación. Salir crea otro ID aleatorio. Consulta [campos y destinos](https://docs.tablepro.app/account/usage-data).

#### Actualizaciones y plugins {#mac-updates}

La aplicación obtiene el feed y catálogo desde GitHub mediante updates.tablepro.app. Las descargas y sus recuentos también llegan a GitHub. Las solicitudes llevan IP y agente de usuario. Desactiva **Automatically check for updates** en **Settings > General > Software Update** para detener comprobaciones automáticas. El catálogo no tiene interruptor. Los [detalles técnicos](https://docs.tablepro.app/account/usage-data#older-versions) incluyen el feed antiguo.

#### Versiones anteriores de Mac {#mac-license}

Antes de 0.86.0, el mismo interruptor activado controla un informe al servidor. Contiene ID de máquina con hash, datos de sistema/aplicación, tipos/cantidad de conexiones, estado de licencia y fechas de primer intento/éxito. El servidor descarta los ajustes de actualización enviados. Actualmente reenvía el informe a PostHog con el país de Cloudflare, sin IP ni clave, sin perfil personal. El ID puede vincularlo a dispositivos de cuenta. Ya no se guarda un historial específico, pero tareas, registros, copias y archivo antiguo pueden conservar datos. Consulta la [conservación](#retention).

Las versiones antiguas contactan la licencia solo al introducir una clave. Envían clave, ID, nombre del Mac y versiones. Los dispositivos pertenecen a la cuenta; activación y desactivación quedan auditadas con IP y agente. El [inventario técnico](https://docs.tablepro.app/account/usage-data#older-versions) conserva campos y frecuencia.

### Windows {#windows-app}

Acceder registra el ordenador según [cuentas](#account), con un identificador derivado del ID de máquina de Windows, nunca el propio ID. Las contraseñas y tu sesión quedan en el Administrador de credenciales de Windows. Tras un fallo, la aplicación guarda un informe en tu ordenador y ofrece mostrártelo. Nunca lo envía.

Cuando usas la IA, la aplicación descarga una lista de modelos de IA desde updates.tablepro.app. La versión 0.1.0 también pide a esa dirección un archivo de actualización al iniciarse y una vez al día. Estas solicitudes llevan tu dirección IP.

La aplicación y sus actualizaciones llegan desde Microsoft Store, según la [declaración de privacidad de Microsoft](https://privacy.microsoft.com/privacystatement). Microsoft nos da, como editores, informes sobre instalaciones, con país, grupo de edad y género cuando los tiene, y el código de campaña del enlace que llevó a nuestra página de la Store; sobre el uso, como dispositivos activos, sesiones y desinstalaciones; y sobre fallos, con el modelo del dispositivo y la compilación de Windows, y a veces un seguimiento de la pila o un archivo de diagnóstico. La configuración de privacidad de tu dispositivo puede limitar los datos de fallos. Leemos estos informes por nuestro interés legítimo en conocer el uso y corregir problemas. Microsoft decide cuánto tiempo los conserva.

#### Datos de uso de Windows {#windows-usage-data}

Están activados por defecto en las versiones posteriores a 0.1.1; las versiones hasta la 0.1.1 no envían ninguno. El primer inicio de una versión que los envía muestra una barra que lo indica, hasta que la cierres. Desactiva **Share usage data** en **Settings > General > Privacy**. Tu organización también puede desactivarlos.

Los eventos van directamente a PostHog EU. Cubren uso diario con tipos/cantidad de conexiones abiertas, primer intento, conexión correcta y primera consulta por tipo, bloqueos de funciones de pago y motivos, clics de mejora, método de acceso/salida y preguntas de compra de licencia con respuestas. Llevan un ID de instalación o de cuenta y las versiones de la aplicación y de Windows. PostHog recibe IP y deduce ubicación aproximada. Antes de acceder usan un ID aleatorio de instalación sin perfil personal. Después usan el ID de cuenta y un perfil con versiones, arquitectura, idioma de Windows y ubicación, que vincula uso y compras. Salir crea otro ID aleatorio. Una cuenta de un servidor de empresa nunca se envía. No contienen hosts, SQL, filas ni credenciales. Consulta [campos y destinos](https://docs.tablepro.app/account/usage-data).

Desactivar detiene nuevos envíos. Una solicitud en curso puede acabar. No borra eventos previos ni detiene cuenta o analítica del servidor. Consulta [conservación](#retention) y [derechos](#rights).

### iPhone y iPad {#ios-app}

La aplicación publicada no envía informes hasta activar **Share Usage Data** al inicio o en **Settings > Privacy**. La base es consentimiento. El informe diario pasa por el servidor a PostHog sin IP, con país de Cloudflare y sin perfil personal. Contiene identificador Apple con hash, plataforma, versiones, arquitectura, idioma, tipos/cantidad de conexiones y fechas de primer intento, éxito y primera consulta. Siempre indica que no hay licencia; no lleva ajustes de actualización. No comprueba cuentas, licencias, actualizaciones ni plugins.

Conexiones de base/SSH, iCloud opcional y acceso Microsoft Entra para SQL Server envían datos a esos servicios. Contraseñas y claves pegadas quedan en Keychain; certificados e historial, en el dispositivo. Las conexiones entran en Spotlight local. Live Activity puede mostrar SQL en la pantalla bloqueada salvo con Hide Query. Por separado, Share With App Developers de Apple puede enviarnos fallos y estadísticas por App Store Connect. La aplicación no contiene capturador de fallos ni biblioteca de analítica externa. Consulta [iOS](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

Desde 0.1.0-beta.1, acceder registra el dispositivo según [cuentas](#account). Los secretos usan el llavero del escritorio. Las actualizaciones del gestor de paquetes siguen a tu distribuidor. No se envían informes automáticos de fallos.

#### Datos de uso de Linux {#linux-usage-data}

Activados por defecto desde 0.1.0-beta.1. Desactiva Share usage data en Preferences > General > Privacy. Van directamente a PostHog EU: uso diario con tipos/cantidad de conexiones, primer intento/éxito y consulta por tipo, accesos/salidas, clics de mejora y preguntas de compra con respuesta Buy. Llevan IDs de instalación/cuenta, versiones, arquitectura, idioma y metadatos SDK. PostHog recibe IP y deduce ubicación. Antes de acceder hay ID aleatorio sin perfil; después el perfil vincula uso y compras. Salir restablece el ID. No contienen hosts, SQL, filas ni credenciales. El registro de dispositivo sí incluye el nombre del host, por separado.

Desactivar detiene nuevos envíos. Una solicitud en curso puede acabar. No borra eventos previos ni detiene cuenta o analítica del servidor. Consulta [conservación](#retention), [derechos](#rights) e [inventario](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Servicios que eliges {#integrations}

Tus proveedores de base de datos, SSH y proxy reciben el tráfico solicitado directamente. Los servicios de identidad reciben autenticación cuando los configuras. Apple Maps aporta mapas; DuckDB, extensiones para consultas. Los programas auxiliares de conexión e IA contactan con sus proveedores. Rigen sus propias condiciones.

### iCloud y Handoff {#icloud}

iCloud Sync opcional guarda conexiones, grupos, etiquetas, ajustes, consultas y perfiles SSH en tu CloudKit privado. En Mac también sincroniza favoritos y carpetas de tablas y bases de datos, y nombres, usuarios y modos de contraseña de los perfiles de credenciales, nunca su contraseña. Apple lo aloja; no podemos leerlo. Sincronizar contraseñas es una opción aparte, desactivada, con cifrado de extremo a extremo mediante iCloud Keychain. En Mac afecta a otros secretos de ese almacén, como claves IA y licencias antiguas. Los tokens de cuenta no sincronizan. Mac necesita Pro o Team; iOS es gratuito. Handoff pasa ID de conexión y tabla, o nombre/host sin tabla abierta, entre tus dispositivos Apple, sin credenciales. Consulta [controles](https://docs.tablepro.app/account/sync).

### IA y herramientas externas {#ai-tools}

La IA envía directamente a tu proveedor o modelo local. Puede enviar instrucciones, esquema, SQL y conversación. Adjuntar filas de la cuadrícula está desactivado por defecto. Los resultados de una herramienta de consulta autorizada también pasan a la conversación y proveedor, al margen de ese interruptor. GitHub Copilot descarga un auxiliar desde npm y empieza con Send telemetry to GitHub activado.

MCP está desactivado por defecto y no arranca así, ni mediante puente o emparejamiento. Al activarlo, clientes autenticados pueden pedir datos dentro de tus permisos. Un cliente IA puede enviarlos a su servicio. Servidores MCP externos reciben argumentos autorizados. Consulta [controles IA y MCP](https://docs.tablepro.app/account/privacy#ai).

## Web y almacenamiento del navegador {#website}

El servidor y Cloudflare reciben IP, agente y páginas. Cloudflare Web Analytics cuenta visitas, referencias, tiempos de carga, categorías de navegador/sistema/dispositivo y países sin almacenamiento ni huellas del navegador. El interés legítimo es entender y mantener la web.

Google Analytics carga en Consent Mode. Antes de Allow envía una señal sin cookie ni ID almacenado. El consentimiento activa cookies y medición de visitas, descargas y compras. Almacenamiento publicitario, personalización y datos publicitarios siempre se deniegan. Google afirma que GA4 no guarda IP.

Crisp carga en toda web y portal según [soporte](#support). Apuntar o tabular a Buy carga el script de {merchant} desde jsDelivr, que recibe IP y navegador; el clic abre el pago. Iniciar el formulario carga Turnstile para prevenir abuso, interés legítimo. Consultas de país y zona horaria sugieren idioma y descuento regional bajo interés legítimo; omiten cookies y no guardan respuestas en la página.

La primera visita crea `tablepro:attribution` durante 90 días: etiquetas/referencia, página de entrada y fecha. Al pagar, nuestro servidor pasa el origen a {merchant} como metadatos, lo guarda en el pedido y lo manda a PostHog con compra/pago. No conserva página de entrada ni fecha. La base es interés legítimo en medir fuentes de compra. Solicitudes públicas de boletín, compra y descuento omiten credenciales y no fijan cookie del portal. El portal no ejecuta scripts analíticos, pero el servidor envía eventos.

### Documentación {#docs}

Mintlify aloja docs.tablepro.app y recibe la IP y datos del navegador con cada página. El contador de estrellas envía lo mismo a GitHub. PostHog, en la UE, cuenta las visitas a docs. Allí no usa cookies ni guarda un ID en tu navegador. Usa la IP y los datos del navegador para distinguir las visitas de un mismo día. Nuestro interés legítimo es saber qué páginas se usan.

### Cookies y almacenamiento {#cookies}

Cloudflare Web Analytics no guarda nada en el navegador. Las páginas públicas no fijan cookies propias. Estos plazos son distintos de la conservación del proveedor. El almacenamiento necesario mantiene acceso o elección; los fines de consentimiento e interés legítimo se describen aquí.

| Nombre/servicio | Fin e inicio | Duración y control |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics tras consentir | Hasta 2 años; rechazar las borra |
| `tablepro:analytics-consent` | Registro necesario de elección, separado en web/docs | Hasta borrarlo |
| `tablepro:attribution` | Origen inicial enviado al pagar; interés legítimo | 90 días |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Aspecto, idiomas elegidos/descartados, aviso de oferta cerrado, método de instalación en Linux elegido; interés legítimo | Hasta borrar; tema del portal separado |
| `mintlify_anonymous_id` | ID de docs tras consentir allí | Hasta borrar o rechazar |
| Cookies `crisp-client/` | Continuidad de chat tras cargar en cada página; interés legítimo | 6 meses, renovados al volver |
| `__Host-tp_session` | Acceso necesario al portal | 30 días con sesión; hasta 10 minutos durante el acceso; salir la borra |
| `locale`, `context`, `sign-in-return-to` | Idioma, vista Personal/equipo y retorno; interés legítimo | Dos primeros hasta borrar; retorno 15 minutos |

Cambia el consentimiento con Cookie settings en el pie o aquí:

<cookie-settings></cookie-settings>

## Destinatarios {#sharing}

| Destinatario | Datos y fin |
| --- | --- |
| [OVH]({ovhPrivacy}) | Servidor, registros del servicio, datos de TablePro Sync e informes de Mac de equipos de OSMates |
| [Cloudflare]({cloudflarePrivacy}) | DNS/proxy, almacenamiento R2/copias, documentos de instituciones educativas pendientes de revisión, Turnstile, Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | Amazon SES: correo, entrega e interacción; enlaces CloudFront, eventos SNS/SQS; KMS firma derechos y archivos de activación de OSMates |
| [PostHog EU]({posthogPrivacy}) | Analítica de aplicación/servidor/docs; IDs sin nombres/correos; solicitudes directas con IP; eventos del servidor indican TablePro u OSMates |
| [{merchant}]({merchantPrivacy}) | Merchant of record independiente; pago, facturación y compras; vende TablePro y OSMates |
| [Crisp]({crispPrivacy}) | Chat, navegador/páginas e identidad de cuenta conectada; producto en chats del portal |
| [Google]({googlePrivacy}) | Analítica web; acceso opcional |
| [Mintlify]({mintlifyPrivacy}) | Alojamiento docs |
| [GitHub]({githubPrivacy}) | Descargas, actualizaciones, plugins, estrellas, incidencias públicas y acceso opcional |
| [Apple]({applePrivacy}) | Acceso opcional; servicios y diagnósticos descritos en aplicaciones/integraciones |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Instalaciones, actualizaciones, informes de uso y diagnósticos de Microsoft Store descritos en aplicaciones |
| [jsDelivr]({jsdelivrPrivacy}) | Script de pago con IP y navegador |

Los miembros reciben contenido y datos según su rol. Las integraciones reciben lo que les diriges. No vendemos datos ni los compartimos para publicidad. Otras revelaciones solo se hacen por exigencia legal. También rigen las políticas de los proveedores.

## Lugar del tratamiento {#transfers}

OVH y Amazon SES están en Singapur (`ap-southeast-1` para SES). También lo están las claves de AWS KMS que firman los derechos de OSMates. PostHog está en la UE; Crisp tiene sede en Francia. {publisherName} opera desde Vietnam. Proveedores estadounidenses, incluidos {merchant}, Google, GitHub, Cloudflare, Amazon Web Services y Mintlify, tratan datos en EE. UU. Almacenamiento y copias pueden implicar otros países. Las garantías exigidas en EEE/Reino Unido usan cláusulas contractuales tipo u otros mecanismos aprobados de cada proveedor; Google también usa EU-US Data Privacy Framework. Pide información mediante [contacto](#controller).

## Conservación {#retention}

No hemos fijado límite donde así se indica. Borrar la cuenta no borra PostHog ni Crisp. Escribe mediante [contacto](#controller) para que borremos allí tus datos a petición.

| Registros | Conservación y borrado |
| --- | --- |
| Analítica PostHog | Sin límite fijado. Desactivar deja eventos anteriores. Solicita borrado. |
| Tareas y registros del servidor | Las tareas retienen informes al enviar/reintentar. Los registros sirven para seguridad y diagnóstico. Sin límite global; no prometemos ausencia de copias. |
| Dispositivos | Incluidos los retirados, hasta borrar la cuenta |
| Cuenta y auditoría | Se borran cuenta, acceso, dispositivos, registros de archivos de activación, licencias y pertenencias. Incluye ambos productos y el ID anterior de una cuenta de OSMates trasladada. La auditoría queda sin límite; se quitan campos de correo e IP/agente del actor, pero pueden quedar direcciones en texto libre. |
| Pedidos y avisos de proveedores | Pedidos por impuestos/contabilidad sin límite fijado. Se quitan enlaces de cuenta/correo. Quedan eventos de {merchant}, Amazon SES y Apple; se limpian datos personales de compra y destinatario/interacción de correo de la cuenta borrada. |
| TablePro Sync | Los registros sincronizados y el historial de consultas se conservan hasta que los borres, restablezcas tus claves o borres la cuenta, también tras terminar el plan. Un elemento borrado deja una marca sin su contenido, para que tus otros dispositivos también lo borren. Un restablecimiento de claves que empieza sin datos borra tus registros sincronizados y tu historial. Borrar la cuenta los borra al momento, junto con tus claves y dispositivos; tus cambios en la biblioteca de un equipo quedan en el equipo sin tu nombre. Las copias de seguridad conservan copias anteriores. |
| Team Library | Elementos borrados conservan última versión para sincronizar. Borrado normal de equipo elimina biblioteca a los 30 días, restaurable antes. Borrar cuenta del único propietario elimina ambos al momento. Fin de licencia no la borra. |
| Enlaces compartidos | Un enlace se conserva hasta su fecha de fin o hasta que se revoca. Revocar un resultado borra sus filas al momento, salvo que haya una denuncia abierta sobre el enlace. El resto, incluido el SQL, se borra a los 7 días. Un enlace caducado se borra con sus filas 7 días después de caducar. Un enlace que retiramos se borra a los 180 días. Las denuncias se borran con su enlace. Borrar la cuenta del creador borra el enlace al momento. Los enlaces de un equipo borrado dejan de funcionar al momento y se borran con el equipo. Las copias de seguridad conservan copias anteriores. |
| Informes de Mac de OSMates | Un informe por Mac, sustituido por cada nuevo, con la hora en que llegó. Se borra cuando un propietario o administrador del equipo quita el Mac o desactiva los informes, cuando su miembro cierra sesión o pierde la plaza, cuando el plan del equipo ya no incluye informes o el perfil nombra otro equipo, y cuando se borra la cuenta o el equipo. Un registro de cada borrado (IDs del dispositivo y del equipo, motivo y hora) se conserva sin plazo, para que una restauración vuelva a borrar el informe. Las copias de seguridad guardan copias anteriores. |
| Autenticación | Enlaces/códigos caducan en 15 minutos, se borran 7 días después. Sesión: 30 días. Tokens: caducan 90 días tras uso, se borran 30 días después. Tareas de correo guardan texto claro hasta limpieza: un día tras enviar o 7 tras abandonar. |
| Boletín | Direcciones nuevas no confirmadas: 30 días. Confirmadas/migradas hasta petición o borrado de cuenta con ese correo. La baja conserva dirección como dada de baja. |
| Supresión | Direcciones con rebotes/quejas y fechas primera/última quedan tras borrar cuenta/suscripción para impedir más envíos. Sin límite. |
| Google Analytics | Datos de usuario/evento: 2 meses; informes estándar totales aparte |
| Cloudflare Web Analytics | Totales de visitas de los últimos seis meses disponibles |
| Soporte | Crisp y correo hasta borrado, también a petición. Sin límite fijado. |
| Pro para estudiantes y docentes | Un documento de la institución se borra cuando decidimos sobre él, o 14 días después del envío si nadie lo revisó, y nunca entra en copias. El registro de la decisión (nombre, institución, rol, franja de edad, hash del número de estudiante, huella digital del documento, país de la solicitud, consentimiento y decisión) se conserva hasta 12 meses después del fin de la Licencia concedida, o 12 meses después de un rechazo, y se borra con la cuenta. La franja de edad se conserva hasta borrar la cuenta. |
| Copias y archivo de migración | Sin límite. Borrar cuenta no borra copias. El archivo completo anterior incluye nombres/correos, licencias, pedidos, equipos, nombres de dispositivos, suscriptores, registros beta, correos, informes de uso y logs de licencia con IP. La base de datos de cuentas anterior de OSMates se borra 14 días después del traslado de sus cuentas; una copia final queda entre las copias de seguridad. |

## Opciones y derechos {#rights}

Usa interruptores, Cookie settings de la web y baja del boletín. Retirar consentimiento afecta al futuro, sin invalidar el tratamiento previo. Los interruptores no borran datos ni detienen analítica del servidor. En [Settings del portal]({account}) exportas o borras cuenta; no cubre todos los registros de conservación. La exportación omite los datos de TablePro Sync, que guardan tus dispositivos.

Según tu residencia, pide acceso, corrección, borrado, restricción, portabilidad u oposición al interés legítimo. No necesitas cuenta: escribe mediante [contacto](#controller). Podemos pedir detalles para localizar registros, como ID de instalación. Nunca envíes una clave de licencia en texto claro por correo. Respondemos en un mes. Puedes reclamar ante tu autoridad de protección de datos. Obligaciones legales pueden limitar el borrado.

### Derechos regionales {#regional-rights}

**Residentes de California.** La Ley de Privacidad del Consumidor de California te otorga el derecho a saber qué información personal recopilamos, pedirnos su eliminación, excluirte de su venta y no recibir un trato distinto por ejercer estos derechos. No vendemos información personal.

## Menores {#children}

Las cuentas de TablePro son para personas de 13 años o más. Si tienes menos de 18 años, o no has alcanzado la mayoría de edad donde vives, tu padre, madre o tutor legal debe estar de acuerdo, como indican las [condiciones](/es/terms#account). Pro para estudiantes y docentes pregunta primero tu franja de edad, guarda solo esa franja, rechaza a menores de 13 años y solo acepta un documento de la institución a partir de los 16. Si crees que un menor de 13 años nos dio datos personales, contacta y los borraremos.

## Seguridad {#security}

El tráfico a nuestros servicios usa HTTPS. TablePro Sync cifra todo lo que sincroniza, y Team Library cifra contraseñas, en tu dispositivo antes de que salgan de él. Las cuentas no tienen contraseñas. Credenciales y tokens API de equipo se guardan con hash, salvo la tarea temporal de correo en [conservación](#retention). Solo {publisherName} y los [destinatarios](#sharing) acceden a los sistemas. Ningún sistema es perfectamente seguro. Informa vulnerabilidades en [seguridad](/es/security#report).

## Cambios {#changes}

La página muestra su última actualización. Las versiones anteriores están en el [historial público de la web]({webGithub}/commits/main/resources/data/legal/en/privacy.md). Actualizamos antes de usar datos para otro fin, avisamos directamente cuando lo exige la ley y pedimos nuevo consentimiento cuando corresponda.
