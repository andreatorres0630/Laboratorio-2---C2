**Integrantes:**
- Nelson Javier Mejía Lemus
- Andrea Melissa Torres Batres

**Sistema de agua**

Preguntas:

**1- ¿De qué forma manejaste el login de usuarios? Explica con tus palabras porque en tu página funciona de esa forma.**
En nuestro programa, el login de usuarios lo manejamos mediante el uso de formularios HTML, consultas a la base de datos y sesiones en PHP. Primero, el usuario ingresa su nombre de usuario y 
contraseña en un formulario (POST) luego, esos datos se reciben en PHP y se comparan con los registros almacenados en la base de datos mediante una consulta SQL:
*$sql = "SELECT * FROM usuario WHERE nombre_usuario = '$user' AND clave = '$pass'";*
Si existe un registro que coincida significa que las credenciales son correctas. Entonces, se crea una sesión con:
*$_SESSION['usuario_logueado'] = $user;*
Esto permite mantener al usuario autenticado mientras navega en el sistema. Después, se redirige al panel principal. Pero en caso contrario, se muestra un mensaje de error.

**2- ¿Por qué es necesario para las aplicaciones web utilizar bases de datos en lugar de variables?**
Es necesario usar bases de datos porque permiten almacenar información de forma permanente, mientras que las variables solo guardan datos temporalmente durante la ejecución del programa. 
Las variables se pierden cuando se recarga la página o se cierra la aplicación, mientras que la base de datos mantiene la información disponible en todo momento. 
Además, las bases de datos permiten manejar grandes cantidades de datos, organizarlos y consultarlos fácilmente. 
En nuestro sistema, por ejemplo, los usuarios y los reportes se guardan en la base de datos para que no se pierdan y puedan ser consultados posteriormente.

**3- ¿En qué casos sería mejor utilizar bases de datos para su solución y en cuáles utilizar otro tipo de datos temporales como cookies o sesiones?**
Las bases de datos se utilizan cuando se necesita almacenar información de forma permanente, como los usuarios o los reportes del sistema. 
Las sesiones se usan para guardar datos temporales en el servidor mientras el usuario navega, por ejemplo, 
para mantener la sesión iniciada con $_SESSION['usuario_logueado']. Las cookies, en cambio, se utilizan para guardar información en el navegador del usuario, 
como preferencias o datos que se desean recordar incluso después de cerrar el navegador. En resumen, la base de datos es para información permanente, las sesiones para control 
de acceso temporal y las cookies para guardar datos del lado del cliente.

**4- Describa brevemente sus tablas y los tipos de datos utilizados en cada campo; justifique la elección del tipo de dato para cada uno**
En nuestro sistema se utilizan principalmente dos tablas: la tabla *usuario* y la tabla *reportes*. 
- La tabla *usuario* contiene campos como id de tipo INT (clave primaria y autoincremental) para identificar a cada usuario, nombre_usuario de tipo VARCHAR para almacenar el nombre, 
y clave también VARCHAR para la contraseña.
- La tabla *reportes* incluye id como INT, descripcion como TEXT o VARCHAR para detallar el problema, ubicacion como VARCHAR para indicar el lugar, estado como VARCHAR para
- el seguimiento del reporte, y fecha_registro como DATETIME para guardar la fecha y hora. Se eligieron estos tipos de datos porque INT es eficiente para identificadores,
- VARCHAR permite almacenar texto de longitud variable sin desperdiciar espacio, TEXT es útil para descripciones más largas y DATETIME permite registrar con precisión cuándo ocurren los eventos.
